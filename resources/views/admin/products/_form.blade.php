@csrf
@php
    $oldRemovals = old('remove_gallery', []);
    $oldRemovals = is_array($oldRemovals) ? array_map('strval', array_filter($oldRemovals, 'is_scalar')) : [];
    $selectedCategory = old('category_id', $product->category_id);
    $selectedCategory = is_scalar($selectedCategory) ? (string) $selectedCategory : '';
@endphp
<section class="editor-section"><h2>Product details</h2><p class="form-intro">Products in this academic prototype are labelled demo content.</p>
<div class="editor-grid">
<x-form-input name="name" label="Name" :value="$product->name" required maxlength="160" />
<div class="form-field"><label for="category_id">Category</label><select name="category_id" id="category_id" required><option value="">Choose a category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($selectedCategory===(string)$category->id)>{{ $category->name }}{{ $category->is_active?'':' (inactive)' }}</option>@endforeach</select>@error('category_id')<p class="field-error">{{ $message }}</p>@enderror</div>
<x-form-input name="slug" label="Slug" :value="$product->slug" maxlength="180" hint="Lowercase letters, numbers and hyphens. Leave empty on creation to generate it from the name." />
<x-form-input name="sku" label="SKU" :value="$product->sku" maxlength="64" />
<x-form-input name="brand" label="Brand (optional)" :value="$product->brand" maxlength="100" />
<x-form-input name="short_description" label="Short description (optional)" :value="$product->short_description" maxlength="300" />
<div class="form-field field-wide"><label for="description">Description</label><textarea id="description" name="description" rows="6" maxlength="10000" required>{{ old('description',$product->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror<p class="field-hint">Use plain text and only product information you can verify.</p></div>
</div></section>
<section class="editor-section">
    <h2>Specifications</h2>
    <p class="form-intro">These values appear in the homepage comparison and product listings. Leave unknown values blank.</p>
    <div class="editor-grid">
        <x-form-input name="motor_w" label="Motor power (W)" :value="$product->motor_w"
            type="number" min="1" max="9999999" step="1" />
        <x-form-input name="max_range_km" label="Maximum range (km)" :value="$product->max_range_km"
            type="number" min="0.01" max="99999.99" step="0.01" />
        <x-form-input name="battery_v" label="Battery voltage (V)" :value="$product->battery_v"
            type="number" min="0.01" max="99999.99" step="0.01" />
        <x-form-input name="battery_ah" label="Battery capacity (Ah)" :value="$product->battery_ah"
            type="number" min="0.01" max="99999.99" step="0.01" />
    </div>
</section>
<section class="editor-section"><h2>Pricing &amp; stock</h2><div class="editor-grid">
<x-form-input name="price" label="Demo price (RM)" :value="$product->price" required inputmode="decimal" hint="Use a number without commas, with up to two decimal places." />
<x-form-input name="compare_at_price" label="Compare-at price (optional, RM)" :value="$product->compare_at_price" inputmode="decimal" hint="If provided, this must be greater than the demo price." />
<x-form-input name="stock_quantity" label="Demo stock quantity" :value="$product->stock_quantity" type="number" min="0" max="1000000" step="1" required />
</div><p class="field-hint">Stock counts are for demo orders only. Pre-orders are not available in this phase.</p></section>
<section class="editor-section"><h2>Images</h2><p class="form-intro">JPEG, PNG or WebP, up to 2MB each and 6000px per side. Use images you own or have permission to use.</p>
@if($product->exists && $product->main_image_path)<x-catalog-image :product="$product" class="editor-main-image" />@endif
<div class="editor-grid"><div class="form-field"><label for="main_image">{{ $product->main_image_path?'Replace main image':'Main image (optional)' }}</label><input id="main_image" name="main_image" type="file" accept="image/jpeg,image/png,image/webp">@error('main_image')<p class="field-error">{{ $message }}</p>@enderror<p class="field-hint">Leave empty to keep the current image.</p></div>
<div class="form-field"><label for="gallery">Gallery images (optional)</label><input id="gallery" name="gallery[]" type="file" multiple accept="image/jpeg,image/png,image/webp"><p class="field-hint">Keep up to two gallery images in total. File selections must be made again after a validation error.</p></div></div>
@if($product->exists && $product->images->isNotEmpty())<div class="gallery-editor">@foreach($product->images as $image)<div><img src="{{ route('product-media.gallery',[$product->id,$image->id]) }}" alt="{{ $image->alt_text }}" width="180" height="140" data-image-fallback="{{ asset('images/placeholders/product-unavailable.svg') }}"><label class="checkbox-label"><input type="checkbox" name="remove_gallery[]" value="{{ $image->id }}" @checked(in_array((string)$image->id,$oldRemovals,true))>Remove this gallery image when saved</label></div>@endforeach</div>@endif
</section>
<section class="editor-section"><h2>Visibility</h2><input type="hidden" name="is_active" value="0"><label class="checkbox-label"><input name="is_active" type="checkbox" value="1" @checked(old('is_active',$product->is_active))>Active product</label><p class="field-hint">Public visibility also requires an active category.</p><input type="hidden" name="is_featured" value="0"><label class="checkbox-label visibility-featured"><input name="is_featured" type="checkbox" value="1" @checked(old('is_featured',$product->is_featured))>Feature on the homepage</label></section>
<div class="editor-actions"><button class="button button-lime" type="submit" data-submit-button data-loading-label="Saving…">Save product</button><a class="text-link" href="{{ $product->exists?route('admin.products.show',$product):route('admin.products.index') }}">Cancel</a></div>
