<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  {{-- <li class="nav-item">
    <a href="{{ route('portal.cashflow-summary') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'conso'? 'active':'' }}">
      Consolidated
    </a>
  </li> --}}
  <li class="nav-item">
    <a href="{{ route('portal.cashflow-summary') }}" id="tab-conso-id" class="nav-link nav-link-title {{ $type == 'projects'? 'active':'' }}">
      All Projects
    </a>
  </li>
  {{-- <li class="nav-item">
    <a href="{{ route('portal.cashflow-detailed') }}" id="tab-per-bank-id" class="nav-link nav-link-title {{ $type == 'detailed'? 'active':'' }}">
      Per Project
    </a>
  </li> --}}
</ul>

<div class="tab-content">
  {{-- <div class="tab-pane {{ $type == 'conso'? 'active show':'' }}" id="tab-conso">
    @if($type == 'conso')
      @include('reports.cashflow-summary.conso')
    @endif
  </div> --}}
  <div class="tab-pane {{ $type == 'projects'? 'active show':'' }}" id="tab-all-proj">
    @if($type == 'projects')
      @include('reports.cashflow-summary.all-projects')
    @endif
  </div>
  {{-- <div class="tab-pane {{ $type == 'detailed'? 'active show':'' }}" id="tab-per-proj">
    @if($type == 'detailed')
    @include('reports.cashflow-summary.per-project')
    @endif
  </div> --}}
</div>
