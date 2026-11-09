@php
    $statusBadgeClass = function (?string $status) {
        return match ($status) {
            'Draft'       => 'text-muted',
            'For Review'  => 'text-primary',
            'For Posting' => 'text-yellow',
            'Posted'      => 'text-green',
            default       => 'text-info',
        };
    };
@endphp

<div id="entitybody" class="je-cards-container">

  {{-- ==========================================================
       Select-all toolbar (per-card checkboxes live inside each card)
       ========================================================== --}}
  <div class="d-flex align-items-center justify-content-between mb-3 px-1">
    <label class="d-flex align-items-center mb-0">
      <input class="form-check-input align-middle me-2 my-0 je-card-check-all" type="checkbox" aria-label="Select all records">
      <span class="text-muted small">Select all on this page</span>
    </label>
    <div class="text-muted small">
      Showing <strong>{{ $journals->firstItem() ?? 0 }}</strong> to <strong>{{ $journals->lastItem() ?? 0 }}</strong>
      of <strong>{{ $journals->total() }}</strong> entries
    </div>
  </div>

  @forelse ($journals as $journal)
    @php
        $basename = $journal->journable_type ? class_basename($journal->journable_type) : null;
        $moduleLabel = $journal->document_type ?? ($basename ? \Illuminate\Support\Str::headline($basename) : 'Manual Journal');
        $statusName  = $journal->latestStatus->name ?? null;
    @endphp

    <div class="je-card mb-3 border rounded shadow-sm"
         data-je-id="{{ $journal->id }}"
         data-je-totals-debit="{{ (float) $journal->debit_amount }}"
         data-je-totals-credit="{{ (float) $journal->credit_amount }}">

      {{-- =====================================================
           Header strip
           ===================================================== --}}
      <div class="je-card-header d-flex flex-wrap align-items-center gap-3 px-3 py-2 rounded-top"
           style="background-color:#f8f9fa;">
        <input class="form-check-input align-middle my-0 je-card-checkbox"
               type="checkbox"
               aria-label="Select entry {{ $journal->code }}"
               value="{{ $journal->id }}">

        <a href="{{ route('portal.journal-entry-summaries.show', array_filter([
                'journal_entry' => encrypt($journal->id),
                'model'         => $journal->journable ? encrypt($journal->journable_type) : null,
                'id'            => $journal->journable ? encrypt($journal->journable->code) : null,
              ])) }}"
           target="_blank"
           class="text-primary fw-bold text-decoration-none">
          {{ $journal->code }}
        </a>

        <span class="badge badge-outline text-info">{{ $moduleLabel }}</span>

        @if ($statusName)
          <span class="badge badge-outline {{ $statusBadgeClass($statusName) }} text-capitalize fw-normal fs-7">
            {{ $statusName }}
          </span>
        @else
          <span class="badge badge-outline text-muted fw-normal fs-7">No Status</span>
        @endif

        <div class="ms-auto d-flex gap-3 small">
          <span>
            <span class="text-muted">Dr</span>
            <strong id="je-debit-{{ $journal->id }}">{{ number_format($journal->debit_amount, 2) }}</strong>
          </span>
          <span>
            <span class="text-muted">Cr</span>
            <strong id="je-credit-{{ $journal->id }}">{{ number_format($journal->credit_amount, 2) }}</strong>
          </span>
        </div>
      </div>

      @livewire('core.journal-entry.table.journal-entry-card-fields', [
          'journalEntryId' => $journal->id,
          'moduleLabel' => $moduleLabel,
          'archived' => $isArchive ?? false,
      ], key('je-card-fields-' . $journal->id))

      {{-- =====================================================
           Line items (lazy-loaded per card)
           ===================================================== --}}
      <div class="je-card-lines border-top"
           data-je-breakdown-container="{{ $journal->id }}">
        @livewire('core.journal-entry.table.journal-breakdown', [
            'journalEntryId' => $journal->id,
        ], key('je-breakdown-' . $journal->id))
      </div>
    </div>
  @empty
    <div class="text-center text-muted py-5">
      <i class="ti ti-inbox icon me-2" style="font-size: 2rem;"></i>
      <br>
      <span>No journal entries found.</span>
    </div>
  @endforelse

  {{-- ==========================================================
       Pagination
       ========================================================== --}}
  <div class="mt-4 px-1">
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

