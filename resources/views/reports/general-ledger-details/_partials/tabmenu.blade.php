<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.general-ledger-summaries.index') }}" id="tab-detail-id" class="nav-link nav-link-title {{ $type == 'detail'? 'active':'' }}">
      Detailed
    </a>
  </li>
  {{-- <li class="nav-item">
    <a href="{{ route('portal.general-ledger-summaries.monthly-breakdown') }}" class="nav-link nav-link-title {{ $type == 'monthly-breakdown'? 'active':'' }}">
      Monthly Breakdown
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.general-ledger-summaries.annually') }}" class="nav-link nav-link-title {{ $type == 'annually'? 'active':'' }}">
      Annually
    </a>
  </li> --}}
</ul>

<div class="tab-content">

  <div class="tab-pane {{ $type == 'detail'? 'active show':'' }}">
    @if($type == 'detail')
      @include('reports.general-ledger-details.detail.index')
    @endif
  </div>

  {{-- <div class="tab-pane {{ $type == 'monthly-breakdown'? 'active show':'' }}">
    @if($type == 'monthly-breakdown')
      @include('reports.general-ledger-summaries.monthly-breakdown.index')
    @endif
  </div>
  
  <div class="tab-pane {{ $type == 'annually'? 'active show':'' }}">
    @if($type == 'annually')
      @include('reports.general-ledger-summaries.annually.index')
    @endif
  </div> --}}

</div>
