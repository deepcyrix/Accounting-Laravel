@switch($advanceEntry->paymentRequest->mop)
  @case('cav')
    @if(!empty($advanceEntry->paymentRequest->cashVouchers->count()))
    {{-- @if($advanceEntry->paymentRequest->cashVoucher) --}}
      @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher exists'])
      @if($advanceEntry->paymentRequest->cashVouchers->contains(fn($cashVoucher) => $cashVoucher->latestStatus->name != 'approved'))
      {{-- @if($advanceEntry->paymentRequest->cashVoucher->status == 'approved') --}}
        @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher is not closed'])
      @else
        @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher is closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher does not exist'])
    @endif
    @break
  @case('chv')
    @if(!empty($advanceEntry->paymentRequest->checkVouchers->count()))
      @include('_partials.displays.span-check', ['log' => 'Related Check Voucher exists'])
      @if($advanceEntry->paymentRequest->checkVouchers->contains(fn($checkVoucher) => $checkVoucher->latestStatus->name != 'approved'))
      {{-- @if($advanceEntry->paymentRequest->checkVoucher->status == 'approved') --}}
        @include('_partials.displays.span-x', ['log' => 'Related Check Voucher is not closed'])
      @else
        @include('_partials.displays.span-check', ['log' => 'Related Check Voucher is closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Check Voucher does not exist'])
    @endif
    @break
  @case('pcv')
    @if(!empty($advanceEntry->paymentRequest->pettyCashVouchers->count()))
    {{-- @if($advanceEntry->paymentRequest->pettyCashVoucher) --}}
      @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher exists'])
      @if($advanceEntry->paymentRequest->pettyCashVouchers->contains(fn($pettyCashVoucher) => $pettyCashVoucher->latestStatus->name != 'approved'))
        @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher is not closed'])
      @else
        @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher is closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher does not exist'])
    @endif
    @break
  @case('txv')
    @if(!empty($advanceEntry->paymentRequest->telexVouchers->count()))
      @include('_partials.displays.span-check', ['log' => 'Related Telex Voucher exists'])
      {{-- Check if every related cash voucher has a status of 'closed' --}}
      @if($advanceEntry->paymentRequest->telexVouchers->contains(fn($telexVoucher) => $telexVoucher->latestStatus->name != 'approved'))
        @include('_partials.displays.span-x', ['log' => 'Related Telex Voucher is not closed'])
      @else
        @include('_partials.displays.span-check', ['log' => 'Related TelexVoucher is closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Telex Voucher does not exist'])
    @endif
    @break
  @case('wt')
    @if(!empty($advanceEntry->paymentRequest->disbursementVouchers->count()))
      @include('_partials.displays.span-check', ['log' => 'Related Voucher exists'])
      {{-- Check if every related voucher has a status of 'closed' --}}
      @if($advanceEntry->paymentRequest->disbursementVouchers->contains(fn($disbursementVoucher) => $disbursementVoucher->latestStatus->name != 'approved'))
        @include('_partials.displays.span-x', ['log' => 'Related Voucher is not closed'])
      @else
        @include('_partials.displays.span-check', ['log' => 'Related Voucher is closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Voucher does not exist'])
    @endif
  @break
@endswitch
