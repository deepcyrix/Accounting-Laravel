@php
  $orgUsers = $entity->organization->users;
  $reviews = \App\Models\Core\Review::where('reviewable_type', get_class($entity))
      ->where('reviewable_id', $entity->id)
      ->orderBy('reviewed_at')
      ->get();
  $assigneeUserIds = \App\Models\Core\Assignee::where('assigneable_type', get_class($entity))
      ->where('assigneable_id', $entity->id)
      ->whereIn('type', ['reviewer', 'approver'])
      ->pluck('assignee_id');
  $assigneeUsers = $orgUsers->whereIn('id', $assigneeUserIds)->values();
@endphp

  <div class="card">
    <div class="card-header">
      <h4 class="card-title mb-0">DOCUMENT REVIEW TRAIL</h4>
    </div>
    <div class="card-body">
      @include('backoffice._partials.trail-checklist', [
          'checklist' => $checklist ?? null,
          'checklistStatus' => $checklistStatus ?? null,
          'checklistKind' => 'review',
      ])
      <form method="POST" action="{{ route($routePrefix.'.review-trail', encrypt($entity->code)) }}">
        @csrf
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>ASSIGNEE</strong>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-assignee" data-type="reviewer"><i class="ti ti-user-plus me-1"></i> Reviewer</button>
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-assignee" data-type="approver"><i class="ti ti-user-plus me-1"></i> Approver</button>
            <button type="submit" class="btn btn-sm btn-primary">Save</button>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-3">
            <thead>
              <tr>
                <th style="width: 15%">Type</th>
                <th style="width: 40%">Name</th>
                <th style="width: 35%">Notified on</th>
                <th style="width: 10%"></th>
              </tr>
            </thead>
            <tbody>
              @foreach (['reviewer' => 'Reviewer', 'approver' => 'Approver'] as $type => $label)
                <tr class="table-light">
                  <td colspan="4"><strong>{{ strtoupper($label) }}</strong></td>
                </tr>
                @php
                  $entries = \App\Models\Core\Assignee::where('assigneable_type', get_class($entity))
                      ->where('assigneable_id', $entity->id)
                      ->where('type', $type)
                      ->orderBy('assigned_date')
                      ->get();
                @endphp
                <tbody data-assignee-rows="{{ $type }}">
                  @forelse ($entries as $assignment)
                    @php
                      $notifiedOn = $assignment?->assigned_date ? date('Y-m-d\TH:i', strtotime($assignment->assigned_date)) : '';
                    @endphp
                    <tr>
                      <td><span class="badge bg-blue-lt text-blue">{{ $label }}</span></td>
                      <td>
                        <input type="hidden" name="{{ $type }}_assignee_id[]" value="{{ $assignment->id }}">
                        <select name="{{ $type }}[]" class="form-select form-select-sm">
                          <option value="">Select an option</option>
                          @foreach ($orgUsers as $user)
                            <option value="{{ $user->id }}" @selected((int) $assignment->assignee_id === (int) $user->id)>{{ $user->full_name }}</option>
                          @endforeach
                        </select>
                      </td>
                      <td><input type="datetime-local" name="{{ $type }}_notified_on[]" class="form-control form-control-sm" value="{{ $notifiedOn }}"></td>
                      <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-assignee"><i class="ti ti-trash"></i></button>
                      </td>
                    </tr>
                  @empty
                    <tr data-empty-row="{{ $type }}">
                      <td colspan="4" class="text-muted small">No {{ strtolower($label) }} assigned.</td>
                    </tr>
                  @endforelse
                </tbody>
              @endforeach
            </tbody>
          </table>
        </div>
      </form>

      <form method="POST" action="{{ route($routePrefix.'.review-history', encrypt($entity->code)) }}">
        @csrf
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>TRAIL HISTORY</strong>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-history"><i class="ti ti-user-plus me-1"></i> New entry</button>
            <button type="submit" class="btn btn-sm btn-primary">Save</button>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th style="width: 22%">Name</th>
                <th style="width: 22%">Reviewed on</th>
                <th style="width: 18%">Decision</th>
                <th style="width: 28%">Description</th>
                <th style="width: 10%"></th>
              </tr>
            </thead>
            <tbody data-history-rows>
              @forelse ($reviews as $review)
                <tr>
                  <td>
                    <input type="hidden" name="history_id[]" value="{{ $review->id }}">
                    <select name="history_reviewer[]" class="form-select form-select-sm">
                      <option value="">Select an option</option>
                      @foreach ($assigneeUsers as $user)
                        <option value="{{ $user->id }}" @selected((int) $review->reviewer_id === (int) $user->id)>{{ $user->full_name }}</option>
                      @endforeach
                    </select>
                  </td>
                  <td><input type="datetime-local" name="history_reviewed_on[]" class="form-control form-control-sm" value="{{ $review->reviewed_at ? date('Y-m-d\TH:i', strtotime($review->reviewed_at)) : '' }}"></td>
                  <td>
                    <select name="history_decision[]" class="form-select form-select-sm">
                      @foreach (['approved' => 'Approved', 'reviewed' => 'Reviewed', 'needs_revision' => 'Needs Revision', 'comment' => 'Comment'] as $value => $label)
                        <option value="{{ $value }}" @selected($review->decision === $value || $review->decision === $label)>{{ $label }}</option>
                      @endforeach
                    </select>
                  </td>
                  <td><input type="text" name="history_description[]" class="form-control form-control-sm" value="{{ $review->description }}"></td>
                  <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-assignee"><i class="ti ti-trash"></i></button>
                  </td>
                </tr>
              @empty
                <tr data-empty-history>
                  <td colspan="5" class="text-muted small">No trail history yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </form>
    </div>
  </div>

