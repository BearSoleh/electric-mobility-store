@extends('layouts.app')
@section('title','Please try again — Electric Mobility Store')
@section('content')<section class="commerce-page container commerce-empty"><h1>Please try again shortly.</h1><p>We could not complete this request. Review your cart or orders before submitting again.</p><a class="button button-lime" href="{{ route('cart.index') }}">Go to cart</a>@if(Route::has('account.orders.index'))<a class="text-link" href="{{ route('account.orders.index') }}">My orders</a>@endif</section>@endsection
