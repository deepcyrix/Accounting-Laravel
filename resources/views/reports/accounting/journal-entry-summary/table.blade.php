<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table table-hover align-middle">
      <thead>
        <tr>
          <th class="dtheader">
            <div class="d-flex align-items-center">
              <input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">
              Code / Reference
            </div>
          </th>
          <th class="dtheader">Posting Date</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">Description</th>
          <th class="dtheader text-end">Debit Amount</th>
          <th class="dtheader text-end">Credit Amount</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Source Module</th>
          <th class="dtheader">Bank Recon ID</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse($journals as $journal)
          @php $accordionId = 'accordion-journal-' . $loop->index. '-'. $journal->code; @endphp
          <tr
            {{-- class="cursor-pointer" onclick="window.location.href='{{ route('portal.journal-entry-summaries.show', encrypt($journal->id)) }}'" style="cursor: pointer;" --}}
            >

            <!-- Code / Reference -->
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
                <a
                  href="{{ route('portal.journal-entry-summaries.show', array_filter([
                    'journal_entry' => encrypt($journal->id),
                    'model' => $journal->journable ? encrypt($journal->journable_type) : null,
                    'id' => $journal->journable ? encrypt($journal->journable->code) : null
                  ])) }}"
                  target="_blank"
                  class="text-primary fw-bold"
                >
                  {{ $journal->code }}
                </a>
              </div>
            </td>

            <!-- Date -->
            <td>
              <span class="text-muted">{{ $journal->journal_date->format('M d, Y') }}</span>
            </td>

            <!-- Project -->
            <td>{{ $journal->project?->name }}</td>

            <!-- Description -->
            <td class="text-wrap text-break" style="max-width: 350px;">
              <span class="text-muted">{{ Str::limit($journal->description, 100) }}</span>
            </td>
            <!-- Total Debit -->
            <td class="text-end">
              <span class="font-semibold">
                {{ number_format($journal->debit_amount, 2) }}
              </span>
            </td>
            <!-- Total Credit -->
            <td class="text-end">
              <span class="font-semibold">
                {{ number_format($journal->credit_amount, 2) }}
              </span>
            </td>
            <!-- Status -->
            <td>
              {{-- @if ($journal->debit_amount == $journal->credit_amount)
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-7">
                  <i class="ti ti-circle-check me-1"></i> Balanced
                </span>
              @else
                <span class="badge badge-outline text-red text-capitalize fw-normal fs-7">
                  <i class="ti ti-circle-x me-1"></i> Unbalanced
                </span>
              @endif --}}

              @if ($journal->latestStatus)
                @switch($journal->latestStatus->name)
                  @case('Draft')
                    <span class="badge badge-outline text-muted text-capitalize fw-normal fs-7">Draft</span>
                    @break
                  @case('For Review')
                    <span class="badge badge-outline text-primary text-capitalize fw-normal fs-7">For Review</span>
                    @break
                  @case('For Posting')
                    <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-7">For Posting</span>
                    @break
                  @case('Posted')
                    <span class="badge badge-outline text-green text-capitalize fw-normal fs-7">Posted</span>
                    @break
                  @default
                    <span class="badge badge-outline text-info text-capitalize fw-normal fs-7">{{ $journal->latestStatus->name }}</span>
                @endswitch
              @else
                <span class="badge badge-outline text-muted text-capitalize fw-normal fs-7">No Status</span>
              @endif
            </td>
            <!-- Source Module -->
            <td>
              @if ($journal->journable)
                <span class="badge badge-outline text-info">
                  {{-- {{ class_basename($journal->journable_type) }} --}}
                  {{ $journal->document_type }}
                </span>
              @else
                <span class="badge badge-outline text-muted">Manual Journal</span>
              @endif
            </td>

            <!-- Bank Recon ID -->
            <td>
              @if($journal->bank_recons->isNotEmpty())
                <div class="d-flex gap-1 flex-wrap">
                  @foreach($journal->bank_recons as $recon)
                    <span class="badge badge-outline text-info" title="{{ $recon->code }}">
                      {{ $recon->code }}
                    </span>
                  @endforeach
                </div>
              @else
                <span class="text-muted small">—</span>
              @endif
            </td>
          </tr>

          <!-- Journal Entry Breakdown Accordion Row -->
          <tr>
            <tr class="collapse accordion-table" id="{{ $accordionId }}">
              <td colspan="10">
                @livewire('core.journal-entry.table.journal-breakdown', [
                  'journalEntryId' => $journal->id
                ], key('je-breakdown-' . $journal->id))
              </td>
            </tr>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="text-center text-muted py-5">
              <i class="ti ti-inbox icon me-2" style="font-size: 2rem;"></i>
              <br>
              <span>No journal entries found.</span>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-4 px-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-muted small">
          Showing <strong>{{ $journals->firstItem() ?? 0 }}</strong> to <strong>{{ $journals->lastItem() ?? 0 }}</strong>
          of <strong>{{ $journals->total() }}</strong> entries
        </div>
        <div>
          {!! $journals->appends(request()->input())->render() !!}
        </div>
      </div>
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
