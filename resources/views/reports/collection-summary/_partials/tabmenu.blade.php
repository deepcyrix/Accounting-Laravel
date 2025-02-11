<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.collection-summaries.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'consolidated'? 'active':'' }}">
      Consolidated
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.collection-summaries.detailed') }}" id="tab-detailed-id" class="nav-link nav-link-title {{ $type == 'detailed'? 'active':'' }}">
      Detailed
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.collection-summaries.perCustomer') }}" id="tab-per-bank-id" class="nav-link nav-link-title {{ $type == 'per-customer'? 'active':'' }}">
      Per Customer
    </a>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane {{ $type == 'consolidated'? 'active show':'' }}" id="tab-consolidated">
    @if($type == 'consolidated')
      @include('reports.collection-summary.consolidated.index')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'detailed'? 'active show':'' }}" id="tab-detailed">
    @if($type == 'detailed')
      @include('reports.collection-summary.detailed.index')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'per-customer'? 'active show':'' }}" id="tab-per-proj">
    @if($type == 'per-customer')
      @include('reports.collection-summary.per-customer.index')
    @endif
  </div>
</div>
