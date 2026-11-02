@extends('layouts.app')
@section('title','My orders — Electric Mobility Store')
@section('content')
<section class="commerce-page container"><nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('account') }}">My account</a><span aria-hidden="true">/</span><span aria-current="page">My orders</span></nav><div class="page-intro"><h1>My demo orders.</h1><p>Your academic demo order history. No real payments or deliveries.</p></div>
@include('components.commerce-errors')<form class="catalog-toolbar" method="GET" action="{{ route('account.orders.index') }}">@include('components.order-filter')<button class="button button-dark" type="submit">Apply</button><a class="text-link" href="{{ route('account.orders.index') }}">Clear filters</a></form>
@if($orders->isEmpty())<div class="commerce-empty"><h2>No demo orders yet.</h2><a class="button button-lime" href="{{ route('shop.index') }}">Shop demo products</a></div>@else
<div class="record-list">@foreach($orders as $order)<article class="record-row order-record"><div><a class="record-title" href="{{ route('account.orders.show',$order->order_number) }}">{{ $order->order_number }}</a><small>{{ $order->created_at->timezone('Asia/Kuala_Lumpur')->format('d M Y, H:i') }} MYT</small></div><div>{{ App\Support\Money::format($order->total,12) }}</div><div>@include('components.order-status',['status'=>$order->order_status])</div><a class="text-link" href="{{ route('account.orders.show',$order->order_number) }}">View order</a></article>@endforeach</div>{{ $orders->links() }}@endif
</section>
@endsection
