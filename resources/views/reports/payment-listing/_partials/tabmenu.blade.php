<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.payment-listings.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'consolidated'? 'active':'' }}">
      Consolidated
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.payment-listings.detailed') }}" id="tab-detailed-id" class="nav-link nav-link-title {{ $type == 'detailed'? 'active':'' }}">
      Detailed
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.payment-listings.perVendor') }}" id="tab-per-vendor" class="nav-link nav-link-title {{ $type == 'perVendor'? 'active':'' }}">
      Per Vendor
    </a>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane {{ $type == 'consolidated'? 'active show':'' }}" id="tab-consolidated">
    @if($type == 'consolidated')
      @include('reports.payment-listing.consolidated.index')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'detailed'? 'active show':'' }}" id="tab-detailed">
    @if($type == 'detailed')
      @include('reports.payment-listing.detailed.index')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'perVendor'? 'active show':'' }}" id="tab-per-vendor">
    @if($type == 'perVendor')
      @include('reports.payment-listing.per-vendor.index')
    @endif
  </div>
</div>
