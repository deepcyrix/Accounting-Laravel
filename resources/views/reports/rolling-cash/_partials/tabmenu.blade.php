<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="{{ route('portal.rolling-cashflow.forecast') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'conso'? 'active':'' }}">
      Consolidated
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.rolling-cashflow.projects') }}" id="tab-conso-id" class="nav-link nav-link-title {{ $type == 'projects'? 'active':'' }}">
      All Projects
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.rolling-cashflow.detailed') }}" id="tab-per-project-id" class="nav-link nav-link-title {{ $type == 'detailed'? 'active':'' }}">
      Per Project
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('portal.rolling-cashflow.by-category') }}" id="tab-per-project-id" class="nav-link nav-link-title {{ $type == 'by-category'? 'active':'' }}">
      By Category
    </a>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane {{ $type == 'conso'? 'active show':'' }}" id="tab-conso">
    @if($type == 'conso')
      @include('reports.rolling-cash.conso.conso')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'projects'? 'active show':'' }}" id="tab-all-proj">
    @if($type == 'projects')
      @include('reports.rolling-cash.all-projects.all-projects')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'detailed'? 'active show':'' }}" id="tab-per-proj">
    @if($type == 'detailed')
    @include('reports.rolling-cash.per-project.per-project')
    @endif
  </div>
  <div class="tab-pane {{ $type == 'by-category'? 'active show':'' }}" id="tab-all-proj">
    @if($type == 'by-category')
      @include('reports.rolling-cash.by-category.index')
    @endif
  </div>
</div>
