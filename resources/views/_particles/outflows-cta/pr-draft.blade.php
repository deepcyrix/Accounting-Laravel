<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="{{ $edit_url }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i>
          <span>Edit {{snakeToWords(singularize(method_exists($entry, 'getTableName') ? $entry->getTableName() : $entry->getTable() ))}}</span>
        </a>
      </div>
    </div>
    <hr class="mt-0 mb-1">
    @if(isset($submit_url))
      @if ($entry->isApprovalPolicyEnabled() && $currentStatus == 'draft')
        <form action="{{ $submit_url }}" method="POST">
          @csrf
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success mb-1"><i class="ti ti-circle-dashed-check icon"></i> <span>Set For Review</span></button>
          </div>
        </form>
      @else
        @if ($currentStatus == 'draft')
          <form action="{{ $submit_url }}" method="POST">
            @csrf
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-success mb-1"><i class="ti ti-circle-dashed-check icon"></i> <span>Set For Approval</span></button>
            </div>
          </form>
        @endif
      @endif
      {{-- @if ($currentStatus == 'draft')
        <form action="{{ $submit_url }}" method="POST">
          @csrf
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success mb-1"><i class="ti ti-circle-dashed-check icon"></i> <span>Set For Approval</span></button>
          </div>
        </form>
      @endif --}}
    @endif
  </div>
</div>
