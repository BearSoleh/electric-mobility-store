@extends('layouts.app')
@section('title','Demo order placed — Electric Mobility Store')
@section('content')
<section class="commerce-page container"><div class="page-intro"><h1>Demo order placed.</h1><p>No payment has been processed.</p></div><p class="order-reference">{{ $order->order_number }}</p><p class="commerce-muted">{{ $order->created_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, H:i') }} MYT · {{ $order->order_status->label() }} (demo) · Unpaid · demo</p>
<p class="catalog-notice">Academic demo only. No payment is collected and no real delivery is arranged.</p>
<div class="commerce-grid"><div>@include('components.order-summary')</div><aside class="commerce-summary"><h2>Recipient & address</h2>@include('components.order-address')</aside></div>
<div class="editor-actions">@if(Route::has('account.orders.index'))<a class="button button-lime" href="{{ route('account.orders.index') }}">View my orders</a>@else<a class="button button-lime" href="{{ route('account') }}">My account</a>@endif<a class="text-link" href="{{ route('shop.index') }}">Continue shopping</a></div></section>
@endsection
