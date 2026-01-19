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
          </div>

          <div>
            @switch($assignment?->latestReview?->decision)
              @case('approved')
                <span class="badge bg-success">Approved</span>
                @break

              @case('reviewed')
                <span class="badge bg-primary">Reviewed</span>
                @break

              @case('needs_revision')
                <span class="badge bg-danger">Rejected</span>
                @break

            @endswitch

          </div>
        </div>
      @empty
        <p class="text-muted mb-0">No reviewers requested.</p>
      @endforelse
    </div>

    <!-- Assigned Approvers -->
    <div class="border-bottom p-3">
      
      <div class="d-flex justify-content-between gap-2">
        <h6 class="text-muted mb-2">Approvers</h6>
        @if ($enableRequest)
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

      @forelse ($assignedApprovers as $assignment)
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
          </div>

          @switch($assignment?->latestReview?->decision)
            @case('approved')
              <span class="badge bg-success">Approved</span>
              @break

            @case('reviewed')
              <span class="badge bg-primary">Reviewed</span>
              @break

            @case('needs_revision')
              <span class="badge bg-danger">Rejected</span>
              @break

          @endswitch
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
            <span class="badge bg-success">Approved</span>
          @elseif ($review->decision === 'needs_revision')
            <span class="badge bg-warning">Request Revision</span>
          @elseif ($review->decision === 'comment')
            <span class="badge bg-secondary">Comment</span>
          @elseif ($review->decision === 'reviewed')
            <span class="badge bg-primary">Reviewed</span>
          @else
            <span class="badge bg-secondary">Pending</span>
          @endif
        </div>
      @empty
        <p class="text-muted text-center my-3">No activity yet.</p>
      @endforelse
    </div>

  </div>
</div>
