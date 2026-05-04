@props([
  'can_delete' => true,
  'can_for_posting' => false,
  'can_post' => false,
  'can_unpost' => false,
  'can_restore' => false,
])

<div class="dropdown">
  <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-copy-check me-2 icon"></i> Bulk Actions
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    @if ($can_delete)
      <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
        <i class="ti ti-trash me-2"></i> Delete Selected
      </a>
    @endif
    @if ($can_restore)
      <a class="dropdown-item" data-bs-target="#batch-restore" data-bs-toggle="modal">
        <i class="ti ti-restore me-2"></i> Restore Selected
      </a>
    @endif
    @if ($can_for_posting)
      <a class="dropdown-item" data-bs-target="#batch-for-posting" data-bs-toggle="modal">
        <i class="ti ti-message-2-share me-2"></i> For Posting Selected
      </a>
    @endif
    @if ($can_post)
      <a class="dropdown-item" data-bs-target="#batch-post" data-bs-toggle="modal">
        <i class="ti ti-check me-2"></i> Post Selected
      </a>
    @endif
    @if ($can_unpost)
      <a data-bs-toggle="modal" data-bs-target="#batch-unpost" class="dropdown-item">
        <i class="ti ti-restore me-2"></i> Unpost Selected
      </a>
    @endif
  </div>
</div>
