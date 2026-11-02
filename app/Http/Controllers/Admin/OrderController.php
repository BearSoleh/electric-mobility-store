<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderIndexRequest;
use App\Http\Requests\Admin\OrderStatusRequest;
use App\Models\Order;
use App\Services\Orders\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(OrderIndexRequest $request): View
    {
        Gate::authorize('viewAny', Order::class);
        $query = Order::query();
        if ($request->filled('q')) {
            $pattern = '%'.addcslashes($request->validated('q'), '\\%_').'%';
            $query->where(fn ($q) => $q->where('order_number', 'like', $pattern)->orWhere('customer_name', 'like', $pattern)->orWhere('customer_email', 'like', $pattern));
        }
        if ($request->filled('status')) {
            $query->where('order_status', $request->validated('status'));
        }

        return view('admin.orders.index', ['orders' => $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString()]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        return view('admin.orders.show', ['order' => $order->load('items')]);
    }

    public function updateStatus(OrderStatusRequest $request, Order $order, OrderStatusService $service): RedirectResponse
    {
        Gate::authorize('updateStatus', $order);
        $service->transition($order, $request->user(), OrderStatus::from($request->validated('expected_status')), OrderStatus::from($request->validated('status')));

        return to_route('admin.orders.show', $order)->with('status', 'Demo order status saved. No payment has been processed.');
    }
}
