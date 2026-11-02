@extends('layouts.app')
@section('title','Review your order — Electric Mobility Store')
@section('content')<section class="commerce-page container commerce-empty"><h1>This checkout was already used.</h1><p>The submitted details differ from the order already placed. Review your existing order or start a new checkout from your cart.</p>@if(Route::has('account.orders.index'))<a class="button button-lime" href="{{ route('account.orders.index') }}">My orders</a>@endif<a class="text-link" href="{{ route('cart.index') }}">Go to cart</a></section>@endsection
