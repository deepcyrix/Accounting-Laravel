<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    @can('update progress-billing-invoices')
      @include('_partials.cta.entity-edit', [
        'edit_url' => route(userside() .'.progress-billing-invoices.edit', $cipher),
        'entity' => 'Invoice'
      ])
    @endcan
    @switch($status)
      @case('Draft')
        @can('update progress-billing-invoices')
          <form action="{{ $for_approval_url }}" method="POST">
            @csrf
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-success mb-1"><i class="ti ti-circle-dashed-check icon"></i> <span>Set For Approval</span></button>
            </div>
          </form>
        @endcan
        @break
      @case('For Approval')
        @can('approver progress-billing-invoices')
          <form action="{{ $approval_url }}" method="POST">
            @csrf
            <div class="d-grid gap-2">
              <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved</button>
            </div>
          </form>
        @endcan
        @cannot('approver progress-billing-invoices')
          <div class="fs-3 text-primary mt-2">
            Please wait for this document to be approved.
          </div>
        @endcannot
        @break
    @endswitch
  </div>

</div>
