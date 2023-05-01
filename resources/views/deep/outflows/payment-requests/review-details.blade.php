@if(auser()->type == 'deepend')
  @switch($pr->type)
    @case('ca')
      @include('deep.outflows.payment-requests.reviews.ca-details')
    @break
    @case('pca')
      @include('deep.outflows.payment-requests.reviews.pca-details')
    @break
    @default
      @include('deep.outflows.payment-requests.reviews.default-details')
    @break
  @endswitch
@endif