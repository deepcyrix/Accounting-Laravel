<p class="fw-bold fs-3 mb-1">Bill To:</p>
<p class="mb-1">{{ $customer->entry ?? '-'  }}</p>
@if($customer && $customer->primaryAddress())
    <p class="mb-1">{{ $customer->primaryAddress->entry }}</p>
@else
    <p class="mb-1">No Address found..</p>
@endif
<p class="mb-1">{{ $customer->tin ?? '' }}</p>
<p class="mb-0">{{ $customer->email ?? '' }}</p>
