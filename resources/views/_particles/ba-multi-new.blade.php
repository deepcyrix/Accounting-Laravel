<div class="dropdown">
  <button id="create-dropdown" class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-plus me-1 icon"></i> New
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    <a class="dropdown-item" href="{{ route($side .'.budget-allocations.create', ['type' => 'onetime']) }}">
      <i class="ti ti-arrow-narrow-right me-1"></i> Onetime
    </a>
    <a class="dropdown-item" href="{{ route($side .'.budget-allocations.create', ['type' => 'daily']) }}">
      <i class="ti ti-arrow-narrow-right me-1"></i> Daily
    </a>
    <a class="dropdown-item" href="{{ route($side .'.budget-allocations.create', ['type' => 'weekly']) }}">
      <i class="ti ti-arrow-narrow-right me-1"></i> Weekly</a>
    <a class="dropdown-item" href="{{ route($side .'.budget-allocations.create', ['type' => 'monthly']) }}">
      <i class="ti ti-arrow-narrow-right me-1"></i> Monthly
    </a>
    <a class="dropdown-item" href="{{ route($side .'.budget-allocations.create', ['type' => 'quarterly']) }}">
      <i class="ti ti-arrow-narrow-right me-1"></i> Quarterly
    </a>
    <a class="dropdown-item" href="{{ route($side .'.budget-allocations.create', ['type' => 'yearly']) }}">
      <i class="ti ti-arrow-narrow-right me-1"></i> Yearly
    </a>
  </div>
</div>
