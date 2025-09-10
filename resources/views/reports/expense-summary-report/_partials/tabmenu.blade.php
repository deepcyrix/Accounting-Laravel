<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.expense-summaries.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'by-period'? 'active':'' }}">
      By Period
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.expense-summaries.byVendor') }}" class="nav-link nav-link-title {{ $type == 'by-vendor'? 'active':'' }}">
      By Vendor
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.expense-summaries.byCategory') }}" class="nav-link nav-link-title {{ $type == 'by-category'? 'active':'' }}">
      By Category
    </a>
  </li>
</ul>

<div class="tab-content">

  <div class="tab-pane {{ $type == 'by-period'? 'active show':'' }}">
    @if($type == 'by-period')
      @include('reports.expense-summary-report.by-period.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'by-vendor'? 'active show':'' }}">
    @if($type == 'by-vendor')
      @include('reports.expense-summary-report.by-vendor.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'by-category'? 'active show':'' }}">
    @if($type == 'by-category')
      @include('reports.expense-summary-report.by-category.index')
    @endif
  </div>

</div>
