@extends('layouts.app')
@section('title',($currentCategory?->name??'Shop').' — Electric Mobility Store')
@section('content')
<section class="catalog-page container">
<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>@if($currentCategory)<a href="{{ route('shop.index') }}">Shop</a><span aria-hidden="true">/</span><span aria-current="page">{{ $currentCategory->name }}</span>@else<span aria-current="page">Shop</span>@endif</nav>
<div class="catalog-intro"><h1>{{ $currentCategory?->name??'Shop electric mobility.' }}</h1><p>Find your way to move. Browse the academic demo catalogue.</p></div>
<p class="catalog-notice">Academic demo. Prices are for reference only. Stock quantities are simulated. Demo ordering only; no payment or real delivery.</p>
@if($errors->any())<div class="form-alert" role="alert"><p>Please check your search or filters:</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<x-catalog-filters :categories="$categories" :filters="$filters" />
<p class="result-count">{{ $products->total() }} {{ $products->total()===1?'product':'products' }} found</p>
@if($products->isEmpty())<div class="empty-state"><h2>No products found.</h2><p>Try another search, choose a different category or clear your filters.</p><a class="button button-dark" href="{{ route('shop.index') }}">Clear filters</a></div>@else
<div class="product-grid">@foreach($products as $product)<x-product-card :product="$product" />@endforeach</div>
<div class="catalog-pagination">{{ $products->links() }}</div>@endif
</section>
@endsection
