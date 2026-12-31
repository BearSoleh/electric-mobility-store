@extends('layouts.admin')
@section('title', 'Administrator workspace — Electric Mobility Store')
@section('admin-content')
<section class="account-shell container">
    <div class="page-intro"><h1>Administrator workspace</h1><p>Welcome, {{ auth()->user()->name }}. Your administrator access is active.</p></div>
    <div class="account-grid">
        <section class="identity-panel"><h2>Signed in securely</h2><dl><div><dt>Administrator</dt><dd>{{ auth()->user()->name }}</dd></div><div><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div></dl></section>
        <section class="account-next"><h2>Store overview.</h2><dl class="dashboard-counts"><div><dt>Categories</dt><dd>{{ $categoryCount }}</dd></div><div><dt>Active products</dt><dd>{{ $activeCount }}</dd></div><div><dt>Inactive products</dt><dd>{{ $inactiveCount }}</dd></div><div><dt>Total orders</dt><dd>{{ $orderCount }}</dd></div><div><dt>Pending orders</dt><dd>{{ $pendingOrderCount }}</dd></div><div><dt>New enquiries</dt><dd>{{ $newCount }}</dd></div><div><dt>Customers</dt><dd>{{ $customerCount }}</dd></div></dl><div class="editor-actions"><a class="text-link" href="{{ route('admin.enquiries.index') }}">Manage enquiries</a><a class="text-link" href="{{ route('admin.customers.index') }}">View customers</a><a class="button button-dark" href="{{ route('admin.products.index') }}">Manage products</a><a class="text-link" href="{{ route('admin.categories.index') }}">Manage categories</a><a class="text-link" href="{{ route('admin.orders.index') }}">Manage orders</a></div></section>
    </div>
</section>
@endsection
