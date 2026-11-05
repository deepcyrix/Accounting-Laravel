@php
  $activities = \App\Models\Activity::where('subject_type', get_class($entity))
      ->where('subject_id', $entity->id)
      ->orderBy('created_at')
      ->get();

  $orgUsers = $entity->organization->users;

  $descriptionOptions = $descriptionOptions ?? [
      'created invoice',
      'updated invoice',
      'sent to client for review',
      'marked reviewed',
      'marked approved',
      'updated for review',
      'updated for approval',
      'commented',
      'reassigned reviewer',
      'reassigned approver',
      'attached document',
      'removed document',
  ];
@endphp

<div class="card">
  <div class="card-header">
    <h4 class="card-title mb-0">DOCUMENT ACTIVITY TRAIL</h4>
  </div>
  <div class="card-body">
    @include('backoffice._partials.trail-checklist', [
        'checklist' => $checklist ?? null,
        'checklistStatus' => $checklistStatus ?? null,
        'checklistKind' => 'activity',
    ])
    <form method="POST" action="{{ route($routePrefix.'.activity-trail.update', encrypt($entity->code)) }}">
      @csrf
      @method('PUT')

      <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>ACTIVITY</strong>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-primary btn-add-activity">
            <i class="ti ti-plus me-1"></i> New entry
          </button>
          <button type="submit" class="btn btn-sm btn-primary">Save</button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 20%">Date and time</th>
              <th style="width: 25%">Actors</th>
              <th style="width: 35%">Description</th>
              <th style="width: 10%"></th>
            </tr>
          </thead>
          <tbody data-activity-rows>
            @forelse ($activities as $activity)
              <tr>
                <td>
                  <input type="hidden" name="activity_id[]" value="{{ $activity->id }}">
                  <input type="datetime-local"
                         name="activity_created_at[]"
                         class="form-control form-control-sm"
                         value="{{ date('Y-m-d\TH:i', strtotime($activity->created_at)) }}">
                </td>
                <td>
                  <select name="activity_causer_id[]" class="form-select form-select-sm">
                    <option value="">Select an option</option>
                    @foreach ($orgUsers as $user)
                      <option value="{{ $user->id }}" @selected((int) $activity->causer_id === (int) $user->id)>{{ $user->full_name }}</option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <select name="activity_description[]" class="form-select form-select-sm">
                    <option value="">Select an option</option>
                    @foreach ($descriptionOptions as $option)
                      <option value="{{ $option }}" @selected($activity->description === $option)>{{ $option }}</option>
                    @endforeach
                    @if ($activity->description && ! in_array($activity->description, $descriptionOptions, true))
                      <option value="{{ $activity->description }}" selected>{{ $activity->description }}</option>
                    @endif
                  </select>
                </td>
                <td class="text-end">
                  <button type="button" class="btn btn-sm btn-outline-danger btn-remove-activity">
                    <i class="ti ti-trash"></i>
                  </button>
                </td>
              </tr>
            @empty
              <tr data-empty-activity>
                <td colspan="4" class="text-muted small">No activity yet.</td>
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
    const USER_OPTIONS = @json($orgUsers->map(fn ($u) => ['value' => (string) $u->id, 'text' => $u->full_name])->values());
    const DESCRIPTION_OPTIONS = @json($descriptionOptions);

    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.btn-remove-activity');
      if (btn) {
        btn.closest('tr').remove();
      }
    });

    document.querySelectorAll('.btn-add-activity').forEach(btn => {
      btn.addEventListener('click', function () {
        const tbody = document.querySelector('tbody[data-activity-rows]');
        const emptyRow = tbody.querySelector('tr[data-empty-activity]');
        if (emptyRow) emptyRow.remove();

        let userOptions = '<option value="">Select an option</option>';
        USER_OPTIONS.forEach(u => { userOptions += `<option value="${u.value}">${u.text}</option>`; });

        let descOptions = '<option value="">Select an option</option>';
        DESCRIPTION_OPTIONS.forEach(d => { descOptions += `<option value="${d}">${d}</option>`; });

        const html = `
          <tr>
            <td>
              <input type="hidden" name="activity_id[]" value="">
              <input type="datetime-local" name="activity_created_at[]" class="form-control form-control-sm" value="">
            </td>
            <td>
              <select name="activity_causer_id[]" class="form-select form-select-sm">${userOptions}</select>
            </td>
            <td>
              <select name="activity_description[]" class="form-select form-select-sm">${descOptions}</select>
            </td>
            <td class="text-end">
              <button type="button" class="btn btn-sm btn-outline-danger btn-remove-activity">
                <i class="ti ti-trash"></i>
              </button>
            </td>
          </tr>`;
        tbody.insertAdjacentHTML('beforeend', html);
      });
    });
  })();
</script>
