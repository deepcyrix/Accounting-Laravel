<div class="dropdown">
  <button class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-plus me-1 icon"></i>New
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    <a class="dropdown-item" href="{{ route($side .'.project-cash-advances.quickcreate') }}">
      <i class="ti ti-comet me-2"></i>Quick Create
    </a>
    <a class="dropdown-item" href="{{ route($side .'.project-cash-advances.create') }}">
      <i class="ti ti-list-details me-2"></i>With Budget Breakdowns
    </a>
  </div>
</div>