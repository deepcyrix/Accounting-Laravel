{{-- @if(auser()->type == 'deepend') --}}
  @switch($pr->type)
    @case('ca') <!-- Cash Advance -->
      @include('portal.outflows.payment-requests.reviews.ca')
    @break
    @case('pca') <!-- Project Cash Advance -->
      @include('portal.outflows.payment-requests.reviews.pca')
    @break
    @default
      @include('portal.outflows.payment-requests.reviews.default')
    @break
  @endswitch
{{-- @endif --}}