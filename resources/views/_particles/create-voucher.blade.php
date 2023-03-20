{{-- @if($pr->creator_id == auser()->id && $pr->payment_request_id == null) --}}
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <label class="form-label">Create {{ $entity }}</label>
      <form id="create-voucher-form" target="_blank" action="{{ $url }}" method="GET">
        @csrf
        <input type="hidden" name="prid" value="{{ $cipher }}" readonly>
        <div class="d-grid gap-2">
          <button type="submit" id="voucher-create-btn" class="btn btn-outline-primary mb-1"><i class="ti ti-file-plus icon"></i> <span>New {{ $entity }}</span></button>
        </div>
      </form>
    </div>
  </div>
{{-- @endif --}}