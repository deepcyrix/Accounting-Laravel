<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    @include('_partials.cta.entity-edit', [
      'edit_url' => route(userside() .'.progress-billing-invoices.edit', $cipher),
      'entity' => 'Invoice'
    ])
    <div class="d-grid gap-2">
      <button class="btn btn-success mt-1 mb-2" data-bs-toggle="modal" data-bs-target="#modal-sendemail"><i class="ti ti-send icon"></i> <span>Send to Client</span></button>
    </div>
    {{-- <hr class="mt-0 mb-1"> --}}
    <form action="{{ route(userside() .'.progress-billing-invoices.submit', $cipher) }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-azure mb-1"><i class="ti ti-send icon"></i> <span>Mark Sent to Client</span></button>
      </div>
    </form>
  </div>
</div>
