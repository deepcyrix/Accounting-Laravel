@foreach ($vouchers as $voucher)
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <div class="col-12">
        <div class="fs-3">Related {{ $entity }} No.:</div>
        <div class="fs-3">
          <a href="{{ route('portal.cash-vouchers.show', encrypt($voucher->code)) }}">
          <i class="ti ti-external-link me-1"></i>{{ $voucher->code }}</a><br>
          < {{ $voucher->creator->full_name }} >: {{ $voucher->voucher_detail }}
        </div>
      </div>
    </div>
  </div>
@endforeach

