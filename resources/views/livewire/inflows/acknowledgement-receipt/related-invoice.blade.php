<div>
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <div class="col-12">
        <div class="fs-3">Related Invoice No.:</div>
        <div class="list-group list-group-flush list-group-hoverable">

          @foreach ($invoices as $invoiceData)
            @php
              $invoice = $invoiceData['invoice'];
            @endphp

            <div class="list-group-item">
              <div class="row align-items-center">
                <div class="col-auto"><span class="badge"></span></div>
                <div class="col">
                  {{-- <a href="{{ route('invoices.show', $invoice->id) }}" target="_blank"> --}}
                  <a href="{{ route("portal.{$invoice->category}-invoices.show", encrypt($invoice->code)) }}" target="_blank">
                    <i class="ti ti-external-link me-1"></i>{{ $invoice->code }}
                  </a>

                  <small class="d-block text-muted text-truncate mt-n1">Allocated Amount:</small>
                  <h4 class="d-block text-muted text-truncate mt-n1">
                    {{ number_format($invoiceData['totalAllocated'], 2) }}
                  </h4>

                  <button class="btn btn-sm btn-link text-decoration-none text-muted mt-1 p-0"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#breakdown-{{ $invoice->code }}"
                      aria-expanded="false"
                      aria-controls="breakdown-{{ $invoice->code }}">
                    <i class="ti ti-chevron-down me-1"></i> Show Breakdown
                  </button>

                  <div class="collapse mt-2 ms-3" id="breakdown-{{ $invoice->code }}">
                    <div class="border-start ps-3">
                      @foreach ($invoiceData['breakdown'] as $b)
                        <small class="d-block text-muted">{{ $b['reference'] }}:</small>
                        <span class="fw-semibold text-dark">{{ number_format($b['amount'], 2) }}</span>
                      @endforeach
                    </div>
                  </div>

                </div>
              </div>
            </div>
          @endforeach

        </div>
      </div>
    </div>
  </div>
</div>
