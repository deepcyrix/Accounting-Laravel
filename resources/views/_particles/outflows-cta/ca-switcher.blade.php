@switch($ca->paymentRequest->mop)
  @case('cav')
    @if($ca->paymentRequest->cashVoucher)
      @include('_particles.span-check', ['log' => 'Related Cash Voucher exists'])
      @if($ca->paymentRequest->cashVoucher->status == 'approved')
        @include('_particles.span-check', ['log' => 'Related Cash Voucher is closed'])
      @else
        @include('_particles.span-x', ['log' => 'Related Cash Voucher is not closed'])
      @endif
    @else
      @include('_particles.span-x', ['log' => 'Related Cash Voucher does not exist'])
    @endif
    @break
  @case('chv')
    @if($ca->paymentRequest->checkVoucher)
      @include('_particles.span-check', ['log' => 'Related Check Voucher exists'])
      @if($ca->paymentRequest->checkVoucher->status == 'approved')
        @include('_particles.span-check', ['log' => 'Related Check Voucher is closed'])
      @else
        @include('_particles.span-x', ['log' => 'Related Check Voucher is not closed'])
      @endif
    @else
      @include('_particles.span-x', ['log' => 'Related Check Voucher does not exist'])
    @endif
    @break
  @case('pcv')
    @if($ca->paymentRequest->pettyCashVoucher)
      @include('_particles.span-check', ['log' => 'Related Petty Cash Voucher exists'])
      @if($ca->paymentRequest->pettyCashVoucher->status == 'approved')
        @include('_particles.span-check', ['log' => 'Related Petty Cash Voucher is closed'])
      @else
        @include('_particles.span-x', ['log' => 'Related Petty Cash Voucher is not closed'])
      @endif
    @else
      @include('_particles.span-x', ['log' => 'Related Petty Cash Voucher does not exist'])
    @endif
    @break
  @case('wt')
    @if($ca->paymentRequest->hasWtFile())
      @include('_particles.span-check', ['log' => 'Bank/Wire Transfer file exists'])
    @else
      @include('_particles.span-x', ['log' => 'Bank/Wire Transfer file not found'])
    @endif
    @break
@endswitch