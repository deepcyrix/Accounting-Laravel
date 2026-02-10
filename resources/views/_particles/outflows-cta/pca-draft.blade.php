<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="{{ route($side .'.project-cash-advances.edit', $cipher) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Project Cash Advance</span></a>
      </div>
    </div>
    <hr class="mt-0 mb-1">
    @if ($entry->isApprovalPolicyEnabled() && $currentStatus == 'draft')
      <form action="{{ route($side .'.project-cash-advances.submit', $cipher) }}" method="POST">
        @csrf
        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-success mb-1">
            <i class="ti ti-circle-dashed-check icon"></i> <span>{{ $button_label ?? 'Set For Approval' }}</span>
          </button>
        </div>
      </form>
    @else
      @if ($currentStatus == 'draft')
        <form action="{{ route($side .'.project-cash-advances.submit', $cipher) }}" method="POST">
          @csrf
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success mb-1">
              <i class="ti ti-circle-dashed-check icon"></i> <span>{{ $button_label ?? 'Set For Approval' }}</span>
            </button>
          </div>
        </form>
      @endif
    @endif
  </div>
</div>
