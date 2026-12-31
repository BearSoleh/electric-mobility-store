@extends('layouts.app')
@section('content')
<div class="admin-shell container">
    <nav class="admin-nav" aria-label="Administrator navigation">
        <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Overview</a>
        <a href="{{ route('admin.categories.index') }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>Categories</a>
        @if(Route::has('admin.products.index'))<a href="{{ route('admin.products.index') }}" @if(request()->routeIs('admin.products.*')) aria-current="page" @endif>Products</a>@endif
        <a href="{{ route('admin.orders.index') }}" @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif>Orders</a>
        @foreach(['enquiries','customers'] as $section)
            <a href="{{ route("admin.$section.index") }}" @if(request()->routeIs("admin.$section.*")) aria-current="page" @endif>{{ ucfirst($section) }}</a>
        @endforeach
        <a href="{{ route('home') }}">View storefront</a>
    </nav>
    @if($errors->any())<div class="form-alert" role="alert"><p>Please check the following:</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('admin-content')
</div>
@endsection
