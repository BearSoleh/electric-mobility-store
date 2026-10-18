@extends('layouts.app')
@section('title',$product->name.' — Electric Mobility Store')
@section('content')
<article class="product-page container">
<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('shop.index') }}">Shop</a><span aria-hidden="true">/</span><a href="{{ route('shop.category',$product->category->slug) }}">{{ $product->category->name }}</a><span aria-hidden="true">/</span><span aria-current="page">{{ $product->name }}</span></nav>
<div class="product-detail-grid"><div class="product-visual"><x-catalog-image :product="$product" class="product-main-image" loading="eager" />@if($product->images->isNotEmpty())<div class="gallery-strip">@foreach($product->images as $image)<a href="{{ route('product-media.gallery',[$product->id,$image->id]) }}" aria-label="Open gallery image {{ $loop->iteration }}"><img src="{{ route('product-media.gallery',[$product->id,$image->id]) }}" alt="{{ $image->alt_text }}" loading="lazy" width="200" height="160" data-image-fallback="{{ asset('images/placeholders/product-unavailable.svg') }}"></a>@endforeach</div>@endif</div>
<div class="product-information"><h1>{{ $product->name }}</h1><span class="demo-badge demo-badge-inline">DEMO</span><p class="product-detail-category"><a class="text-link" href="{{ route('shop.category',$product->category->slug) }}">{{ $product->category->name }}</a></p><p class="product-detail-price"><span>Demo price</span>{{ App\Support\Money::format($product->price) }}@if($product->compare_at_price)<del>{{ App\Support\Money::format($product->compare_at_price) }}</del>@endif</p>
<p class="stock-label">{{ $product->stock_quantity>0?'In stock':'Out of stock' }} · Demo availability</p>
@if($product->short_description)<p class="product-summary plain-copy">{{ $product->short_description }}</p>@endif
<dl class="detail-list">@if($product->brand)<div><dt>Brand</dt><dd>{{ $product->brand }}</dd></div>@endif @if($product->sku)<div><dt>SKU</dt><dd>{{ $product->sku }}</dd></div>@endif</dl>
<p class="catalog-notice">Academic demo. Prices and availability are fictional; ordering is not available.</p><a class="button button-dark" href="{{ route('shop.category',$product->category->slug) }}">Back to shop</a>
</div></div>
<section class="product-description"><h2>About this demo product</h2><p class="plain-copy">{{ $product->description }}</p></section>
</article>
@endsection
