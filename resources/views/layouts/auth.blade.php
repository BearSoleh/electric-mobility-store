@extends('layouts.app')
@section('content')
<div class="auth-shell container">
    <aside class="auth-visual" aria-label="Academic concept illustration">
        <img src="{{ asset('images/demo/electric-mobility-hero.png') }}" alt="Unbranded electric bicycle in a concrete shelter, a fictional concept image." width="1536" height="1024">
        <div class="auth-visual-copy"><h2>Every journey<br>starts somewhere.</h2><p>A new perspective on everyday mobility.</p><small>Concept image · Academic project</small></div>
    </aside>
    <section class="auth-form-panel" aria-labelledby="auth-title">
        <div class="auth-form-inner">@yield('auth-content')</div>
    </section>
</div>
@endsection
