<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Reconciled Bank Transaction.:</div>
      <div class="list-group list-group-flush list-group-hoverable">
        @foreach ($bankTransactions as $bank_transaction)
          <div class="list-group-item">
            <div class="row align-items-center">
              <div class="col-auto"><span class="badge"></span></div>
              <div class="col text-truncate">
                <a 
                  {{-- href="{{ route("portal.payment-requests.show", encrypt($payment_request->code)) }}"  --}}
                  href="#"
                  target="_blank">
                  <i class="ti ti-external-link me-1"></i>{{ $bank_transaction->code }}
                </a>
                <small class="d-block text-muted text-truncate mt-n1">Allocated Amount:</small>
                <h4 class="d-block text-muted text-truncate mt-n1">{{ decimy($bank_transaction->pivot->allocated_amount) }}</h4>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>