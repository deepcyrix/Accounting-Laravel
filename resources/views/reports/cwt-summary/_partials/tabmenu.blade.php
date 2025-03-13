<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.cwt-summaries.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'customers'? 'active':'' }}">
      Customer
    </a>
  </li>
  {{-- <li class="nav-item">
    <a href="{{ route('portal.cwt-summaries.vendor') }}" id="tab-vendor-id" class="nav-link nav-link-title {{ $type == 'vendors'? 'active':'' }}">
      Vendor
    </a>
  </li> --}}
</ul>

<div class="tab-content">
  <div class="tab-pane {{ $type == 'customers'? 'active show':'' }}" id="tab-customers">
    @if($type == 'customers')
      @include('reports.cwt-summary.customer.index')
    @endif
  </div>
  {{-- <div class="tab-pane {{ $type == 'vendors'? 'active show':'' }}" id="tab-vendors">
    @if($type == 'vendors')
      @include('reports.cwt-summary.vendor.index')
    @endif
  </div> --}}
</div>
