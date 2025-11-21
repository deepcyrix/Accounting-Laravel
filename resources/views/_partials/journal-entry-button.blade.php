@can('list journal-entries')
  <div class="card">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <i class="ti ti-notebook text-primary me-2 fs-4"></i>
        <h3 class="mb-0 fw-semibold">Journal Entries</h3>
      </div>
      <div>
        <a href="{{ $url }}" class="btn btn-primary d-flex align-items-center">
          <i class="ti ti-book me-2"></i> Manage Journal Entry
        </a>
      </div>
    </div>
  </div>
@endcan
