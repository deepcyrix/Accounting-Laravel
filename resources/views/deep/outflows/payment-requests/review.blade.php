@if(auser()->type == 'deepend')
  @switch($pr->type)
    @case('ca')
      @include('deep.outflows.payment-requests.reviews.ca')
    @break
    @case('pca')
      @include('deep.outflows.payment-requests.reviews.pca')
    @break
    @default
      @include('deep.outflows.payment-requests.reviews.default')
    @break
  @endswitch
@endif