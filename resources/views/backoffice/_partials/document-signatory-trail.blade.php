@php
  $orgUsers = $entity->organization->users;

  $signatories = $entity->approvers()
      ->with('creator')
      ->orderBy('type')
      ->orderBy('id')
      ->get();

  $typeOptions = [
      'preparer' => 'Prepared By',
      'reviewer' => 'Reviewed By',
      'approver' => 'Approved By',
      'receiver' => 'Received By',
  ];
@endphp

<div class="card">
  <div class="card-header">
    <h4 class="card-title mb-0">DOCUMENT SIGNATORY TRAIL</h4>
  </div>
  <div class="card-body">
    @include('backoffice._partials.trail-checklist', [
        'checklist' => $checklist ?? null,
        'checklistStatus' => $checklistStatus ?? null,
        'checklistKind' => 'signatory',
    ])
    <form method="POST" action="{{ route($routePrefix.'.signatory-trail', encrypt($entity->code)) }}">
      @csrf

      <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>SIGNATORIES</strong>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-primary btn-add-signatory">
            <i class="ti ti-plus me-1"></i> New entry
          </button>
          <button type="submit" class="btn btn-sm btn-primary">Save</button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 20%">Type</th>
              <th style="width: 30%">Name</th>
              <th style="width: 25%">Date Approved</th>
              <th style="width: 15%">SIG ID</th>
              <th style="width: 10%"></th>
            </tr>
          </thead>
          <tbody data-signatory-rows>
            @forelse ($signatories as $signatory)
              <tr>
                <td>
                  <input type="hidden" name="signatory_id[]" value="{{ $signatory->id }}">
                  <select name="signatory_type[]" class="form-select form-select-sm">
                    <option value="">Select an option</option>
                    @foreach ($typeOptions as $value => $label)
                      <option value="{{ $value }}" @selected($signatory->type === $value)>{{ $label }}</option>
                    @endforeach
                    @if ($signatory->type && ! array_key_exists($signatory->type, $typeOptions))
                      <option value="{{ $signatory->type }}" selected>{{ $signatory->type }}</option>
                    @endif
                  </select>
                </td>
                <td>
                  <select name="signatory_user_id[]" class="form-select form-select-sm">
                    <option value="">Select an option</option>
                    @foreach ($orgUsers as $user)
                      <option value="{{ $user->id }}" @selected((int) $signatory->creator_id === (int) $user->id)>{{ $user->full_name }}</option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <input type="datetime-local"
                         name="signatory_date_approved[]"
                         class="form-control form-control-sm"
                         value="{{ $signatory->date_approved ? date('Y-m-d\TH:i', strtotime($signatory->date_approved)) : '' }}">
                </td>
                <td>
                  <input type="text"
                         name="signatory_code[]"
                         class="form-control form-control-sm"
                         value="{{ $signatory->code }}"
                         placeholder="Auto"
                         readonly>
                </td>
                <td class="text-end">
                  <button type="button" class="btn btn-sm btn-outline-danger btn-remove-signatory">
                    <i class="ti ti-trash"></i>
                  </button>
                </td>
              </tr>
            @empty
              <tr data-empty-signatory>
                <td colspan="5" class="text-muted small">No signatories assigned.</td>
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
    const TYPE_OPTIONS = @json($typeOptions);

    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.btn-remove-signatory');
      if (btn) {
        btn.closest('tr').remove();
      }
    });

    document.querySelectorAll('.btn-add-signatory').forEach(btn => {
      btn.addEventListener('click', function () {
        const tbody = document.querySelector('tbody[data-signatory-rows]');
        const emptyRow = tbody.querySelector('tr[data-empty-signatory]');
        if (emptyRow) emptyRow.remove();

        let userOptions = '<option value="">Select an option</option>';
        USER_OPTIONS.forEach(u => { userOptions += `<option value="${u.value}">${u.text}</option>`; });

        let typeOptions = '<option value="">Select an option</option>';
        Object.entries(TYPE_OPTIONS).forEach(([value, label]) => {
          typeOptions += `<option value="${value}">${label}</option>`;
        });

        const html = `
          <tr>
            <td>
              <input type="hidden" name="signatory_id[]" value="">
              <select name="signatory_type[]" class="form-select form-select-sm">${typeOptions}</select>
            </td>
            <td>
              <select name="signatory_user_id[]" class="form-select form-select-sm">${userOptions}</select>
            </td>
            <td>
              <input type="datetime-local" name="signatory_date_approved[]" class="form-control form-control-sm">
            </td>
            <td>
              <input type="text" name="signatory_code[]" class="form-control form-control-sm" placeholder="Auto" readonly>
            </td>
            <td class="text-end">
              <button type="button" class="btn btn-sm btn-outline-danger btn-remove-signatory">
                <i class="ti ti-trash"></i>
              </button>
            </td>
          </tr>`;
        tbody.insertAdjacentHTML('beforeend', html);
      });
    });
  })();
</script>
