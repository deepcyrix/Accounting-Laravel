<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table table-hover align-middle">
      <thead>
        <tr>
          <th class="dtheader">
            <div class="d-flex align-items-center">
              <input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">
              JEID
            </div>
          </th>
          <th class="dtheader">Posting Date</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">Description</th>
          <th class="dtheader text-end">Debit Amount</th>
          <th class="dtheader text-end">Credit Amount</th>
          <th class="dtheader text-center">Status</th>
          <th class="dtheader text-center">Action</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse($journals as $journal)
        @php $accordionId = 'accordion-journal-' . $loop->index. '-'. $journal->code; @endphp
        <tr>
          <!-- JEID -->
          <td>
            <div class="d-flex align-items-center">
              <button class="accordion-button collapsed p-0 me-2"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $accordionId }}"
                aria-expanded="false"
                data-item_id="{{ $journal->id }}"
                style="width: 1.25rem; height: 1.25rem;">
              </button>
              <input class="form-check-input align-middle me-3 my-0" type="checkbox" aria-label="Select row" value="{{ $journal->id }}">
              <a href="{{ route('portal.manual-journals.show', array_merge(['journal_entry' => $journal], request()->all())) }}" target="_blank">
                {{ $journal->code }}
              </a>
            </div>
          </td>
          <!-- Date -->
          <td>
            <span>{{ $journal->journal_date->format('F d, Y') }}</span>
          </td>
          <!-- Project -->
          <td>{{ $journal->project?->name }}</td>
          <!-- Description -->
          <td class="text-wrap text-break" style="max-width: 300px;">
            <span>{!! nl2br($journal->description) !!}</span>
          </td>
          <!-- Debit Amount -->
          <td class="text-end">
            <span class="font-semibold">{{ number_format($journal->debit_amount, 2) }}</span>
          </td>
          <!-- Credit Amount -->
          <td class="text-end">
            <span class="font-semibold">{{ number_format($journal->credit_amount, 2) }}</span>
          </td>
          <!-- Status -->
          <td class="text-center">
            @switch($journal->latestStatus->name)
              @case('Draft')
                <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('For Posting')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Posting</span>
                @break
              @case('Posted')
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Posted</span>
                @break
              @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <!-- Actions -->
          <td class="text-center">
            @if (!$journal->deleted_at)
              @canany(['update journal-entries', 'delete journal-entries'])
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  @can('update journal-entries')
                    <li>
                      <a class="dropdown-item text-decoration-none" 
                        href="{{ route('portal.manual-journals.edit', array_merge(['journal_entry' => $journal], request()->all())) }}"
                        >
                        <i class="ti ti-edit me-1"></i>Edit
                      </a>
                    </li>
                  @endcan
                  @can('delete journal-entries')
                    <li>
                      <a 
                        class="dropdown-item text-decoration-none delete-record" 
                        data-bs-toggle="modal" data-bs-target="#entity-delete"
                        data-url="{{ route('portal.manual-journals.destroy', array_merge(['journal_entry' => $journal], request()->all())) }}"
                        >
                        <i class="ti ti-trash me-1"></i>Delete
                      </a>
                    </li>
                  @endcan
                </ul>
              @endcanany
            @else
              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a 
                    class="dropdown-item text-decoration-none restore-record" 
                    data-bs-toggle="modal" 
                    data-bs-target="#entity-restore"
                    data-url="{{ route('portal.manual-journals.restore', array_merge(['journal_entry' => $journal], request()->all()) ) }}">
                    <i class="ti ti-repeat me-1"></i>Restore
                  </a>
                </li>
              </ul>
            @endif
          </td>
        </tr>
        <!-- Journal Entry Breakdown Accordion Row -->
        <tr>
          <tr class="collapse accordion-table" id="{{ $accordionId }}">
            <td colspan="9">
              @livewire('core.journal-entry.table.journal-breakdown', [
                'journalEntryId' => $journal->id
              ], key('je-breakdown-' . $journal->id))
            </td>
          </tr>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">
            <i class="ti ti-inbox icon me-2"></i> No journal entries found.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-3 px-2">
      {!! $journals->appends(request()->input())->render() !!}
    </div>
  </div>
</div>

@push('scripts')
<script>
  function handleLoadBreakdown(item_id) {
      if (typeof Livewire !== 'undefined') {
          Livewire.dispatch(`loadBreakdown.${item_id}`,  [item_id]);
      } else {
          console.error('Livewire is not loaded.');
      }
  }

  $('.accordion-table').on('show.bs.collapse', function (event) {
    // Find the button that triggered this accordion
    var button = $('button[data-bs-target="#' + $(this).attr('id') + '"]');

    // Get data attributes from the button
    var item_id = button.data('item_id');

    handleLoadBreakdown(item_id);

  });
</script>
@endpush
