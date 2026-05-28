<div>
  <div class="card border-0 shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Linked Bank Reconciliation Entries</h4>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th class="dtheader">#</th>
              <th class="dtheader">JEID</th>
              <th class="dtheader">Date</th>
              <th class="dtheader">Description</th>
              <th class="dtheader">Debit Amount</th>
              <th class="dtheader">Credit Amount</th>
              <th class="dtheader">Status</th>
              <th class="dtheader">Bank Recon ID</th>
            </tr>
          </thead>
          <tbody id="reference-entitybody">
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
                <!-- Bank Recon ID -->
                <td>
                  @if($entry->journable?->bankRecon)
                    <a href="{{ route('portal.bank-recons.show', encrypt($entry->journable->bankRecon->code)) }}">
                      {{ $entry->journable->bankRecon->code }}
                    </a>
                  @else
                    <span class="text-muted">-</span>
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
                <td colspan="8" class="text-center text-muted py-4">
                  <i class="ti ti-inbox icon me-2"></i> No journal entries found.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
