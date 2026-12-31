@extends('layouts.admin')
@section('title', 'Enquiries — EFORGE')
@section('admin-content')
<div class="page-intro"><h1>Enquiries</h1><p>{{ $enquiries->total() }} messages · Newest first</p></div>
<nav class="desk-tools" aria-label="Filter enquiries">
    @foreach(['', ...App\Models\Enquiry::STATUSES] as $filter)
        <a class="button button-small {{ request('status', '') === $filter ? 'button-dark' : '' }}" href="{{ route('admin.enquiries.index', $filter ? ['status'=>$filter] : []) }}">{{ ucfirst($filter ?: 'all') }}</a>
    @endforeach
</nav>
@forelse($enquiries as $item)
    <details class="desk-row">
        <summary>
            <span class="desk-tag {{ $item->status }}">{{ ucfirst($item->status) }}</span>
            <strong>{{ $item->subject ?: 'Showroom enquiry' }}</strong> · {{ $item->first }} {{ $item->last }}
            <small>{{ config("showrooms.$item->showroom.name") }} · {{ $item->created_at->timezone('Asia/Kuala_Lumpur')->format('d M Y, H:i') }} MYT</small>
        </summary>
        <p>{{ $item->email }}</p>
        <p class="desk-message">{{ $item->message }}</p>
        <form class="desk-tools" method="post" action="{{ route('admin.enquiries.update', $item) }}">
            @csrf @method('PATCH')
            <label>Status
                <select name="status">
                    @foreach(App\Models\Enquiry::STATUSES as $option)
                        <option value="{{ $option }}" @selected($item->status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button button-dark button-small">Save status</button>
        </form>
    </details>
@empty
    <p>No messages in this view.</p>
@endforelse
{{ $enquiries->links() }}
@endsection
