@extends('layouts.app')
@section('content')
<section class="hero" aria-labelledby="hero-title">
    <img class="hero-media" src="{{ asset('images/demo/electric-mobility-hero.png') }}" alt="An unbranded electric bicycle in warm architectural light, a fictional academic concept." width="1536" height="1024" fetchpriority="high">
    <div class="hero-content container"><div class="hero-copy">
        <h1 id="hero-title"><span>Move forward.</span><span>Ride electric.</span></h1>
        <p>Explore electric bicycles, bikes, scooters and motorcycles.</p>
        <div class="hero-actions"><a class="button button-lime" href="{{ route('shop.index') }}">Shop mobility</a><a class="text-link" href="{{ route('about') }}">About EFORGE</a></div>
    </div></div>
    <p class="hero-caption">Concept image · Academic demo</p>
</section>
<section id="shop" class="shop-section container" aria-labelledby="shop-title">
    <div class="section-heading"><h2 id="shop-title">Find your way to move.</h2><p>Different categories. Different possibilities.<br>Select a category to browse the demo catalogue.</p></div>
    <div class="category-grid">
        @foreach($categories as $category)
            <a class="category" href="{{ route('shop.category',$category->slug) }}"><div class="category-art category-{{ $category->demo_key??'generic' }}" role="img" aria-label="{{ $category->name }} concept illustration"></div><span class="category-label"><span>{{ $category->name }}</span><svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 10h14M11 4l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg></span></a>
        @endforeach
    </div>
    @if($categories->isEmpty())<p class="preview-note">The demo catalogue is being prepared. Visit the shop to check available listings.</p>@endif
    <p class="preview-note">Concept images · Academic demo catalogue. Prices are for reference only. Stock quantities are simulated. Demo ordering only; no payment or real delivery.</p>
</section>
@if($featured->isNotEmpty())
<section class="featured-section container"><div class="section-heading"><h2>Featured demo products.</h2><a class="text-link" href="{{ route('shop.index') }}">View all products</a></div><div class="product-grid featured-grid">@foreach($featured as $product)<x-product-card :product="$product" />@endforeach</div></section>
@endif
@include('components.model-comparison')
<section class="project-strip"><div class="container project-strip-inner">
    <h2>A new journey.<br>Built one step at a time.</h2>
    <div><p>Electric Mobility Store — Academic Demo is an independent learning project. Take a look around, get to know the categories and create your account.</p>@auth<a class="button button-dark" href="{{ route('account') }}">Go to my account</a>@else<a class="button button-dark" href="{{ route('register') }}">Create account</a>@endauth</div>
</div></section>
@endsection
