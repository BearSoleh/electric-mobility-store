@extends('layouts.app')
@section('title','Demo checkout — Electric Mobility Store')
@section('content')
<section class="commerce-page container"><nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('cart.index') }}">Cart</a><span aria-hidden="true">/</span><span aria-current="page">Checkout</span></nav>
<div class="page-intro"><h1>Demo checkout.</h1><p>Review your details and demo total.</p></div><p class="catalog-notice">Manual payment / academic demo checkout. No payment is collected and no real delivery is arranged.</p>
@include('components.commerce-errors')
<form method="POST" action="{{ route('checkout.store') }}" data-submit-form class="commerce-grid checkout-form">@csrf<input type="hidden" name="checkout_key" value="{{ $quote->key }}">
<div><h2>Recipient & address</h2><div class="editor-grid checkout-fields">
<x-form-input name="customer_name" label="Recipient name" :value="$customer->name" autocomplete="shipping name" maxlength="100" required />
<x-form-input name="customer_email" label="Email" type="email" :value="$customer->email" autocomplete="email" maxlength="254" required />
<x-form-input name="phone" label="Phone" type="tel" autocomplete="shipping tel" maxlength="25" hint="Use 7 to 15 digits; an international + prefix is optional." required />
<div class="form-field"><label for="country">Country</label><input id="country" name="country" value="Malaysia" readonly class="checkout-country"><p class="field-hint">Malaysia only for this academic demo.</p></div>
<div class="field-wide"><x-form-input name="shipping_address_line_1" label="Address line 1" autocomplete="shipping address-line1" maxlength="200" required /></div>
<div class="field-wide"><x-form-input name="shipping_address_line_2" label="Address line 2 (optional)" autocomplete="shipping address-line2" maxlength="200" /></div>
<x-form-input name="city" label="City" autocomplete="shipping address-level2" maxlength="100" required />
<div class="form-field"><label for="state">State or federal territory</label><select id="state" name="state" autocomplete="shipping address-level1" required aria-invalid="{{ $errors->has('state')?'true':'false' }}" @if($errors->has('state')) aria-describedby="state-error" @endif><option value="">Choose a state or territory</option>@foreach(config('commerce.states') as $state)<option value="{{ $state }}" @selected(old('state')===$state)>{{ $state }}</option>@endforeach</select>@error('state')<p class="field-error" id="state-error">{{ $message }}</p>@enderror</div>
<x-form-input name="postcode" label="Postcode" autocomplete="shipping postal-code" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" hint="Five digits, including any leading zero." required />
<div class="form-field field-wide"><label for="notes">Order notes (optional)</label><textarea id="notes" name="notes" maxlength="1000" rows="3" aria-invalid="{{ $errors->has('notes')?'true':'false' }}">{{ is_string(old('notes'))?old('notes'):'' }}</textarea>@error('notes')<p class="field-error">{{ $message }}</p>@enderror</div></div><a class="text-link" href="{{ route('cart.index') }}">Back to cart</a></div>
<aside class="commerce-summary" aria-label="Checkout review"><h2>Your demo items</h2><ul class="checkout-items">@foreach($quote->lines as $line)<li><strong>{{ $line['name'] }}</strong><span>{{ $line['quantity'] }} × {{ App\Support\Money::format($line['unit_price']) }}</span></li>@endforeach</ul>@include('components.cart-summary')
<label class="checkbox-label checkout-ack"><input type="checkbox" name="acknowledgement" value="1" required><span>I understand this is an academic demo and no payment will be processed.</span></label>@error('acknowledgement')<p class="field-error">{{ $message }}</p>@enderror
<button class="button button-lime" type="submit" data-submit-button data-loading-label="Placing demo order…">Place demo order</button><p class="field-hint">Prices and stock are checked again when you submit.</p></aside>
</form></section>
@endsection
