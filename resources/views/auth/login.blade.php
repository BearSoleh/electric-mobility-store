@extends('layouts.auth')
@section('title', $adminOnly ? 'Administrator sign in — Electric Mobility Store' : 'Sign in — Electric Mobility Store')
@section('auth-content')
    <h1 id="auth-title">{{ $adminOnly ? 'Administrator sign in' : 'Welcome back.' }}</h1>
    <p class="form-intro">{{ $adminOnly ? 'Sign in with your administrator account to access the workspace.' : 'Sign in to your Electric Mobility account.' }}</p>
    @if(!$adminOnly && session('checkout_after_auth'))<p class="form-note">Sign in to continue your demo checkout. Your cart will be kept.</p>@endif
    @if($errors->any())<div class="form-alert" role="alert">We could not sign you in. Check the message below.</div>@endif
    <form method="POST" action="{{ route($adminOnly ? 'admin.login.store' : 'login.store') }}" class="auth-form" data-submit-form>
        @csrf
        <x-form-input name="email" label="Email" type="email" autocomplete="username" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
        <label class="checkbox-label"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
        <button class="button button-lime button-full" type="submit" data-submit-button>Sign in</button>
    </form>
    @unless($adminOnly)<p class="form-switch">New here? <a href="{{ route('register') }}">Create an account</a></p>@endunless
    <p class="form-note">{{ $adminOnly ? 'Administrator access is provisioned securely. Public registration creates customer accounts only.' : 'Academic demo. Your password is never displayed or shared.' }}</p>
@endsection
