<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related Order:</div>
      <div class="fs-3"><a id="related-prf-link" href="{{ $url }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $order->code }}</a><br>
        < {{ $order->customer->entry }} >: {{ $order->currentStatus()->name }}
      </div>
    </div>
  </div>
</div>