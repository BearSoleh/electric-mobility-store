@extends('layouts.admin')
@section('title','Manage demo orders — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Demo orders</h1><p>Review academic demo orders and their allowed status transitions.</p></div></div>
<form class="catalog-toolbar" method="GET" action="{{ route('admin.orders.index') }}"><x-form-input name="q" label="Search orders" :value="request('q')" maxlength="100" placeholder="Order number, recipient or email" />@include('components.order-filter')<button class="button button-dark" type="submit">Apply</button><a class="text-link" href="{{ route('admin.orders.index') }}">Clear filters</a></form>
<p class="catalog-notice">All orders are academic demos. Status changes do not process payment or arrange delivery.</p>
@if($orders->isEmpty())<div class="commerce-empty"><h2>No demo orders found.</h2><a class="text-link" href="{{ route('admin.orders.index') }}">Clear filters</a></div>@else<div class="record-list">@foreach($orders as $order)<article class="record-row order-record"><div><a class="record-title" href="{{ route('admin.orders.show',$order) }}">{{ $order->order_number }}</a><small>{{ $order->customer_name }} · {{ $order->created_at->timezone('Asia/Kuala_Lumpur')->format('d M Y, H:i') }} MYT</small></div><div>{{ App\Support\Money::format($order->total,12) }}</div><div>@include('components.order-status',['status'=>$order->order_status])</div><a class="text-link" href="{{ route('admin.orders.show',$order) }}">View order</a></article>@endforeach</div>{{ $orders->links() }}@endif
@endsection
