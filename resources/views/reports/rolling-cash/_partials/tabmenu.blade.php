{{-- <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.cashflow-summary') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'conso'? 'active':'' }}">
      Consolidated
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.cashflow-projects') }}" id="tab-conso-id" class="nav-link nav-link-title {{ $type == 'projects'? 'active':'' }}">
      All Projects
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.cashflow-detailed') }}" id="tab-per-bank-id" class="nav-link nav-link-title {{ $type == 'detailed'? 'active':'' }}">
      Per Project
    </a>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane {{ $type == 'conso'? 'active show':'' }}" id="tab-conso">
    @if($type == 'conso')
      @include('reports.cashflow-summary.conso')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'projects'? 'active show':'' }}" id="tab-all-proj">
    @if($type == 'projects')
      @include('reports.cashflow-summary.all-projects')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'detailed'? 'active show':'' }}" id="tab-per-proj">
    @if($type == 'detailed')
    @include('reports.cashflow-summary.per-project')
    @endif
  </div>
</div> --}}

<div class="rollingcash-tabs">
  <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
    <li class="nav-item">
      <a href="#tab-conso" id="tab-summary-id" {{-- onclick="tablerswitch('daily', 'summary')" --}} class="nav-link nav-link-title active" data-bs-toggle="tab">
        Consolidated
      </a>
    </li>
    <li class="nav-item">
      <a href="#tab-all-proj" id="tab-conso-id" onclick="tablerswitch('daily', 'consolidated')" class="nav-link nav-link-title" data-bs-toggle="tab">
        All Projects
      </a>
    </li>
    <li class="nav-item">
      <a href="#tab-per-proj" id="tab-per-bank-id" onclick="tablerswitch('daily', 'perbank')" class="nav-link nav-link-title" data-bs-toggle="tab">
        Per Project
      </a>
    </li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane active show" id="tab-conso">
      @include('reports.rolling-cash.conso')
    </div>
    <div class="tab-pane" id="tab-all-proj">
      @include('reports.rolling-cash.all-projects')
    </div>
    <div class="tab-pane" id="tab-per-proj">
      @include('reports.rolling-cash.per-project')
    </div>
  </div>
</div>