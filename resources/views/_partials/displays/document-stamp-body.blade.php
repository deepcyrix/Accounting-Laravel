<div class="approval-body">
  <div><span class="fw-bold">By: </span>
    <span class="sign-name">{{ $approver->creator?->full_name }}</span>
  </div>
  <div class="sign-line"></div>
  {{-- @if (isset($approver->position) )
    <div><span class="fw-bold">Position: </span>
      {{ $approver->position }}
    </div>
  @endif --}}
  <div><span class="fw-bold"> SIG ID: </span>
    <span class="approval-id"> {{ $approver->code }}</span>
  </div>
  <div><span class="fw-bold">Date: </span>
    {{ date('M d, Y h:i A', strtotime($approver->date_approved)) }}
  </div>
</div>