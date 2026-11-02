@extends('layouts.app')
@section('title','Demo order detail — Electric Mobility Store')
@section('content')
<section class="commerce-page container"><nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('account.orders.index') }}">My orders</a><span aria-hidden="true">/</span><span aria-current="page">Order details</span></nav><h1>Your demo order.</h1><p class="order-reference">{{ $order->order_number }}</p><p class="commerce-muted">@include('components.order-status',['status'=>$order->order_status]) · Unpaid · demo</p><p class="catalog-notice">Academic demo only. No payment is collected and no real delivery is arranged.</p><div class="commerce-grid"><div>@include('components.order-summary')@include('components.order-milestones')</div><aside class="commerce-summary"><h2>Recipient & address</h2>@include('components.order-address')</aside></div><a class="text-link" href="{{ route('account.orders.index') }}">Back to my orders</a></section>
@endsection
