@if(auser()->type == 'deepend')
  @switch($pr->type)
    @case('ca')
      @include('portal.outflows.payment-requests.reviews.ca-details')
    @break
    @case('pca')
      @include('portal.outflows.payment-requests.reviews.pca-details')
    @break
    @default
      @include('portal.outflows.payment-requests.reviews.default-details')
    @break
  @endswitch
@endif