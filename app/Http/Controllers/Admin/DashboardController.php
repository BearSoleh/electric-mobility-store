<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.index', ['categoryCount' => Category::count(), 'activeCount' => Product::where('is_active', true)->count(), 'inactiveCount' => Product::where('is_active', false)->count(), 'orderCount' => Order::count(), 'pendingOrderCount' => Order::where('order_status', 'pending_payment')->count()]);
    }
}