@push('scripts')
<script>
  (function () {
    // ==========================================================
    // Card highlight when selected
    // ==========================================================
    function syncCardHighlight(card) {
      if (!card) return;
      var box = card.querySelector('.je-card-checkbox');
      if (!box) return;
      card.classList.toggle('selected', box.checked);
    }

    // ==========================================================
    // Select-all scoping: cards are not tables, so we bypass
    // _partials/checkbox-js `closest('table')` behavior.
    // ==========================================================
    document.addEventListener('change', function (e) {
      if (e.target.classList.contains('je-card-check-all')) {
        var checked = e.target.checked;
        document.querySelectorAll('.je-card .je-card-checkbox').forEach(function (cb) {
          cb.checked = checked;
          syncCardHighlight(cb.closest('.je-card'));
        });
      } else if (e.target.classList.contains('je-card-checkbox')) {
        syncCardHighlight(e.target.closest('.je-card'));
      }
    });

    // ==========================================================
    // Lazy-load each card's breakdown when it enters the viewport
    // ==========================================================
    function dispatchLoadBreakdown(id) {
      if (typeof Livewire === 'undefined') {
        console.error('Livewire is not loaded.');
        return;
      }
      if (typeof Livewire.dispatch === 'function') {
        Livewire.dispatch('loadBreakdown.' + id, [id]);
      } else {
        window.livewire.emit('loadBreakdown.' + id, id);
      }
    }

    function initObservers() {
      var containers = document.querySelectorAll('[data-je-breakdown-container]');
      if (!containers.length) return;

      if (!('IntersectionObserver' in window)) {
        // Fallback: load everything immediately
        containers.forEach(function (el) {
          if (el.dataset.loaded === '1') return;
          el.dataset.loaded = '1';
          dispatchLoadBreakdown(el.dataset.jeBreakdownContainer);
        });
        return;
      }

      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          if (el.dataset.loaded === '1') {
            observer.unobserve(el);
            return;
          }
          el.dataset.loaded = '1';
          dispatchLoadBreakdown(el.dataset.jeBreakdownContainer);
          observer.unobserve(el);
        });
      }, { rootMargin: '200px' });

      containers.forEach(function (el) { observer.observe(el); });
    }

    // ==========================================================
    // Refresh card header totals when a breakdown finishes editing
    // ==========================================================
    document.addEventListener('DOMContentLoaded', function () {
      initObservers();
    });

    // Livewire v3 event — emitted by JournalBreakdown after inline save
    document.addEventListener('livewire:init', function () {
      if (!window.Livewire || !window.Livewire.on) return;

      // Best-effort: catch jeUpdated.{id} by pattern using a wildcard is
      // not native; instead rely on breakdown emitting a named wrapper.
      // The breakdown will dispatch both `jeUpdated.{id}` (for future
      // scoped handlers) and a generic `je-totals-updated` with payload.
      window.Livewire.on('je-totals-updated', function (payload) {
        if (!payload || !payload.journalEntryId) return;
        var id = payload.journalEntryId;
        var debitEl  = document.getElementById('je-debit-'  + id);
        var creditEl = document.getElementById('je-credit-' + id);
        var card     = document.querySelector('.je-card[data-je-id="' + id + '"]');
        if (card) {
          card.dataset.jeTotalsDebit  = payload.debit;
          card.dataset.jeTotalsCredit = payload.credit;
        }
        if (debitEl && typeof payload.debit === 'number') {
          debitEl.textContent = formatMoney(payload.debit);
        }
        if (creditEl && typeof payload.credit === 'number') {
          creditEl.textContent = formatMoney(payload.credit);
        }
      });
    });

    // Livewire v2 fallback
    if (window.livewire && typeof window.livewire.on === 'function') {
      window.livewire.on('je-totals-updated', function (payload) {
        if (!payload || !payload.journalEntryId) return;
        var id = payload.journalEntryId;
        var debitEl  = document.getElementById('je-debit-'  + id);
        var creditEl = document.getElementById('je-credit-' + id);
        if (debitEl && typeof payload.debit === 'number') {
          debitEl.textContent = formatMoney(payload.debit);
        }
        if (creditEl && typeof payload.credit === 'number') {
          creditEl.textContent = formatMoney(payload.credit);
        }
      });
    }

    function formatMoney(n) {
      return Number(n).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    }
  })();
</script>
@endpush

@push('page-styles')
<style>
  .je-card { background: #fff; transition: box-shadow .15s ease, border-color .15s ease; }
  .je-card.selected { border-color: #0d6efd; box-shadow: 0 0 0 1px rgba(13,110,253,.35); }
  .je-card-header { gap: .75rem; }
  .je-card .form-check-input { cursor: pointer; }
  .je-card-fields .small { font-size: .75rem; line-height: 1.2; }
</style>
@endpush
