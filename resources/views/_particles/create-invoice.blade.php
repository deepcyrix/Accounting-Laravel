<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <label class="form-label">Create {{ $entity }}</label>
    <form id="create-invoice-form" target="_blank" action="{{ $url }}" method="GET">
      @csrf
      <input type="hidden" name="soid" value="{{ $cipher }}" readonly>
      <div class="d-grid gap-2">
        <button type="submit" id="invoice-create-btn" class="btn btn-outline-primary mb-1"><i class="ti ti-file-plus icon"></i> <span>New {{ $entity }}</span></button>
      </div>
    </form>
  </div>
</div>