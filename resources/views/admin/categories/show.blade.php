@extends('layouts.admin')
@section('title','Category details — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>{{ $category->name }}</h1><p>{{ $category->is_active?'Active':'Inactive' }} · {{ $productCount }} products, including archived records</p></div><a class="button button-dark" href="{{ route('admin.categories.edit',$category) }}">Edit category</a></div>
<dl class="detail-list"><div><dt>Slug</dt><dd>{{ $category->slug }}</dd></div><div><dt>Description</dt><dd class="plain-copy">{{ $category->description?:'No description provided.' }}</dd></div></dl>
<section class="danger-section"><h2>Delete category</h2>@if($productCount)<p>This category contains products. Reassign them before deleting it; archived products also keep their category.</p>@else<p>Delete this empty category permanently. This action cannot be undone.</p><form method="POST" action="{{ route('admin.categories.destroy',$category) }}">@csrf @method('DELETE')<label class="checkbox-label"><input name="confirm_delete" type="checkbox" value="1" required>I confirm deletion of {{ $category->name }}.</label><button class="button button-danger" type="submit">Delete category</button></form>@endif</section>
<a class="text-link" href="{{ route('admin.categories.index') }}">Back to categories</a>
@endsection
