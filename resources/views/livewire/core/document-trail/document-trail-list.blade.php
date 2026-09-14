<div class="card mb-3 border-0 shadow-sm" style="max-height: 30rem">

  <!-- Header -->
  <div class="card-header d-flex justify-content-between">

    <!-- Title -->
    <div class="min-w-0">
      <h5 class="mb-0 text-truncate">
        <i class="ti ti-user-check me-2"></i>Document Review
      </h5>
    </div>

    <!-- Actions -->
    @if ($enableCreate)
      <div class="gap-2">

        <button class="btn btn-outline-success btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#documentTrailModalForm">
          <i class="ti ti-message-plus me-1"></i>
          <span class="d-none d-sm-inline">Add Review</span>
        </button>
      </div>
    @endif

  </div>


  <!-- Body -->
  <div class="card-body-scrollable card-body-scrollable-shadow">

    <!-- Assigned Reviewers -->
    <div class="border-bottom p-3">
      <div class="d-flex justify-content-between gap-2">
          <h6 class="text-muted mb-2">Reviewers</h6>
          @if ($enableRequest)
            <span 
              data-bs-toggle="tooltip"
              data-bs-placement="bottom"
              title="Request Reviewer">

              <button class="btn btn-outline-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#requestReviewerModal"
                >
                <i class="ti ti-user-plus me-1"></i>
              </button>
            </span>
          @endif
        </div>

      <!-- Listed Down Assigned Users -->
      @forelse ($assignedReviewers as $assignment)
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <p class="mb-0 fw-semibold">
              {{ $assignment->assignee->full_name }}
            </p>
            <small class="text-muted">
              @if ($assignment->reviewed_at)
                Reviewed on {{ $assignment->reviewed_at->format('F j, Y g:i A') }}
              @elseif ($assignment->assigned_date)
                Notified on {{ date('F j, Y g:i A', strtotime($assignment->assigned_date)) }}
              @else
                Not yet notified
              @endif
            </small>

            <br>
            @switch($assignment?->latestReview?->decision)
              @case('approved')
                <span class="badge badge-outline text-success">Approved</span>
                @break

              @case('reviewed')
                <span class="badge badge-outline text-primary">Reviewed</span>
                @break

              @case('needs_revision')
                <span class="badge badge-outline text-danger">Rejected</span>
                @break

            @endswitch
          </div>

          @if (! $assignment->latestReview)
            <div>
              <span class="text-danger"
                data-bs-toggle="tooltip"
                data-bs-placement="bottom"
                title="Remove Reviewer">
                <span 
                  data-bs-toggle="modal"
                  data-bs-target="#removeReviewerModal"
                  data-url="{{ route('portal.assignees.removeAssignee', $assignment->id) }}">
                  <i class="ti ti-x"></i>
                </span>
                
              </span>
            </div>
          @endif
        </div>
      @empty
        <p class="text-muted mb-0">No reviewers requested.</p>
      @endforelse
    </div>

    <!-- Assigned Approvers -->
    <div class="border-bottom p-3">
      
      <div class="d-flex justify-content-between gap-2">
        <h6 class="text-muted mb-2">Approvers</h6>
        @if (
          $enableRequest &&
          (auser()->type === 'backoffice' || auser()->hasPermissionTo($approverPermission))
        )
          <span 
            data-bs-toggle="tooltip"
            data-bs-placement="bottom"
            title="Request Approver">

            <button class="btn btn-outline-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#requestApproverModal"
              >
              <i class="ti ti-user-plus me-1"></i>
            </button>
          </span>
        @endif
        
      </div>

      <!-- Listed Down Assigned Users -->
      @forelse ($assignedApprovers as $assignment)
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <p class="mb-0 fw-semibold">
              {{ $assignment->assignee->full_name }}
            </p>
            <small class="text-muted mb-2">
              @if ($assignment->reviewed_at)
                Reviewed on {{ $assignment->reviewed_at->format('F j, Y g:i A') }}
              @elseif ($assignment->assigned_date)
                Notified on {{ date('F j, Y g:i A', strtotime($assignment->assigned_date)) }}
              @else
                Not yet notified
              @endif
            </small>

            <br>
            @switch($assignment?->latestReview?->decision)
              @case('approved')
                <span class="badge badge-outline text-success">Approved</span>
                @break

              @case('reviewed')
                <span class="badge badge-outline text-primary">Reviewed</span>
                @break

              @case('needs_revision')
                <span class="badge badge-outline text-danger">Rejected</span>
                @break

            @endswitch
          </div>

          @if (! $assignment->latestReview)
            <div>
              <span class="text-danger"
                data-bs-toggle="tooltip"
                data-bs-placement="bottom"
                title="Remove Approver">

                <span 
                  data-bs-toggle="modal"
                  data-bs-target="#removeApproverModal"
                  data-url="{{ route('portal.assignees.removeAssignee', $assignment->id) }}">
                  <i class="ti ti-x"></i>
                </span>
              </span>
            </div>
          @endif
        </div>
      @empty
        <p class="text-muted mb-0">No approvers requested.</p>
      @endforelse
    </div>

    <!-- Review Trail -->
    <div class="card-body-scrollable card-body-scrollable-shadow p-3">
      <h6 class="text-muted mb-2">Document Review Trail</h6>

      @forelse ($reviews as $review)
        <div class="border-bottom pb-2 mb-3">
          <p class="mb-1 fw-semibold">
            {{ $review->reviewer->full_name ?? 'Unknown Reviewer' }}
          </p>

          <small class="text-muted">
            Reviewed on {{ date('F j, Y g:i A', strtotime($review->reviewed_at)) }}
          </small>

          <p class="mt-2 mb-2">
            {{ $review->description }}
          </p>

          @if ($review->decision === 'approved')
            <span class="badge badge-outline text-success">Approved</span>
          @elseif ($review->decision === 'needs_revision')
            <span class="badge badge-outline text-warning">Request Revision</span>
          @elseif ($review->decision === 'comment')
            <span class="badge badge-outline text-secondary">Comment</span>
          @elseif ($review->decision === 'reviewed')
            <span class="badge badge-outline text-primary">Reviewed</span>
          @else
            <span class="badge badge-outline text-secondary">Pending</span>
          @endif
        </div>
      @empty
        <p class="text-muted text-center my-3">No activity yet.</p>
      @endforelse
    </div>

  </div>
</div>

@push('modals-push')
  @livewire('core.document-trail.remove-assignee-modal', [
    'modalId' => 'removeApproverModal',
    'type' => 'approver',
    'entity' => 'Approver'
  ])

  @livewire('core.document-trail.remove-assignee-modal', [
    'modalId' => 'removeReviewerModal',
    'type' => 'reviewer',
    'entity' => "Reviewer"
  ])
@endpush
