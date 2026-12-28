@extends('layouts.app')
@section('title', 'My account — Electric Mobility Store')
@section('content')
<section class="account-shell container">
    <div class="page-intro"><h1>Your account.</h1><p>Welcome, {{ auth()->user()->name }}. Your next journey starts here.</p></div>
    <div class="account-grid">
        <section class="identity-panel" aria-labelledby="identity-title"><h2 id="identity-title">Account details</h2><dl><div><dt>Name</dt><dd>{{ auth()->user()->name }}</dd></div><div><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div><div><dt>Account type</dt><dd>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Customer' }}</dd></div></dl>
            @unless(auth()->user()->isAdmin())
                <details class="account-edit" @if($errors->has('name')) open @endif>
                    <summary class="text-link">Edit name</summary>
                    <form method="POST" action="{{ route('account.name') }}">
                        @csrf
                        @method('PATCH')
                        <x-form-input name="name" label="Full name" autocomplete="name" :value="auth()->user()->name" maxlength="255" required />
                        <button class="button button-dark" type="submit">Save name</button>
                    </form>
                </details>
            @endunless
        </section>
        <section class="account-next"><h2>Keep moving forward.</h2><p>Browse the catalogue and review your orders. No payment is collected and no real delivery is arranged.</p><div class="editor-actions"><a class="button button-dark" href="{{ route('shop.index') }}">Shop mobility</a>@unless(auth()->user()->isAdmin())<a class="text-link" href="{{ route('account.orders.index') }}">My orders</a>@endunless</div></section>
    </div>
</section>
@endsection
