@extends('layouts.admin')
@section('title','Add product — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Add product</h1><p>Create a demo listing with your own details and authorised images.</p></div></div>
@if($categories->isEmpty())<div class="empty-state"><h2>Create a category first.</h2><p>Every product belongs to a category.</p><a class="button button-dark" href="{{ route('admin.categories.create') }}">Add category</a></div>@else
<form class="editor-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}" data-submit-form>@include('admin.products._form')</form>@endif
@endsection
