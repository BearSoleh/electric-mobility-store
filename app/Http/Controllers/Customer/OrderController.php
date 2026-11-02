<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\OrderIndexRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(OrderIndexRequest $request): View
    {
        Gate::authorize('viewAny', Order::class);
        $query = Order::where('user_id', $request->user()->id);
        if ($request->filled('status')) {
            $query->where('order_status', $request->validated('status'));
        }

        return view('account.orders.index', ['orders' => $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString()]);
    }

    public function show(Request $request, Order $order): View
    {
        Gate::authorize('view', $order);

        return view('account.orders.show', ['order' => $order->load('items')]);
    }
}
