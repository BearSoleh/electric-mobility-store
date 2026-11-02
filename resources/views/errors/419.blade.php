@extends('layouts.app')
@section('title','Session expired — Electric Mobility Store')
@section('content')<section class="commerce-page container commerce-empty"><h1>Your session expired.</h1><p>Open your cart and review your items before trying again. Your last form has not been submitted again.</p><a class="button button-lime" href="{{ route('cart.index') }}">Go to cart</a><a class="text-link" href="{{ route('login') }}">Sign in</a></section>@endsection
