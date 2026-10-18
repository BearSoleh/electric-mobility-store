@extends('layouts.admin')
@section('title','Edit product — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Edit product</h1><p>{{ $product->name }}</p></div></div>
<form class="editor-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.products.update',$product) }}" data-submit-form>@method('PATCH')@include('admin.products._form')</form>
@endsection
