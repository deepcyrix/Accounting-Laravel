@if($ca->creator_id == auser()->id)
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="d-grid gap-2">
      <a href="{{ route('portal.cash-advances.liquidize', vaultin($ca->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-layout-grid-add icon"></i> <span>Attach Liquidation</span></a>
    </div>
  </div>
</div>
@endif