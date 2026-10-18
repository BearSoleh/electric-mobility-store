@props(['product','class'=>'','loading'=>'lazy'])
<img class="{{ $class }}" src="{{ $product->main_image_path?route('product-media.main',$product->id):asset('images/placeholders/product-unavailable.svg') }}" data-image-fallback="{{ asset('images/placeholders/product-unavailable.svg') }}" alt="{{ $product->name }} — academic concept image" loading="{{ $loading }}" width="640" height="480">
