<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="{{ route('portal.cash-advances.edit', vaultin($ca->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Cash Advance</span></a>
      </div>
    </div>
  </div>
</div>
@if($ca->creator_id == auser()->id)
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ route('portal.cash-advances.submit', vaultin($ca->code)) }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> <span>Save For Printing</span></button>
      </div>
    </form>
  </div>
</div>
@endif