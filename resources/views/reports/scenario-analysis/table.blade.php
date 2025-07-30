<div class="card">
  <!-- TAB HEADER -->
  <ul class="nav nav-tabs" data-bs-toggle="tabs">
    @forelse ($scenarios as $scenario)
      <li class="nav-item">
        <a href="#scenario-{{ $scenario->code }}" class="nav-link {{ $loop->first == true ? 'active' : '' }}" data-bs-toggle="tab">
          {{ $scenario->name }}
        </a>
      </li>
    @empty
    @endforelse
    <li class="nav-item ms-auto d-flex gap-1">
      <a href="#scenario-plus" 
        class="nav-link {{ $scenarios->count() > 0 ? '' : 'active' }}" 
        title="Create Scenario" 
        data-bs-toggle="tab"
        {{ $scenarios->count() == 5 ? 'disabled' : '' }}
        >
        <i class="ti ti-plus icon"></i>
      </a>

      @if ($scenarios->count() > 0)
        <a href="#scenario-list" 
          class="nav-link" 
          title="All Scenarios" 
          data-bs-toggle="tab">
          <i class="ti ti-layout-list icon"></i>
        </a>
      @endif
    </li>
  </ul>

  <!-- TAB CONTENT -->
  <div class="card-body">
    <div class="tab-content">
      @forelse ($scenarios as $scenario)
        <div class="tab-pane {{ $scenarios->count() > 0 && $loop->first ? 'active show' : '' }}" id="scenario-{{ $scenario->code }}">
          @livewire(
            'reports.scenario-analysis-report.summary-card',
            [
                'scenario_id' => $scenario->id,
                'date' => request()->report_date ?? date('m/d/Y'),
                'period' => request()->period ?? 'daily',
                'categories' => request()->categories ?? [],
              ]
            )
          <hr>
          @livewire(
            'reports.scenario-analysis-report.other-inflow-tab',
            [
                'scenario_id' => $scenario->id,
                'date' => request()->report_date ?? date('m/d/Y'),
                'period' => request()->period ?? 'daily',
                'categories' => request()->categories ?? [],
              ]
          )
          <hr>
          @livewire(
            'reports.scenario-analysis-report.budget-allocation-tab',
            [
                'scenario_id' => $scenario->id,
                'date' => request()->report_date ?? date('m/d/Y'),
                'period' => request()->period ?? 'daily',
                'categories' => request()->categories ?? [],
              ]
          )
        </div>
      @empty
      @endforelse
      
      <!-- Create Scenario -->
      <div class="tab-pane {{ $scenarios->count() > 0 ? '' : 'active show' }}" id="scenario-plus">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Create New Scenario</h3>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('portal.scenario-analysis.store') }}" enctype="multipart/form-data">
              @csrf

              <!-- Scenario Name -->
              <div class="mb-3">
                <label class="form-label required">Scenario Name</label>
                <input type="text" class="form-control" name="name" placeholder="e.g. Scenario D" required>
              </div>

              <!-- Description -->
              <div class="mb-3">
                <label class="form-label">Description <span class="form-label-description">(optional)</span></label>
                <textarea class="form-control" name="description" rows="3" placeholder="Describe this scenario's assumptions or purpose..."></textarea>
              </div>

              <!-- Buttons -->
              <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                  <i class="ti ti-check icon"></i> Save Scenario
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- List Scenarios -->
      <div class="tab-pane" id="scenario-list">
        <div class="card">
          <div class="card-body">
            @livewire(
              'reports.scenario-analysis-report.scenario-list'
              )
          </div>
        </div>
      </div>
    </div>
  </div>
</div>