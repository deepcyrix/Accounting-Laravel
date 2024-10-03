@foreach ($prs as $pr)
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <div class="col-12">
        <div class="fs-3">Related PRF No.:</div>
        <div class="fs-3"><a id="related-prf-link" href="{{ route($side. '.payment-requests.show', encrypt($pr->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $pr->code }}</a><br>
          < {{ $pr->requestor }} >: {{ $pr->purpose }}
        </div>
        <div class="fs-3">
          Total amount requested: <b>{{ format2Dec($pr->total_amt) }}</b>
        </div>
        @php
          $remaining_balance = $pr->total_amt - $pr->relatedVoucher()->sum('pivot.amount');
        @endphp
        @if ($remaining_balance > 0)
          <div class="fs-3">
            Remaining amount to be vouchered: <b>{{ format2Dec($remaining_balance) }}</b>
          </div>
        @endif
      </div>
    </div>
  </div>
@endforeach