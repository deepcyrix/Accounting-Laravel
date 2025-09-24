<div class="card border-0 mb-3">
  <div class="card-body row m-1">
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
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
