<section id="doc-stamp" class="mt-4">
  @if($entity->approvers)
    @foreach($entity->approvers as $approver)
      <div class="container mt-3 d-flex justify-content-end">
        <div class="border border-primary rounded p-2 text-center" style="width: 180px;">
          <div class="mb-1">
            <p class="font-italic h4">APPROVED</p>
          </div>
          <div class="mb-1">
            <p class="font-italic h6">Approved By:</p>
            <p class="font-weight-bold" style="font-family: 'Comic Sans MS', cursive; font-size: 16px;">
              {{ $approver->creator?->full_name }}
            </p>
          </div>
          <div class="mt-1">
            <p class="font-italic h6">Approved On:</p>
            <p class="text-muted small">
              {{ date('M d, Y H:i A', strtotime($approver->date_approved)) }}
            </p>
          </div>
          <div class="mt-1">
            <p class="font-italic h6">Approval ID:</p>
            <p class="text-muted small font-weight-bold">
              {{ $approver->code }}
            </p>
          </div>
        </div>
      </div>
    @endforeach
  @endif
</section>