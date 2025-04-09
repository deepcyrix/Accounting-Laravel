@if (in_array($module->currentStatus()?->name, ['Sent to client', 'Partially collected']) || $module->debitNotes->count() > 0)
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <div class="mt-1">
          <div class="form-label">Apply Debit Note</div>
        </div>
        @if (in_array($module->currentStatus()?->name, ['Sent to client', 'Partially collected']))
          <a href="{{ route('portal.debit-notes.create', encrypt($module->code)) }}" class="btn btn-outline-primary">
            <span id="button-text">
              <i class="ti ti-note icon"></i>
              Create and Apply Debit Note
            </span>
            <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
          </a>
        @endif
      </div>
      @if ($module->debitNotes->count() > 0)
        <div class="text-center my-3">
          <div class="form-label mt-1 mb-0">Debit Notes:</div>
          <div class="d-grid gap-2">
            @foreach ($module->debitNotes as $debit_note)
              <span>
                <a
                  href="{{ route('portal.debit-notes.show', ['invoice' => encrypt($module->code), 'debit_note' => encrypt($debit_note->code)]) }}"
                  target="_blank">
                  <i class="ti {{ $debit_note->amount_type == 'decrease' ? 'ti-trending-down' : 'ti-trending-up' }} {{ $debit_note->amount_type == 'decrease' ? 'text-danger' : 'text-success' }} me-1"></i>
                  {{ $debit_note->code }}
                </a>
                @php
                  switch ($debit_note->currentStatus()->name) {
                    case 'Draft':
                      $color = 'muted';
                      $badge_text = 'Draft';
                      break;
                    case 'For Approval':
                      $color = 'primary';
                      $badge_text = 'For Approval';
                      break;
                    case 'Approve':
                      $color = 'green';
                      $badge_text = 'Approved';
                      break;
                    default:
                      $color = 'muted';
                      $badge_text = 'Draft';
                  }
                @endphp
                <span class="badge badge-pill badge-outline text-{{ $color }} text-capitalize fw-normal fs-6">
                  {{ $badge_text }}
                </span>
              </span>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </div>
</div>
@endif

@push('scripts')
@endpush
