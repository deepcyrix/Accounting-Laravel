<div class="table-responsive">
  <table class="table table-hover mb-0 align-middle">
    <thead class="table-light">
      <tr>
        <th class="dtheader">#</th>
        <th class="dtheader">
          <div class="d-flex align-items-center">
            <input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">
            JEID
          </div>
        </th>
        <th class="dtheader">Posting Date</th>
        <th class="dtheader">Description</th>
        <th class="dtheader"> Debit Amount</th>
        <th class="dtheader">Credit Amount</th>
        <th class="dtheader">Status</th>
        <th class="dtheader text-center">Action</th>
      </tr>
    </thead>
    <tbody id="entitybody">
      @forelse ($journalEntries as $entry)
      @php $accordionId = 'accordion-journal-' . $loop->index. '-'. $entry->code; @endphp
        <tr>
          <!-- # -->
          <td>
            {{ $loop->iteration }}
          </td>
          <!-- Journal Code -->
          <td>
            <div class="d-flex align-items-center">
              <button class="accordion-button collapsed p-0 me-2"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $accordionId }}"
                aria-expanded="false"
                data-item_id="{{ $entry->id }}"
                style="width: 1.25rem; height: 1.25rem;">
              </button>
              <input class="form-check-input align-middle me-3 my-0" type="checkbox" aria-label="Select row" value="{{ $entry->id }}">
              <a 
                href="{{ route('portal.journal-entries.show', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
                >
                {{ $entry->code }}
              </a>
            </div>
          </td>
          <!-- Date -->
          <td>
            {{ date('F d, Y', strtotime($entry->journal_date)) }}
          </td>
          <!-- Description --> 
          <td>
            {!!  nl2br($entry->description) !!}
          </td>
          <!-- Debit Amount --> 
          <td>
            {{ format2Dec($entry->debit_amount) }}
          </td>
          <!-- Credit Amount --> 
          <td>
            {{ format2Dec($entry->credit_amount) }}
          </td>
          <!-- Status -->
          <td>
            @switch($entry->latestStatus->name)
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
            @if (!$entry->deleted_at)
              @canany(['update journal-entries', 'delete journal-entries'])
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  @can('update journal-entries')
                    <li>
                      <a class="dropdown-item text-decoration-none" 
                        href="{{ route('portal.journal-entries.edit', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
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
                        data-url="{{ route('portal.journal-entries.destroy', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}">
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
                    data-url="{{ route('portal.journal-entries.restore', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}">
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
            <td colspan="10">
              @livewire('core.journal-entry.table.journal-breakdown', [
                'journalEntryId' => $entry->id
              ], key('je-breakdown-' . $entry->id))
            </td>
          </tr>
        </tr>
      @empty
        <tr>
          <td colspan="12">
            @include('_partials.empty-with-add')
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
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