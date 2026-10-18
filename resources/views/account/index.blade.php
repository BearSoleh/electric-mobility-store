@extends('layouts.app')
@section('title', 'My account — Electric Mobility Store')
@section('content')
<section class="account-shell container">
    <div class="page-intro"><h1>Your account.</h1><p>Welcome, {{ auth()->user()->name }}. Your next journey starts here.</p></div>
    <div class="account-grid">
        <section class="identity-panel" aria-labelledby="identity-title"><h2 id="identity-title">Account details</h2><dl><div><dt>Name</dt><dd>{{ auth()->user()->name }}</dd></div><div><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div><div><dt>Account type</dt><dd>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Customer' }}</dd></div></dl></section>
        <section class="account-next"><h2>Keep moving forward.</h2><p>Browse the demo catalogue, search the mobility categories and view individual product details. Ordering is not available yet.</p><a class="button button-dark" href="{{ route('shop.index') }}">Shop mobility</a></section>
    </div>
</section>
@endsection
