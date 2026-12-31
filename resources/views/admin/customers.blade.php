@extends('layouts.admin')
@section('title', 'Customers — EFORGE')
@section('admin-content')
<div class="page-intro"><h1>Customers</h1><p>{{ $customers->total() }} customer accounts</p></div>
<form class="desk-tools" method="get">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Name or email" aria-label="Name or email" maxlength="100">
    <button class="button button-dark button-small">Search</button>
    <a class="text-link" href="{{ route('admin.customers.index') }}">Reset</a>
</form>
@forelse($customers as $customer)
    <a class="desk-row" href="{{ route('admin.customers.show',$customer) }}">
        <strong>{{ $customer->name }}</strong> · {{ $customer->email }}
        <small>{{ $customer->orders_count }} orders · View customer →</small>
    </a>
@empty
    <p>No customers found.</p>
@endforelse
{{ $customers->links() }}
@endsection
