@extends('layouts.app')
@section('title', 'Access denied — Electric Mobility Store')
@section('content')
<section class="error-page container"><h1>Access denied</h1><p>Your account does not have permission to open this page.</p><a class="button button-dark" href="{{ route('home') }}">Back to home</a>@auth<a class="text-link" href="{{ route('account') }}">Go to my account</a>@endauth</section>
@endsection
