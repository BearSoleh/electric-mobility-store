@extends('layouts.app')
@section('title','Your cart — Electric Mobility Store')
@section('content')
<section class="commerce-page container">
<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Cart</span></nav>
<div class="page-intro"><h1>Your cart.</h1><p>Review your demo products and quantities.</p></div>
<p class="catalog-notice">Academic demo. Prices are for reference only. Stock quantities are simulated. Stock is checked again at checkout.</p>
@include('components.commerce-errors')
@if(!$cart->unitCount)<div class="commerce-empty"><h2>Your cart is empty.</h2><a class="button button-lime" href="{{ route('shop.index') }}">Shop demo products</a></div>
@else
<div class="commerce-grid"><div class="cart-lines">
@foreach($cart->lines as $line)
<article class="cart-line">
@if($line['unit_price']!==null)<img src="{{ route('product-media.main',$line['product_id']) }}" alt="{{ $line['name'] }} — academic concept image" width="160" height="120" loading="lazy" data-image-fallback="{{ asset('images/placeholders/product-unavailable.svg') }}">@else<img src="{{ asset('images/placeholders/product-unavailable.svg') }}" alt="Unavailable product image" width="160" height="120">@endif
<div><h2>{{ $line['name'] }}</h2>@if($line['unit_price']!==null)<p class="commerce-muted">{{ App\Support\Money::format($line['unit_price']) }} each</p>@endif
@if($line['error'])<p class="field-error">{{ $line['error'] }}</p>@endif
<div class="cart-line-actions">
@if($line['unit_price']!==null)<form method="POST" action="{{ route('cart.items.update',$line['product_id']) }}" class="quantity-form" data-submit-form>@csrf @method('PATCH')<label for="quantity-{{ $line['product_id'] }}">Quantity</label><input id="quantity-{{ $line['product_id'] }}" type="number" name="quantity" min="1" max="99" value="{{ $line['quantity'] }}" required><button class="button button-dark" type="submit" data-submit-button>Update</button></form>@endif
<form method="POST" action="{{ route('cart.items.destroy',$line['product_id']) }}" data-submit-form>@csrf @method('DELETE')<button class="text-link" type="submit" data-submit-button aria-label="Remove {{ $line['name'] }}">Remove</button></form>
</div></div>
@if($line['is_available'])<p class="cart-line-total">{{ App\Support\Money::format(App\Support\Money::fromMinorUnits($line['line_total_minor']),12) }}</p>@endif
</article>
@endforeach
<a class="text-link" href="{{ route('shop.index') }}">Continue shopping</a>
</div><aside class="commerce-summary" aria-label="Cart summary">@include('components.cart-summary')
@if(auth()->user()?->isAdmin())<p class="commerce-muted">Use a customer account to place a demo order.</p>
@elseif($cart->canCheckout && Route::has('checkout.index'))<a class="button button-lime" href="{{ route('checkout.index') }}">{{ auth()->check()?'Continue to checkout':'Sign in to checkout' }}</a>
@elseif(!$cart->canCheckout)<p class="field-error">Update or remove unavailable items before checkout.</p>@endif
</aside></div>@endif
</section>
@endsection
