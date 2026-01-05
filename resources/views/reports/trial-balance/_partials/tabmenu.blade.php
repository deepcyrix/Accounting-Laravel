<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.trial-balances.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'summary'? 'active':'' }}">
      Summary
    </a>
  </li>
  {{-- <li class="nav-item">
    <a href="{{ route('portal.trial-balances.monthly-breakdown') }}" class="nav-link nav-link-title {{ $type == 'monthly-breakdown'? 'active':'' }}">
      Monthly Breakdown
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.trial-balances.annually') }}" class="nav-link nav-link-title {{ $type == 'annually'? 'active':'' }}">
      Annually
    </a>
  </li> --}}
  {{-- <li class="nav-item">
    <a href="{{ route('portal.sales-summaries.byCategory') }}" class="nav-link nav-link-title {{ $type == 'by-category'? 'active':'' }}">
      By Category
    </a>
  </li> --}}
</ul>

<div class="tab-content">

  <div class="tab-pane {{ $type == 'summary'? 'active show':'' }}">
    @if($type == 'summary')
      @include('reports.trial-balance.summary.index')
    @endif
  </div>

  {{-- <div class="tab-pane {{ $type == 'monthly-breakdown'? 'active show':'' }}">
    @if($type == 'monthly-breakdown')
      @include('reports.trial-balance.monthly-breakdown.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'annually'? 'active show':'' }}">
    @if($type == 'annually')
      @include('reports.trial-balance.annually.index')
    @endif
  </div> --}}

  {{-- <div class="tab-pane {{ $type == 'by-category'? 'active show':'' }}">
    @if($type == 'by-category')
      @include('reports.sales-summary.by-category.index')
    @endif
  </div> --}}
</div>
