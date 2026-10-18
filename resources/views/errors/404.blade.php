@extends('layouts.app')
@section('title','Page not found — Electric Mobility Store')
@section('content')
<section class="error-page container"><h1>Page not found.</h1><p>This page or product is unavailable. Browse the shop to find an active demo listing.</p><a class="button button-dark" href="{{ route('shop.index') }}">Back to shop</a><a class="text-link" href="{{ route('home') }}">Home</a></section>
@endsection
