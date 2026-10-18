@extends('layouts.admin')
@section('title','Add category — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Add category</h1><p>Create a separate collection for the catalogue.</p></div></div>
<form class="editor-form" method="POST" action="{{ route('admin.categories.store') }}" data-submit-form>@include('admin.categories._form')</form>
@endsection
