@extends('layouts.admin')
@section('title','Manage products — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Products</h1><p>Manage demo products, images, stock and storefront visibility.</p></div><a class="button button-lime" href="{{ route('admin.products.create') }}">Add product</a></div>
<form class="catalog-toolbar" method="GET" action="{{ route('admin.products.index') }}">
<div class="form-field"><label for="q">Search products</label><div class="input-wrap"><input id="q" name="q" maxlength="100" value="{{ $filters['q']??'' }}" placeholder="Name, brand or SKU"></div></div>
<div class="form-field"><label for="category">Category</label><select id="category" name="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)($filters['category']??'')===(string)$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="form-field"><label for="status">Status</label><select id="status" name="status">@foreach(['all'=>'All statuses','active'=>'Active','inactive'=>'Inactive'] as $value=>$label)<option value="{{ $value }}" @selected(($filters['status']??'all')===$value)>{{ $label }}</option>@endforeach</select></div>
<button class="button button-dark" type="submit">Apply</button><a class="text-link" href="{{ route('admin.products.index') }}">Clear filters</a>
</form>
@if($products->isEmpty())<div class="empty-state"><h2>No products found.</h2><p>Add a demo product or clear your filters.</p></div>@else
<div class="record-list">@foreach($products as $product)<article class="record-row product-row"><div class="record-product"><x-catalog-image :product="$product" class="record-thumbnail" /><div><a class="record-title" href="{{ route('admin.products.show',$product) }}">{{ $product->name }}</a><small>{{ $product->category->name }} · {{ $product->sku?:'No SKU' }}</small></div></div><div><span class="mobile-label">Demo price: </span>{{ App\Support\Money::format($product->price) }}<small>Stock: {{ $product->stock_quantity }}</small></div><span>{{ $product->is_active?'Active':'Inactive' }}</span><div class="record-actions"><a href="{{ route('admin.products.show',$product) }}">View</a><a href="{{ route('admin.products.edit',$product) }}">Edit</a></div></article>@endforeach</div>
{{ $products->links() }}@endif
@endsection
