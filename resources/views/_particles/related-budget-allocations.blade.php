<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related Budget Allocations:</div>
      <div class="list-group list-group-flush list-group-hoverable">
        @foreach ($allocations as $allocation)
          <div class="list-group-item">
            <div class="row align-items-center">
              <div class="col-auto"><span class="badge"></span></div>
              <div class="col text-truncate">
                <a href="{{ route("portal.budget-allocations.show", encrypt($allocation->code)) }}" target="_blank">
                  <i class="ti ti-external-link me-1"></i>{{ $allocation->code }}
                </a>
                <small class="d-block text-muted text-truncate mt-n1">Allocated Amount:</small>
                <h4 class="d-block text-muted text-truncate mt-n1">{{ decimy($allocation->pivot->amount) }}</h4>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>