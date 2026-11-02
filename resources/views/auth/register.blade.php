@extends('layouts.auth')
@section('title', 'Create account — Electric Mobility Store')
@section('auth-content')
    <h1 id="auth-title">Your next chapter.</h1>
    <p class="form-intro">Create your account and be part of the journey.</p>
    @if(session('checkout_after_auth'))<p class="form-note">Create an account to continue your demo checkout. Your cart will be kept.</p>@endif
    @if($errors->any())<div class="form-alert" role="alert">Please check the highlighted fields and try again.</div>@endif
    <form method="POST" action="{{ route('register.store') }}" class="auth-form" data-submit-form>
        @csrf
        <x-form-input name="name" label="Name" autocomplete="name" required />
        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" hint="Use at least 8 characters, up to 72 bytes." required />
        <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
        <button class="button button-lime button-full" type="submit" data-submit-button>Create account</button>
    </form>
    <p class="form-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    <p class="form-note">Academic demo ordering only. No payment is collected and no real delivery is arranged.</p>
@endsection
