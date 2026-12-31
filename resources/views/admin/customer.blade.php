@extends('layouts.admin')
@section('title', 'Customer details — EFORGE')
@section('admin-content')
<a class="text-link" href="{{ route('admin.customers.index') }}">← Customers</a>
<div class="page-intro desk-profile">
    <h1>{{ $user->name }}</h1>
    <p>{{ $user->email }} · Joined {{ $user->created_at?->timezone('Asia/Kuala_Lumpur')->format('d M Y') }}</p>
</div>
<h2>Orders ({{ $orders->total() }})</h2>
@forelse($orders as $order)
    <a class="desk-row" href="{{ route('admin.orders.show',$order) }}">
        <strong>{{ $order->order_number }}</strong> · {{ App\Support\Money::format($order->total,12) }}
        @include('components.order-status',['status'=>$order->order_status])
    </a>
@empty
    <p>This customer has no orders yet.</p>
@endforelse
{{ $orders->links() }}
@endsection
