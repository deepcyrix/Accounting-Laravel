<div class="dropdown">
  <button id="create-dropdown" class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-plus me-1 icon"></i>Add New
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    <a class="dropdown-item" id="quick-create-dropdown" href="{{ route($side .'.cash-advances.quickcreate') }}">
      <i class="ti ti-comet me-2"></i>Quick Create
    </a>
    <a class="dropdown-item" id="full-create-dropdown" href="{{ route($side .'.cash-advances.create') }}">
      <i class="ti ti-list-details me-2"></i>With Budget Breakdowns
    </a>
  </div>
</div>