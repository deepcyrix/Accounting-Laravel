@foreach ($vouchers as $voucher)
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <div class="col-12">
        <div class="fs-3">Related {{ $entity }} No.:</div>
        <div class="fs-3">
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
          <a href="{{ route("portal.{$url}.show", encrypt($voucher->code)) }}">
          <i class="ti ti-external-link me-1"></i>{{ $voucher->code }}</a><br>
          < {{ $voucher->creator?->full_name }} >: {{ $voucher->voucher_detail }}
        </div>
      </div>
    </div>
  </div>
@endforeach

