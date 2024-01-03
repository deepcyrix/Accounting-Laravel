@if($entry->creator_id == auser()->id && $entry->payment_request_id == null)
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <label class="form-label">Create Payment Request</label>
      <form id="create-prf-form" target="_blank" action="{{ route($side .'.payment-requests.create') }}" method="GET">
        @csrf
        <input type="hidden" name="caid" value="{{ $cipher }}" readonly>
        <input type="hidden" name="model_type" value="{{ isset($model_type) ? $model_type : '' }}" readonly>
        <div class="d-grid gap-2">
          <button type="submit" id="create-prf-btn" class="btn btn-primary mb-1"><i class="ti ti-file-plus icon"></i> <span>New Payment Request</span></button>
        </div>
      </form>
    </div>
  </div>
@endif
