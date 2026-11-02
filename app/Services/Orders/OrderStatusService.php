<?php

namespace App\Services\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    public function transition(Order $order, User $admin, OrderStatus $expected, OrderStatus $target): Order
    {
        abort_unless($admin->isAdmin(), 403);
        try {
            return DB::transaction(function () use ($order, $admin, $expected, $target): Order {
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if ($locked->order_status === $target) {
                    return $locked;
                }
                if ($locked->order_status !== $expected || ! in_array($target, $locked->order_status->allowedNext(), true)) {
                    $this->invalid('The order status changed or this transition is not allowed. Review the current order before trying again.');
                }
                if ($target === OrderStatus::Cancelled) {
                    $items = $locked->items()->get();
                    if (! $locked->stock_deducted_at || $locked->stock_restored_at || $items->isEmpty()) {
                        $this->invalid('The stock records cannot be safely restored. Review the order before cancelling.');
                    }
                    $products = Product::withTrashed()->whereIn('id', $items->pluck('product_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                    foreach ($items as $item) {
                        $p = $products->get($item->product_id);
                        if (! $p || $item->quantity < 1 || $p->stock_quantity + $item->quantity > 1000000) {
                            $this->invalid('Stock cannot be restored within the inventory limit. Review the product stock before retrying cancellation.');
                        }
                    }
                    foreach ($items as $item) {
                        $products->get($item->product_id)->increment('stock_quantity', $item->quantity);
                    }
                    $locked->forceFill(['stock_restored_at' => now()]);
                }
                $locked->forceFill(['order_status' => $target, 'status_updated_by' => $admin->id, $target->value.'_at' => now()])->save();

                return $locked;
            }, attempts: 5);
        } catch (QueryException $e) {
            Log::error('Demo order status write failed.', ['sqlstate' => (string) $e->getCode(), 'driver_code' => $e->errorInfo[1] ?? null]);
            $this->invalid('The status could not be saved. Review the order before trying again.');
        }
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['status' => $message]);
    }
}
