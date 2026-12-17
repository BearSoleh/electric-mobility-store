@props(['product'])
<article class="product-card">
<a class="product-card-image" href="{{ route('products.show',$product->slug) }}" aria-label="View {{ $product->name }}"><x-catalog-image :product="$product" /><span class="demo-badge">DEMO</span></a>
<div class="product-card-copy">
    <p class="product-category">{{ $product->category->name }}</p>
    <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
    @if(array_filter($product->specifications()))
        <x-product-specifications :product="$product" />
    @endif
    <p class="product-price"><span>Demo price</span>{{ App\Support\Money::format($product->price) }}</p>
    <p class="stock-label">{{ $product->stock_quantity > 0 ? 'In stock' : 'Out of stock' }} <span>· Demo availability</span></p>
    <a class="text-link" href="{{ route('products.show', $product->slug) }}">View details</a>
</div>
</article>
