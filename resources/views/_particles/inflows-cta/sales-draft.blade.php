{{-- @if($invoice->creator_id == auser()->id)
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="{{ route(userSide() .'.sales-invoices.edit', $cipher) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Invoice</span></a>
      </div>
    </div>
    <hr class="mt-0 mb-1">
    <form action="{{ route(userSide() .'.sales-invoices.submit', $cipher) }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-send icon"></i> <span>Mark Sent to Client</span></button>
      </div>
    </form>
  </div>
</div>
@endif --}}
{{-- @if($inv->creator_id == auser()->id) --}}
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    @include('_partials.cta.entity-edit', [
      'edit_url' => route(userSide() .'.sales-invoices.edit', $cipher),
      'entity' => 'Invoice'
    ])
    <hr class="mt-0 mb-1">
    <form action="{{ route(userSide() .'.sales-invoices.submit', $cipher) }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-send icon"></i> <span>Mark Sent to Client</span></button>
      </div>
    </form>
  </div>
</div>
{{-- @endif --}}
