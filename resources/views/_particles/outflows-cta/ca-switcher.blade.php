@switch($advanceEntry->paymentRequest->mop)
  @case('cav')
    @if($advanceEntry->paymentRequest->cashVoucher)
      @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher exists'])
      @if($advanceEntry->paymentRequest->cashVoucher->status == 'approved')
        @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher is closed'])
      @else
        @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher is not closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher does not exist'])
    @endif
    @break
  @case('chv')
    @if($advanceEntry->paymentRequest->checkVoucher)
      @include('_partials.displays.span-check', ['log' => 'Related Check Voucher exists'])
      @if($advanceEntry->paymentRequest->checkVoucher->status == 'approved')
        @include('_partials.displays.span-check', ['log' => 'Related Check Voucher is closed'])
      @else
        @include('_partials.displays.span-x', ['log' => 'Related Check Voucher is not closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Check Voucher does not exist'])
    @endif
    @break
  @case('pcv')
    @if($advanceEntry->paymentRequest->pettyCashVoucher)
      @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher exists'])
      @if($advanceEntry->paymentRequest->pettyCashVoucher->status == 'approved')
        @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher is closed'])
      @else
        @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher is not closed'])
      @endif
    @else
      @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher does not exist'])
    @endif
    @break
  @case('wt')
    @if($advanceEntry->paymentRequest->hasWtFile())
      @include('_partials.displays.span-check', ['log' => 'Bank/Wire Transfer file exists'])
    @else
      @include('_partials.displays.span-x', ['log' => 'Bank/Wire Transfer file not found'])
    @endif
    @break
@endswitch
