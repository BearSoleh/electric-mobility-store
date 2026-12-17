@props(['product'])
<dl class="product-specs" aria-label="Specifications">
    @foreach($product->specifications() as $label => $value)
        <div>
            <dt>{{ $label }}</dt>
            <dd>{{ $value ?? '—' }}</dd>
        </div>
    @endforeach
</dl>
