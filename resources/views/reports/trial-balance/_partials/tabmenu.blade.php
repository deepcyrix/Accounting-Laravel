<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.trial-balances.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'summary'? 'active':'' }}">
      Annually Posted
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.trial-balances.annually-for-posting') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'annually-for-posting'? 'active':'' }}">
      Annually For Posting
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.trial-balances.monthly-posted') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'monthly-posted'? 'active':'' }}">
      Monthly Posted
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.trial-balances.monthly-for-posting') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'monthly-for-posting'? 'active':'' }}">
      Monthly For Posting
    </a>
  </li>
</ul>

<div class="tab-content">

  <div class="tab-pane {{ $type == 'summary'? 'active show':'' }}">
    @if($type == 'summary')
      @include('reports.trial-balance.summary.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'annually-for-posting'? 'active show':'' }}">
    @if($type == 'annually-for-posting')
      @include('reports.trial-balance.annually-for-posting.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'monthly-posted'? 'active show':'' }}">
    @if($type == 'monthly-posted')
      @include('reports.trial-balance.monthly-posted.index')
    @endif
  </div>

  <div class="tab-pane {{ $type == 'monthly-for-posting'? 'active show':'' }}">
    @if($type == 'monthly-for-posting')
      @include('reports.trial-balance.monthly-for-posting.index')
    @endif
  </div>
</div>
