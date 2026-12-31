@extends('layouts.admin')
@section('title','Product details — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>{{ $product->name }}</h1><p>Product · {{ $product->is_active?'Active':'Inactive' }}{{ $product->category->is_active?'':' · Category inactive' }}</p></div><a class="button button-dark" href="{{ route('admin.products.edit',$product) }}">Edit product</a></div>
<div class="admin-product-overview"><div><x-catalog-image :product="$product" class="admin-product-image" />@if($product->images->isNotEmpty())<div class="gallery-strip">@foreach($product->images as $image)<img src="{{ route('product-media.gallery',[$product->id,$image->id]) }}" alt="{{ $image->alt_text }}" width="200" height="160" data-image-fallback="{{ asset('images/placeholders/product-unavailable.svg') }}">@endforeach</div>@endif</div>
<dl class="detail-list"><div><dt>Category</dt><dd><a class="text-link" href="{{ route('admin.categories.show',$product->category) }}">{{ $product->category->name }}</a></dd></div><div><dt>Slug</dt><dd>{{ $product->slug }}</dd></div><div><dt>SKU</dt><dd>{{ $product->sku?:'Not provided' }}</dd></div><div><dt>Brand</dt><dd>{{ $product->brand?:'Not provided' }}</dd></div><div><dt>Price</dt><dd>{{ App\Support\Money::format($product->price) }}</dd></div>@if($product->compare_at_price)<div><dt>Compare-at</dt><dd>{{ App\Support\Money::format($product->compare_at_price) }}</dd></div>@endif<div><dt>Stock</dt><dd>{{ $product->stock_quantity }}</dd></div><div><dt>Homepage</dt><dd>{{ $product->is_featured?'Featured':'Not featured' }}</dd></div></dl></div>
@if(str_starts_with((string)$product->demo_key,'canva-') && !$product->is_active)
    <p class="catalog-notice">Draft. Confirm price, stock and photo before publishing.</p>
@endif
<x-ride-specs :product="$product" />
@if($product->short_description)<p class="plain-copy">{{ $product->short_description }}</p>@endif
<section class="editor-section"><h2>Description</h2><p class="plain-copy">{{ $product->description }}</p></section>
<section class="danger-section"><h2>Archive product</h2><p>Archiving removes this product from the storefront and working product list. Its record and images are retained. To hide it temporarily, edit the product and turn off Active product.</p><form method="POST" action="{{ route('admin.products.destroy',$product) }}">@csrf @method('DELETE')<label class="checkbox-label"><input name="confirm_archive" type="checkbox" value="1" required>I confirm archiving {{ $product->name }}.</label><button class="button button-danger" type="submit">Archive product</button></form></section>
<a class="text-link" href="{{ route('admin.products.index') }}">Back to products</a>
@endsection
