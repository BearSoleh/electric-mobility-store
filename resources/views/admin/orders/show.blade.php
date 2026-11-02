@extends('layouts.admin')
@section('title','Demo order details — Electric Mobility Store')
@section('admin-content')
<div class="workspace-heading"><div><h1>Demo order details</h1><p class="order-reference">{{ $order->order_number }}</p></div><a class="text-link" href="{{ route('admin.orders.index') }}">Back to orders</a></div>
<p>@include('components.order-status',['status'=>$order->order_status]) · Unpaid · demo</p><p class="catalog-notice">No payment is collected and no real delivery is arranged. Historical item prices and recipient details are read-only.</p>
<div class="commerce-grid"><div>@include('components.order-summary')@include('components.order-milestones')</div><aside class="commerce-summary"><h2>Recipient & address</h2>@include('components.order-address')</aside></div>
<section class="order-transition"><h2>Update demo status</h2>
@if($order->order_status->allowedNext())<p class="commerce-muted">Cancellation restores deducted stock once, including archived products. Processing and completed orders cannot be cancelled here.</p><form method="POST" action="{{ route('admin.orders.status',$order) }}" data-submit-form>@csrf @method('PATCH')<input type="hidden" name="expected_status" value="{{ $order->order_status->value }}"><div class="form-field"><label for="next-status">Next status</label><select id="next-status" name="status" required>@foreach($order->order_status->allowedNext() as $target)<option value="{{ $target->value }}">{{ $target->label() }} (demo)</option>@endforeach</select></div><label class="checkbox-label"><input type="checkbox" name="confirm_status" value="1" required> I confirm this status change for {{ $order->order_number }}.</label><button class="button button-dark" type="submit" data-submit-button data-loading-label="Saving status…">Update demo status</button></form>@else<p class="commerce-muted">This demo order has a final status. No further status changes are available.</p>@endif
</section>
@endsection
