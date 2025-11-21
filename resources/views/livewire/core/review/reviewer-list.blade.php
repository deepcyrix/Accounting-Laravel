<div>

  <!-- Review Details -->
  <div class="card mb-3 border-0 shadow-sm" style="max-height: 25rem">
    <div class="card-header d-flex justify-content-between">
      <h5 class="mb-0"><i class="ti ti-user-check me-2"></i>Review Notes</h5>
      @if ($enableCreate)
        <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#reviewModalForm">
          <i class="ti ti-plus"></i> Add Review
        </button>
      @endif
    </div>

    <div class="card-body card-body-scrollable card-body-scrollable-shadow">
      @forelse ($reviews as $review)
        <div class="card-body border-bottom py-2">
          <p class="mb-1 fw-semibold">{{ $review->reviewer->full_name ?? 'Unknown Reviewer' }}</p>
          <p class="text-muted small mb-1">
            Reviewed on <strong>{{ date('F j, Y g:i A', strtotime($review->reviewed_at)) }}</strong>
          </p>
          <p class="mb-2">{{ $review->description }}</p>

          @if ($review->decision === 'approved')
            <span class="badge bg-success">Approved</span>
          @elseif ($review->decision === 'needs_revision')
            <span class="badge bg-warning">Request Revision</span>
          @elseif ($review->decision === 'comment')
            <span class="badge bg-info">Comment</span>
          @elseif ($review->decision === 'rejected')
            <span class="badge bg-danger">Rejected</span>
          @else
            <span class="badge bg-secondary">Pending</span>
          @endif
        </div>
      @empty
        <p class="text-muted text-center my-3">No reviews yet.</p>
      @endforelse
    </div>
  </div>

</div>
