<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.cash-positions.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'summary'? 'active':'' }}">
      Cash Position Summary
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.cash-positions.asOfDate') }}" id="tab-as-of-date-id" class="nav-link nav-link-title {{ $type == 'as-of-date'? 'active':'' }}">
      As of date
    </a>
  </li>
  {{-- <li class="nav-item">
    <a href="{{ route('portal.cash-positions.perbank') }}" id="tab-per-bank-id" class="nav-link nav-link-title {{ $type == 'perbank'? 'active':'' }}">
      Per Bank
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.cash-positions.allbanks') }}" id="tab-allbanks-id" class="nav-link nav-link-title {{ $type == 'allbanks'? 'active':'' }}">
      Consolidated
    </a>
  </li> --}}
</ul>

<div class="tab-content">
  <div class="tab-pane {{ $type == 'summary'? 'active show':'' }}" id="tab-summary">
    @if($type == 'summary')
      @include('reports.cash-position.summary.index')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'as-of-date'? 'active show':'' }}" id="tab-as-of-date">
    @if($type == 'as-of-date')
      @include('reports.cash-position.as-of-date.index')
    @endif
  </div>
  {{-- <div class="tab-pane {{ $type == 'projects'? 'active show':'' }}" id="tab-all-proj">
    @if($type == 'projects')
      @include('reports.rolling-cash.all-projects')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'detailed'? 'active show':'' }}" id="tab-per-proj">
    @if($type == 'detailed')
    @include('reports.rolling-cash.per-project')
    @endif
  </div> --}}
</div>
