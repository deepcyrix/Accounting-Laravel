@if($ca->creator_id == auser()->id && $ca->payment_request_id == null)
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <label class="form-label">Create Payment Request</label>
      <form target="_blank" action="{{ route('portal.payment-requests.create') }}" method="GET">
        @csrf
        <input type="hidden" name="caid" value="{{ vaultin($ca->code) }}" readonly>
        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-outline-primary mb-1"><i class="ti ti-file-plus icon"></i> <span>New Payment Request</span></button>
        </div>
      </form>
    </div>
  </div>
@endif