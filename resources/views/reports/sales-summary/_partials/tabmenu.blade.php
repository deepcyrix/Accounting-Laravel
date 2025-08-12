<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.sales-summaries.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'by-period'? 'active':'' }}">
      By Period
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.sales-summaries.byVatSales') }}" class="nav-link nav-link-title {{ $type == 'by-vat-sales'? 'active':'' }}">
      By VAT Sales Type
    </a>
  </li>
  <li class="nav-item">
    <a href="#" class="nav-link nav-link-title {{ $type == 'perVendor'? 'active':'' }}">
      By Customer
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.sales-summaries.byCategory') }}" class="nav-link nav-link-title {{ $type == 'by-category'? 'active':'' }}">
      By Category
    </a>
  </li>
</ul>

<div class="tab-content">

  <div class="tab-pane {{ $type == 'by-period'? 'active show':'' }}">
    @if($type == 'by-period')
      @include('reports.sales-summary.by-period.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'by-vat-sales'? 'active show':'' }}">
    @if($type == 'by-vat-sales')
      @include('reports.sales-summary.by-vat-sales.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'by-category'? 'active show':'' }}">
    @if($type == 'by-category')
      @include('reports.sales-summary.by-category.index')
    @endif
  </div>

  {{-- <div class="tab-pane {{ $type == 'detailed'? 'active show':'' }}" id="tab-detailed">
    @if($type == 'detailed')
      @include('reports.payment-listing.detailed.index')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'perVendor'? 'active show':'' }}" id="tab-per-vendor">
    @if($type == 'perVendor')
      @include('reports.payment-listing.per-vendor.index')
    @endif
  </div> --}}
</div>