<script>
  (function () {
    const ALL_USERS = @json($orgUsers->map(fn ($u) => ['value' => (string) $u->id, 'text' => $u->full_name])->values());
    const ASSIGNEE_USERS = @json($assigneeUsers->map(fn ($u) => ['value' => (string) $u->id, 'text' => $u->full_name])->values());
    const DECISIONS = ['approved', 'reviewed', 'needs_revision', 'comment'];
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.btn-remove-assignee');
      if (btn) {
        btn.closest('tr').remove();
      }
    });
    document.querySelectorAll('.btn-add-assignee').forEach(btn => {
      btn.addEventListener('click', function () {
        const type = this.dataset.type;
        const label = type === 'reviewer' ? 'Reviewer' : 'Approver';
        const tbody = document.querySelector(`tbody[data-assignee-rows="${type}"]`);
        tbody.querySelectorAll(`tr[data-empty-row="${type}"]`).forEach(r => r.remove());
        let options = '<option value="">Select an option</option>';
        ALL_USERS.forEach(u => { options += `<option value="${u.value}">${u.text}</option>`; });
        const html = `
          <tr>
            <td><span class="badge bg-blue-lt text-blue">${label}</span></td>
            <td>
              <input type="hidden" name="${type}_assignee_id[]" value="">
              <select name="${type}[]" class="form-select form-select-sm">${options}</select>
            </td>
            <td><input type="datetime-local" name="${type}_notified_on[]" class="form-control form-control-sm"></td>
            <td class="text-end">
              <button type="button" class="btn btn-sm btn-outline-danger btn-remove-assignee"><i class="ti ti-trash"></i></button>
            </td>
          </tr>`;
        // insert inside this section's tbody
        const last = tbody.querySelector('tr:last-child');
        if (last) {
          last.insertAdjacentHTML('afterend', html);
        } else {
          tbody.insertAdjacentHTML('beforeend', html);
        }
      });
    });
    document.querySelectorAll('.btn-add-history').forEach(btn => {
      btn.addEventListener('click', function () {
        const tbody = document.querySelector('tbody[data-history-rows]');
        const emptyRow = tbody.querySelector('tr[data-empty-history]');
        if (emptyRow) emptyRow.remove();
        let options = '<option value="">Select an option</option>';
        ASSIGNEE_USERS.forEach(u => { options += `<option value="${u.value}">${u.text}</option>`; });
        let decisions = '';
        DECISIONS.forEach(d => { decisions += `<option value="${d}">${d.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase())}</option>`; });
        const html = `
          <tr>
            <td>
              <input type="hidden" name="history_id[]" value="">
              <select name="history_reviewer[]" class="form-select form-select-sm">${options}</select>
            </td>
            <td><input type="datetime-local" name="history_reviewed_on[]" class="form-control form-control-sm"></td>
            <td><select name="history_decision[]" class="form-select form-select-sm">${decisions}</select></td>
            <td><input type="text" name="history_description[]" class="form-control form-control-sm"></td>
            <td class="text-end">
              <button type="button" class="btn btn-sm btn-outline-danger btn-remove-assignee"><i class="ti ti-trash"></i></button>
            </td>
          </tr>`;
        tbody.insertAdjacentHTML('beforeend', html);
      });
    });
  })();
</script>
