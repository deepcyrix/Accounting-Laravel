<div>
  <div class="card border-0 shadow-sm" style="max-height: 35rem">
    <!-- Card Title -->
    <div class="card-header bg-white">
      <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
          <i class="ti ti-history me-2"></i>Change History
          &nbsp;
        </h5>
        <span class="badge badge-outline text-primary">{{ $activities->count() }} changes</span>
      </div>
    </div>

    <!-- Activity Log -->
    <div class="card-body card-body-scrollable card-body-scrollable-shadow p-0">
      <div class="accordion accordion-flush" id="activityAccordion">

        @forelse ($activities as $activity)
          @php
            $summary = $activity->properties['summary'] ?? [];
            $changes = collect($activity->properties['changes'] ?? []);
            $icon = $summary['icon'] ?? 'history';
            $color = $summary['color'] ?? 'secondary';
            $title = $summary['title'] ?? 'Activity';
            $colorClasses = [
              'success' => 'bg-success-subtle',
              'info' => 'bg-info-subtle',
              'warning' => 'bg-warning-subtle',
              'danger' => 'bg-danger-subtle',
            ];
            $colorClass = $colorClasses[$color] ?? 'bg-secondary-subtle';
            $iconColors = [
              'success' => 'text-success',
              'info' => 'text-info',
              'warning' => 'text-warning',
              'danger' => 'text-danger',
            ];
            $iconColor = $iconColors[$color] ?? 'text-secondary';
          @endphp

          <div class="accordion-item border-0 {{ !$loop->last ? 'border-bottom' : '' }}">
            <h2 class="accordion-header">
              <button class="accordion-button p-3 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#activityDetail{{ $loop->index }}" aria-expanded="false">
                <div class="d-flex gap-3 w-100">
                  <!-- Timeline Indicator -->
                  <div class="activity-indicator position-relative flex-shrink-0">
                    <div class="avatar avatar-sm rounded-circle {{ $colorClass }} d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                      <i class="ti ti-{{ $icon }} {{ $iconColor }} fs-5"></i>
                    </div>
                  </div>

                  <!-- Activity Content -->
                  <div class="flex-grow-1 text-start">
                    <p class="mb-1 fw-semibold">
                      <span class="text-dark">{{ $title }}</span>
                    </p>
                    <small class="text-muted">
                      <i class="ti ti-user me-1"></i>{{ $activity->causer?->full_name ?? 'System' }}
                      <span class="mx-2">•</span>
                      <i class="ti ti-calendar me-1"></i>{{ $activity->created_at->format('F d, Y \a\t g:i A') }}
                    </small>
                  </div>
                </div>
              </button>
            </h2>

            <!-- Collapsible Details -->
            <div id="activityDetail{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#activityAccordion">
              <div class="accordion-body p-3">
                @if ($changes->isNotEmpty())
                  <div class="row g-3">
                    <!-- Fields Changed Summary -->
                    <div class="col-12">
                      <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="ti ti-list-check me-1"></i>Fields Changed ({{ $changes->count() }})
                      </label>
                      <div class="d-flex flex-wrap gap-2">
                        @foreach ($changes as $change)
                          <span class="badge badge-outline text-warning">
                            <i class="ti ti-edit me-1"></i>{{ $change['label'] }}
                          </span>
                        @endforeach
                      </div>
                    </div>

                    <!-- Field Changes Details -->
                    @foreach ($changes as $change)
                      <div class="col-12">
                        <div class="border rounded-2 p-3 bg-white">
                          <p class="mb-2 fw-semibold small text-muted">
                            <i class="ti ti-arrow-right me-1"></i>{{ $change['label'] }}
                          </p>
                          <div class="row g-2">
                            <div class="col-md-6">
                              <label class="form-label small text-muted mb-1">Previous Value</label>
                              <div class="border rounded p-2 bg-danger-subtle text-dark" style="max-height: 100px; overflow-y: auto; font-size: 0.85rem;">
                                {{ $change['old'] ?? '—' }}
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label small text-muted mb-1">New Value</label>
                              <div class="border rounded p-2 bg-success-subtle text-dark" style="max-height: 100px; overflow-y: auto; font-size: 0.85rem;">
                                {{ $change['new'] ?? '—' }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  </div>
                @else
                  <div class="alert alert-info mb-0">
                    <i class="ti ti-info-circle me-2"></i>
                    {{ $summary['description'] ?? class_basename($activity->subject_type) . ' was ' . $activity->event }}
                  </div>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div class="p-3 text-center text-muted">
            <i class="ti ti-inbox"></i>
            <p class="mb-0">No activity history yet</p>
          </div>
        @endforelse

      </div>
    </div>
  </div>
</div>
