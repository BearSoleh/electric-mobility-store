<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => 'nullable|string|max:100']);
        $customers = User::where('role', 'customer')->select('id', 'name', 'email', 'created_at')->withCount('orders')
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')))
            ->latest('id')->paginate(15)->withQueryString();

        return view('admin.customers', compact('customers'));
    }

    public function show(int $customer)
    {
        $user = User::where('role', 'customer')->findOrFail($customer, ['id', 'name', 'email', 'created_at']);
        $orders = $user->orders()->latest('id')->paginate(15);

        return view('admin.customer', compact('user','orders'));
    }
}
