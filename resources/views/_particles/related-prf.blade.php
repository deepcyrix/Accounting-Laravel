{{-- @foreach ($prs as $pr)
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
@endforeach --}}


<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related PRF No.:</div>
      <div class="list-group list-group-flush list-group-hoverable">
        @foreach ($prs as $payment_request)
          <div class="list-group-item">
            <div class="row align-items-center">
              <div class="col-auto"><span class="badge"></span></div>
              <div class="col text-truncate">
                <a href="{{ route("portal.payment-requests.show", encrypt($payment_request->code)) }}" target="_blank">
                  <i class="ti ti-external-link me-1"></i>{{ $payment_request->code }}
                </a>
                @php
                  $remaining_balance = $payment_request->total_amt - $payment_request->relatedVoucher()->sum('pivot.amount');
                @endphp
                @if ($remaining_balance > 0 && $payment_request->latestStatus->name != "Closed")
                  <small class="d-block text-muted text-truncate mt-n1">
                    Unvouchered Amount:
                  </small>
                  <h4 class="d-block text-muted text-truncate mt-n1">{{ decimy($remaining_balance) }}</h4>
                @endif
                @if ($payment_request->pivot?->amount)
                  <small class="d-block text-muted text-truncate mt-n1">Allocated Amount:</small>
                  <h4 class="d-block text-muted text-truncate mt-n1">{{ decimy($payment_request->pivot?->amount) }}</h4>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>