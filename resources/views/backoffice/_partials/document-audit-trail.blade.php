@php
  // Reusable, single-save document audit trail for backoffice modules.
  // Module-specific data (statuses, checklists, description options) is passed in by the caller;
  // the defaults below are generic fallbacks for modules that don't supply their own.
  // Variables (all optional except $entity and $routePrefix):
  //   $entity              - the document model (provides organization, assignees, reviews, approvers, currentStatus)
  //   $routePrefix         - route prefix, e.g. 'portal.backoffice.payment-requests' (must expose `audit-trail.update`)
  //   $allowedStatuses     - statuses the document may move to (renders STATUS section; empty => read-only note)
  //   $auditChecklists     - ['review' => [...], 'activity' => [...], 'signatory' => [...], 'status' => '...']
  //   $checklistStatus     - label for the checklists (defaults to $auditChecklists['status'] or 'this status')
  //   $descriptionOptions  - activity description options (defaults to a generic list below; modules pass their own)
  //   $hideReviewTrail     - omit the DOCUMENT REVIEW TRAIL section (modules without review/assignee UI)
  //   $hideSignatoryTrail  - omit the DOCUMENT SIGNATORY TRAIL section (modules without signatory UI)
  $allowedStatuses = $allowedStatuses ?? [];
  $auditChecklists = $auditChecklists ?? [];
  $checklistStatus = $checklistStatus ?? ($auditChecklists['status'] ?? 'this status');
  $hideReviewTrail = $hideReviewTrail ?? false;
  $hideSignatoryTrail = $hideSignatoryTrail ?? false;

  $orgUsers = $entity->organization->users;

  $activities = \App\Models\Activity::where('subject_type', get_class($entity))
      ->where('subject_id', $entity->id)
      ->orderBy('created_at')
      ->get();

  $reviews = \App\Models\Core\Review::where('reviewable_type', get_class($entity))
      ->where('reviewable_id', $entity->id)
      ->orderBy('reviewed_at')
      ->get();

  $assigneeUserIds = \App\Models\Core\Assignee::where('assigneable_type', get_class($entity))
      ->where('assigneable_id', $entity->id)
      ->whereIn('type', ['reviewer', 'approver'])
      ->pluck('assignee_id');
  $assigneeUsers = $orgUsers->whereIn('id', $assigneeUserIds)->values();

  $signatories = $entity->approvers()
      ->with('creator')
      ->orderBy('type')
      ->orderBy('id')
      ->get();

  if (! isset($descriptionOptions)) {
      $descriptionOptions = $paymentRequestActivityOptions ?? null;
  }
  if ($descriptionOptions === null) {
      \Illuminate\Support\Facades\Log::warning('document-audit-trail: no descriptionOptions supplied; falling back to generic list. Pass BackofficeChecklist::descriptions().');
      $descriptionOptions = ['drafted', 'updated', 'deleted', 'restored'];
  }

  $signatoryTypeOptions = [
      'preparer' => 'Prepared By',
      'reviewer' => 'Reviewed By',
      'approver' => 'Approved By',
      'receiver' => 'Received By',
  ];

  $reviewChecklist = $auditChecklists['review'] ?? null;
  $activityFlowChecklist = $auditChecklists['activity_flow'] ?? $auditChecklists['activity'] ?? null;
  $activityOptionalChecklist = $auditChecklists['activity_optional'] ?? null;
  $signatoryChecklist = $auditChecklists['signatory'] ?? null;
