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
          @if ($invoice->isApprovalPolicyEnabled())
            <form action="{{ $for_approval_url }}" method="POST">
              @csrf
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-success mb-1"><i class="ti ti-circle-dashed-check icon"></i> <span>Set For Approval</span></button>
              </div>
            </form>
          @else
            <form action="{{ $for_approval_url }}" method="POST">
              @csrf
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-success mb-1"><i class="ti ti-circle-dashed-check icon"></i> <span>Set For Approval</span></button>
              </div>
            </form>
          @endif
        @endcan
        @break
      @case('For Approval')
        @can('approver progress-billing-invoices')
          @if ($invoice->isApprovalPolicyEnabled())
            @if ($invoice->isAssignedApprover(auser()))
              @if ($invoice->allApprovedReviewer())
                <form action="{{ $approval_url }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2"
                    data-bs-toggle="tooltip" 
                    data-bs-placement="bottom" 
                    title="All required reviewers have approved. You may proceed.">
                    <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1">
                      <i class="ti ti-file-like icon"></i>
                      Mark as Approved
                    </button>
                  </div>
                </form>
              @else
                <div class="d-grid gap-2"
                  data-bs-toggle="tooltip" 
                  data-bs-placement="bottom" 
                  title="You cannot proceed: All assigned reviewers must approve this entry before proceeding.">
                  <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1" disabled>
                    <i class="ti ti-file-like icon"></i>
                    Mark as Approved
                  </button>
                </div>
              @endif
            @else
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <div class="fs-3 text-primary">
                    You are not assigned as an approver for this document.
                  </div>
                </div>
              </div>
            @endif
          @else
            <form action="{{ $approval_url }}" method="POST">
              @csrf
              <div class="d-grid gap-2"
                data-bs-toggle="tooltip" 
                data-bs-placement="bottom">
                <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1">
                  <i class="ti ti-file-like icon"></i>
                  Mark as Approved
                </button>
              </div>
            </form>
          @endif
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
