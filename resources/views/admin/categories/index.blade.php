@extends('layouts.admin')
@section('title','Manage categories — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Categories</h1><p>Organise the demo catalogue and control category visibility.</p></div><a class="button button-lime" href="{{ route('admin.categories.create') }}">Add category</a></div>
<form class="catalog-toolbar" method="GET" action="{{ route('admin.categories.index') }}">
<div class="form-field"><label for="q">Search categories</label><div class="input-wrap"><input id="q" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}"></div></div>
<div class="form-field"><label for="status">Status</label><select id="status" name="status">@foreach(['all'=>'All statuses','active'=>'Active','inactive'=>'Inactive'] as $value=>$label)<option value="{{ $value }}" @selected(($filters['status']??'all')===$value)>{{ $label }}</option>@endforeach</select></div>
<button class="button button-dark" type="submit">Apply</button><a class="text-link" href="{{ route('admin.categories.index') }}">Clear filters</a>
</form>
@if($categories->isEmpty())<div class="empty-state"><h2>No categories found.</h2><p>Add a category or clear the filters to continue.</p></div>@else
<div class="record-list"><div class="record-row record-head"><span>Name / slug</span><span>Status</span><span>Products</span><span>Actions</span></div>
@foreach($categories as $category)<article class="record-row"><div><a class="record-title" href="{{ route('admin.categories.show',$category) }}">{{ $category->name }}</a><small>{{ $category->slug }}</small></div><span><span class="mobile-label">Status: </span>{{ $category->is_active?'Active':'Inactive' }}</span><span><span class="mobile-label">Products: </span>{{ $category->products_count }}</span><div class="record-actions"><a href="{{ route('admin.categories.show',$category) }}">View</a><a href="{{ route('admin.categories.edit',$category) }}">Edit</a></div></article>@endforeach
</div>{{ $categories->links() }}@endif
@endsection
