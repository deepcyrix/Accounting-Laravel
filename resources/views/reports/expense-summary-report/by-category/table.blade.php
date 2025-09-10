<div class="card">
  <!-- TAB HEADER -->
  <ul class="nav nav-tabs" data-bs-toggle="tabs">

    <!-- Nav on Left -->
    @forelse ($custom_reports as $report)
      <li class="nav-item">
        <a href="#report-{{ $report->code }}" class="nav-link {{ $loop->first == true ? 'active' : '' }}" data-bs-toggle="tab">
          {{ $report->label_name }}
        </a>
      </li>
    @empty
    @endforelse

    <!-- Far Right Nav -->
    <li class="nav-item ms-auto d-flex gap-1">

      <a href="#report-plus" 
        class="nav-link {{ $custom_reports->count() > 0 ? '' : 'active' }}" 
        title="Create Report" 
        data-bs-toggle="tab"
        {{ $custom_reports->count() == 5 ? 'disabled' : '' }}
        >
        <i class="ti ti-plus icon"></i>
      </a>

      @if ($custom_reports->count() > 0)
        <a href="#report-list" 
          class="nav-link" 
          title="All Reports" 
          data-bs-toggle="tab">
          <i class="ti ti-layout-list icon"></i>
        </a>
      @endif

    </li>
  </ul>
  
  <!-- TAB CONTENT -->
  <div class="card-body">
    <div class="tab-content">

      <!-- Expense Summary Report -->
      @forelse ($custom_reports as $report)
        <div class="tab-pane {{ $custom_reports->count() > 0 && $loop->first ? 'active show' : '' }}" id="report-{{ $report->code }}">
          @livewire('reports.expense-summary.report-card', [
            'report_id' => $report->id,
            'start_month' => request()->start_month ?? 1,
            'end_month' => request()->end_month ?? 12,
            'start_year' => request()->start_year ?? null,
            'range' => request()->range ?? 5,
          ])
        </div>
      @empty
      @endforelse

      <!-- Create Report -->
      <div class="tab-pane {{ $custom_reports->count() > 0 ? '' : 'active show' }}" id="report-plus">
        <div class="card">

          <div class="card-header">
            <h3 class="card-title">Create New Report</h3>
          </div>

          <div class="card-body">
            <form method="POST" action="{{ route('portal.expense-summaries.store') }}" enctype="multipart/form-data">
              @csrf

              <!-- Name -->
              <div class="mb-3">
                <label class="form-label required">Name</label>
                <input type="text" class="form-control" name="name" placeholder="e.g. By Geographical" required value="{{ old('name') }}">
              </div>

              <!-- Description -->
              <div class="mb-3">
                <label class="form-label">Description <span class="form-label-description">(optional)</span></label>
                <textarea class="form-control" name="description" rows="3" placeholder="Describe this report's categorization...">{{ old('description') }}</textarea>
              </div>

              <!-- Category -->
              <div class="mb-3">
                <label class="form-label required">Categories <span class="form-label-description">(Select at least one category)</span></label>
                  <p class="text-muted form-text">
                    Selecting a <b>main category</b> will also include all of its <b>sub-categories</b> automatically.
                  </p>
                @livewire('core.category.forms.checkbox-select',[
                  'isDisablingChild' => true
                ])
              </div>


              <!-- Buttons -->
              <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                  <i class="ti ti-check icon"></i> Save Report
                </button>
              </div>

            </form>
          </div>

        </div>
      </div>

      <!-- List Reports -->
      <div class="tab-pane" id="report-list">
        <div class="card">
          <div class="card-body">
            @livewire('reports.expense-summary.custom-report-list')
          </div>
        </div>
      </div>

    </div>
  </div>
</div>