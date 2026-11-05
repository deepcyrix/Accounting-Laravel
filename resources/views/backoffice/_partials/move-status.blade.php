<div class="card">
        <div class="card-header">
          <h4 class="card-title mb-0">STATUS</h4>
        </div>
        <div class="card-body">
          <p class="text-muted mb-3">Current: <strong>{{ $entity->currentStatus()?->name ?? 'None' }}</strong></p>

          @if (empty($allowedStatuses))
            <div class="alert alert-info mb-0">
              No status is available to move to.
            </div>
          @else
            <form method="POST" action="{{ route($routePrefix.'.set-status', encrypt($entity->code)) }}">
              @csrf
              <div class="row align-items-end g-2">
                <div class="col-md-10">
                  <label class="form-label small text-muted mb-1">Status</label>
                  <select name="status" class="form-select">
                    @foreach ($allowedStatuses as $statusName)
                      <option value="{{ $statusName }}"
                        {{ $entity->currentStatus()?->name === $statusName ? 'selected' : '' }}>
                        {{ $statusName }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-2 text-end">
                  <button type="submit" class="btn btn-warning w-100">Move Status</button>
                </div>
              </div>
            </form>
          @endif
        </div>
      </div>
