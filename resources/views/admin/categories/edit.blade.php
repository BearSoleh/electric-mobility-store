@extends('layouts.admin')
@section('title','Edit category — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Edit category</h1><p>{{ $category->name }}</p></div></div>
<form class="editor-form" method="POST" action="{{ route('admin.categories.update',$category) }}" data-submit-form>@method('PATCH')@include('admin.categories._form')</form>
@endsection
