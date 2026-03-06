<div class="card border-0 mb-3" style="max-height: 30rem">
  <div class="card-body-scrollable card-body-scrollable-shadow row m-1">
    <div class="col-12">
      <div class="fs-3">Related {{ $entity }}:</div>
      <div class="list-group list-group-flush list-group-hoverable">
        @foreach ($vouchers as $voucher)
          @php
            switch ($entity){
              case 'Cash Voucher':
                $url = 'cash-vouchers';
                break;
              case 'Check Voucher':
                $url = 'check-vouchers';
                break;
              case 'Petty Cash Voucher':
                $url = 'petty-cash-vouchers';
                break;
              case 'Telex Voucher':
                $url = 'telex-vouchers';
                break;
              default:
                $url = 'vouchers';
            }
          @endphp
          <div class="list-group-item">
            <div class="row align-items-center">
              <div class="col-auto"><span class="badge"></span></div>
              <div class="col text-truncate">
                <a href="{{ route("portal.{$url}.show", encrypt($voucher->code)) }}" target="_blank">
                  <i class="ti ti-external-link me-1"></i>{{ $voucher->code }}
                </a>
                <small class="d-block text-muted text-truncate mt-n1">Allocated Amount:</small>
                <h4 class="d-block text-muted text-truncate mt-n1">{{ decimy($voucher->pivot->amount) }}</h4>

                {{-- Breakdown if tax_code_id exists --}}
                @if ($voucher->tax_code_id)
                  <button class="btn btn-sm btn-link text-decoration-none text-muted mt-1 p-0" 
                          type="button"
                          data-bs-toggle="collapse" 
                          data-bs-target="#breakdown-{{ $voucher->id }}"
                          aria-expanded="false"
                          aria-controls="breakdown-{{ $voucher->id }}">
                    <i class="ti ti-chevron-down me-1"></i> Show Breakdown
                  </button>

                  <div class="collapse mt-2 ms-3" id="breakdown-{{ $voucher->id }}">
                    <div class="border-start ps-3">
                      <small class="d-block text-muted">EWT Amount:</small>
                      <span class="fw-semibold text-dark">{{ decimy($voucher->ewt) }}</span>

                      <small class="d-block text-muted mt-1">Total (Less Withholding):</small>
                      <span class="fw-bold text-dark">{{ decimy($voucher->total_lewt) }}</span>
                    </div>
                  </div>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