@endphp

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title mb-0">DOCUMENT AUDIT TRAIL</h4>
    <span class="text-muted small">{{ ($hideReviewTrail && $hideSignatoryTrail) ? 'Edits are saved together — status and activity in one Save.' : 'Edits are saved together — status, assignees, history, activity and signatories in one Save.' }}</span>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route($routePrefix.'.audit-trail.update', encrypt($entity->code)) }}" data-audit-trail-form>
      @csrf
      @method('PUT')

      {{-- STATUS --}}
      <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>STATUS</strong>
        </div>
        @php
          $currentStatusName = method_exists($entity, 'userFacingStatus')
              ? $entity->userFacingStatus()?->name
              : $entity->currentStatus()?->name;
          $isTaxCertReceivable = $entity instanceof \App\Models\Inflows\Invoice && $currentStatusName === 'Fully collected' && ($entity->tax_code_id || $entity->ewt > 0);
        @endphp
        <p class="text-muted mb-3">Current:
          @if ($isTaxCertReceivable)
            <strong>Tax Certificate Receivable</strong>
            <span class="text-muted">[Fully Collected / is_tax_cert=yes]</span>
          @else
            <strong>{{ $currentStatusName ?? 'None' }}</strong>
          @endif
        </p>

        @if (empty($allowedStatuses))
          <div class="alert alert-info mb-0">
            No status is available to move to.
          </div>
        @else
          @php
              $auditStatusWarning = $auditStatusWarning ?? null;
          @endphp
          <div class="row align-items-end g-2">
            <div class="col-md-10">
              <label class="form-label small text-muted mb-1">Status</label>
              <select name="status" class="form-select" id="audit-trail-status-select" data-audit-status-select>
                @foreach ($allowedStatuses as $statusName)
                  <option value="{{ $statusName }}"
                    {{ $currentStatusName === $statusName ? 'selected' : '' }}>
                    {{ $statusName }}
                  </option>
                @endforeach
              </select>
              @if ($auditStatusWarning)
                <div class="text-danger small mt-2 d-none"
                     data-audit-status-warning
                     data-current-status="{{ $auditStatusWarning['currentStatus'] ?? '' }}"
                     data-from-statuses='@json($auditStatusWarning['fromStatuses'] ?? [])'
                     data-to-statuses='@json($auditStatusWarning['toStatuses'] ?? [])'
                     data-has-linked="{{ ! empty($auditStatusWarning['hasLinked']) ? '1' : '0' }}">
                  @if (! empty($auditStatusWarning['invoiceCode']))
                    Related {{ $auditStatusWarning['label'] ?? 'document' }} {{ $auditStatusWarning['invoiceCode'] }} should be deleted first before moving that status back.
                  @else
                    {{ $auditStatusWarning['message'] ?? '' }}
                  @endif
                </div>
              @endif
            </div>
          </div>
        @endif
      </div>

      <hr>

      {{-- REVIEW TRAIL --}}
      @unless($hideReviewTrail)
      <input type="hidden" name="review_trail_present" value="1">
      <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>DOCUMENT REVIEW TRAIL</strong>
        </div>

        @if ($reviewChecklist !== null)
          <div class="audit-trail-checklist mb-3" style="background:#eff6ff;border:1px solid #bfdbfe;border-left:4px solid #3b82f6;border-radius:6px;padding:10px 12px;color:#1e3a8a;" role="note">
            <div class="fw-bold mb-2">Checklist for <span data-checklist-status-span>{{ $checklistStatus }}</span></div>
            @if (empty($reviewChecklist))
              <div class="small">No review requirements yet.</div>
            @else
              <div class="row g-2">
                @foreach ($reviewChecklist as $item)
                  <div class="col-md-6" @if (isset($item['min_rank'])) data-audit-checklist-item data-min-rank="{{ $item['min_rank'] }}" @endif>
                    <label class="d-flex align-items-center gap-2 mb-0">
                      <input type="checkbox" class="form-check-input m-0" disabled @checked(! empty($item['checked']))>
                      <span>{{ $item['label'] }}</span>
                    </label>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>ASSIGNEE</strong>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-assignee" data-type="reviewer"><i class="ti ti-user-plus me-1"></i> Reviewer</button>
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-assignee" data-type="approver"><i class="ti ti-user-plus me-1"></i> Approver</button>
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

        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>TRAIL HISTORY</strong>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-history"><i class="ti ti-user-plus me-1"></i> New entry</button>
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
      </div>
      @endunless

      <hr>

      {{-- ACTIVITY TRAIL --}}
      <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>DOCUMENT ACTIVITY TRAIL</strong>
        </div>

        @foreach (['Status Flow' => $activityFlowChecklist, 'Optional System Descriptions' => $activityOptionalChecklist] as $groupLabel => $groupItems)
          @if ($groupItems !== null)
            <div class="audit-trail-checklist mb-3" style="background:#eff6ff;border:1px solid #bfdbfe;border-left:4px solid #3b82f6;border-radius:6px;padding:10px 12px;color:#1e3a8a;" role="note">
              <div class="fw-bold mb-2">{{ $groupLabel }} — Checklist for <span data-checklist-status-span>{{ $checklistStatus }}</span></div>
              @if (empty($groupItems))
                <div class="small">No activity requirements yet.</div>
              @else
                <div class="row g-2">
                  @foreach ($groupItems as $item)
                    <div class="col-md-6" @if (isset($item['min_rank'])) data-audit-checklist-item data-min-rank="{{ $item['min_rank'] }}" @endif>
                      <label class="d-flex align-items-center gap-2 mb-0">
                        <input type="checkbox" class="form-check-input m-0" disabled @checked(! empty($item['checked']))>
                        <span>{{ $item['label'] }}</span>
                      </label>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          @endif
        @endforeach

        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>ACTIVITY</strong>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-activity">
              <i class="ti ti-plus me-1"></i> New entry
            </button>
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
      </div>

      <hr>

      {{-- SIGNATORY TRAIL --}}
      @unless($hideSignatoryTrail)
      <div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>DOCUMENT SIGNATORY TRAIL</strong>
        </div>

        @if ($signatoryChecklist !== null)
          <div class="audit-trail-checklist mb-3" style="background:#eff6ff;border:1px solid #bfdbfe;border-left:4px solid #3b82f6;border-radius:6px;padding:10px 12px;color:#1e3a8a;" role="note">
            <div class="fw-bold mb-2">Checklist for <span data-checklist-status-span>{{ $checklistStatus }}</span></div>
            @if (empty($signatoryChecklist))
              <div class="small">No signatory requirements yet.</div>
            @else
              <div class="row g-2">
                @foreach ($signatoryChecklist as $item)
                  <div class="col-md-6" @if (isset($item['min_rank'])) data-audit-checklist-item data-min-rank="{{ $item['min_rank'] }}" @endif>
                    <label class="d-flex align-items-center gap-2 mb-0">
                      <input type="checkbox" class="form-check-input m-0" disabled @checked(! empty($item['checked']))>
                      <span>{{ $item['label'] }}</span>
                    </label>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>SIGNATORIES</strong>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary btn-add-signatory">
              <i class="ti ti-plus me-1"></i> New entry
            </button>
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
                      @foreach ($signatoryTypeOptions as $value => $label)
                        <option value="{{ $value }}" @selected($signatory->type === $value)>{{ $label }}</option>
                      @endforeach
                      @if ($signatory->type && ! array_key_exists($signatory->type, $signatoryTypeOptions))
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
      </div>
      @endunless

      <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    const ALL_USERS = @json($orgUsers->map(fn ($u) => ['value' => (string) $u->id, 'text' => $u->full_name])->values());
    const ASSIGNEE_USERS = @json($assigneeUsers->map(fn ($u) => ['value' => (string) $u->id, 'text' => $u->full_name])->values());
    const DESCRIPTION_OPTIONS = @json($descriptionOptions);
    const SIGNATORY_TYPE_OPTIONS = @json($signatoryTypeOptions);
    const STATUS_ORDER = @json(array_values($allowedStatuses));
    const DECISIONS = ['approved', 'reviewed', 'needs_revision', 'comment'];

    // All three checklists react to the selected status in the UI only:
    // items with a rank threshold above the selected status hide.
    // ("Current:" above always shows the true DB status.)
    const statusSelect = document.querySelector('[data-audit-status-select]');
    const statusWarning = document.querySelector('[data-audit-status-warning]');
    function updateStatusWarning() {
      if (! statusSelect || ! statusWarning) return;
      const current = statusWarning.dataset.currentStatus || '';
      const fromStatuses = JSON.parse(statusWarning.dataset.fromStatuses || '[]');
      const toStatuses = JSON.parse(statusWarning.dataset.toStatuses || '[]');
      const hasLinked = statusWarning.dataset.hasLinked === '1';
      const selected = statusSelect.value;
      const blocked = hasLinked && fromStatuses.includes(current) && toStatuses.includes(selected) && selected !== current;
      statusWarning.classList.toggle('d-none', ! blocked);
    }
    function updateChecklists() {
      if (! statusSelect) return;
      const rank = STATUS_ORDER.indexOf(statusSelect.value) + 1;
      document.querySelectorAll('[data-audit-checklist-item]').forEach(function (el) {
        const minRank = parseInt(el.dataset.minRank, 10) || 1;
        el.style.display = minRank <= rank ? '' : 'none';
      });
      document.querySelectorAll('[data-checklist-status-span]').forEach(function (el) {
        el.textContent = statusSelect.value;
      });
      updateStatusWarning();
    }
    if (statusSelect) {
      statusSelect.addEventListener('change', updateChecklists);
      updateChecklists();
    } else {
      updateStatusWarning();
    }

    function optionsHtml(list) {
      let html = '<option value="">Select an option</option>';
      list.forEach(u => { html += `<option value="${u.value}">${u.text}</option>`; });
      return html;
    }

    function textOptionsHtml(values) {
      let html = '<option value="">Select an option</option>';
      values.forEach(d => { html += `<option value="${d}">${d}</option>`; });
      return html;
    }

    // Remove-row: one delegated handler for every table in the card.
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.btn-remove-activity, .btn-remove-assignee, .btn-remove-signatory');
      if (btn) {
        btn.closest('tr').remove();
      }
    });

    document.querySelectorAll('.btn-add-assignee').forEach(btn => {
      btn.addEventListener('click', function () {
        const type = this.dataset.type;
        const label = type === 'reviewer' ? 'Reviewer' : 'Approver';
        const tbody = document.querySelector(`tbody[data-assignee-rows="${type}"]`);
        if (! tbody) return;
        tbody.querySelectorAll(`tr[data-empty-row="${type}"]`).forEach(r => r.remove());
        const html = `
          <tr>
            <td><span class="badge bg-blue-lt text-blue">${label}</span></td>
            <td>
              <input type="hidden" name="${type}_assignee_id[]" value="">
              <select name="${type}[]" class="form-select form-select-sm">${optionsHtml(ALL_USERS)}</select>
            </td>
            <td><input type="datetime-local" name="${type}_notified_on[]" class="form-control form-control-sm"></td>
            <td class="text-end">
              <button type="button" class="btn btn-sm btn-outline-danger btn-remove-assignee"><i class="ti ti-trash"></i></button>
            </td>
          </tr>`;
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
        if (! tbody) return;
        const emptyRow = tbody.querySelector('tr[data-empty-history]');
        if (emptyRow) emptyRow.remove();
        let decisions = '';
        DECISIONS.forEach(d => { decisions += `<option value="${d}">${d.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase())}</option>`; });
        const html = `
          <tr>
            <td>
              <input type="hidden" name="history_id[]" value="">
              <select name="history_reviewer[]" class="form-select form-select-sm">${optionsHtml(ASSIGNEE_USERS)}</select>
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

    document.querySelectorAll('.btn-add-activity').forEach(btn => {
      btn.addEventListener('click', function () {
        const tbody = document.querySelector('tbody[data-activity-rows]');
        if (! tbody) return;
        const emptyRow = tbody.querySelector('tr[data-empty-activity]');
        if (emptyRow) emptyRow.remove();
        const html = `
          <tr>
            <td>
              <input type="hidden" name="activity_id[]" value="">
              <input type="datetime-local" name="activity_created_at[]" class="form-control form-control-sm" value="">
            </td>
            <td>
              <select name="activity_causer_id[]" class="form-select form-select-sm">${optionsHtml(ALL_USERS)}</select>
            </td>
            <td>
              <select name="activity_description[]" class="form-select form-select-sm">${textOptionsHtml(DESCRIPTION_OPTIONS)}</select>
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

    document.querySelectorAll('.btn-add-signatory').forEach(btn => {
      btn.addEventListener('click', function () {
        const tbody = document.querySelector('tbody[data-signatory-rows]');
        if (! tbody) return;
        const emptyRow = tbody.querySelector('tr[data-empty-signatory]');
        if (emptyRow) emptyRow.remove();
        let typeOptions = '<option value="">Select an option</option>';
        Object.entries(SIGNATORY_TYPE_OPTIONS).forEach(([value, label]) => {
          typeOptions += `<option value="${value}">${label}</option>`;
        });
        const html = `
          <tr>
            <td>
              <input type="hidden" name="signatory_id[]" value="">
              <select name="signatory_type[]" class="form-select form-select-sm">${typeOptions}</select>
            </td>
            <td>
              <select name="signatory_user_id[]" class="form-select form-select-sm">${optionsHtml(ALL_USERS)}</select>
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
