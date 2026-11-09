@php
    // IDs of every journal entry on the current pagination page — used by the
    // "Select all on this page" handler so lazy-loaded rows are included in
    // the selection even before their checkbox exists in the DOM.
    $pageJournalIds = collect($journals->items())->pluck('id')->values()->all();
@endphp
<div id="entitybody-flat" class="je-flat-container"
     data-je-page-ids="{{ json_encode($pageJournalIds) }}">
  <div class="d-flex align-items-center justify-content-between mb-3 px-1">
    <label class="d-flex align-items-center mb-0">
      <input class="form-check-input align-middle me-2 my-0 je-flat-check-all" type="checkbox" aria-label="Select all records">
      <span class="text-muted small">Select all on this page</span>
    </label>
    <div class="text-muted small">
      Showing <strong>{{ $journals->firstItem() ?? 0 }}</strong> to <strong>{{ $journals->lastItem() ?? 0 }}</strong>
      of <strong>{{ $journals->total() }}</strong> entries
    </div>
  </div>

  <div class="table-responsive table-scroll je-flat-wrapper">
    <table class="table card-table table-vcenter text-nowrap datatable je-flat-table" data-model="journal-entry-flat">
      <thead>
        <tr>
          <th class="dtheader je-sticky-1"><span class="sr-only">Select</span></th>
          <th class="dtheader je-sticky-2">Code</th>
          <th class="dtheader">Account</th>
          <th class="dtheader text-end">Debit</th>
          <th class="dtheader text-end">Credit</th>
          <th class="dtheader">Counterparty</th>
          <th class="dtheader">Posting Date</th>
          <th class="dtheader">Tax Date</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">Description</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Supporting Doc</th>
          <th class="dtheader">VAT Qtr</th>
          <th class="dtheader">ITR Qtr</th>
          <th class="dtheader">EWT Qtr</th>
          <th class="dtheader">Receipt Date</th>
          <th class="dtheader">VAT Category</th>
          <th class="dtheader">Deductibility</th>
          <th class="dtheader">Expense Type</th>
          <th class="dtheader">Government Number</th>
          <th class="dtheader je-sticky-23">Actions</th>
        </tr>
      </thead>

      @forelse ($journals as $journal)
        @livewire('core.journal-entry.table.journal-flat-row', [
            'journalEntryId' => $journal->id,
            'archived' => $isArchive ?? false,
        ], key('je-flat-row-' . $journal->id))
      @empty
        <tbody>
          <tr>
            <td colspan="21" class="text-center text-muted py-5">
              <i class="ti ti-inbox-off me-2"></i>
              <span>No journal entries found.</span>
            </td>
          </tr>
        </tbody>
      @endforelse
    </table>
  </div>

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
    // Flat-grid selection tracking.
    //
    // The grid lazily renders each JE row via a Livewire component, so a
    // row's `.je-flat-checkbox` may not exist yet (row never entered the
    // viewport). Selection is therefore tracked by ID in
    // `window.__jeFlatSelected`, and any checkbox that renders later is
    // synced from this set.
    //
    // "Select all on this page" ALSO force-loads every unloaded row on the
    // page so the user gets an immediate visual confirmation and the
    // checkbox inputs exist for submission. The Set alone is enough for the
    // bridge, but force-loading keeps the UI honest.
    // ==========================================================
    window.__jeFlatSelected = window.__jeFlatSelected || new Set();

    function flatPageIds() {
      var el = document.getElementById('entitybody-flat');
      if (!el) return [];
      try { return JSON.parse(el.dataset.jePageIds || '[]'); } catch (e) { return []; }
    }

    function syncFlatCheckbox(cb) {
      if (!cb) return;
      cb.checked = window.__jeFlatSelected.has(String(cb.value));
    }

    function syncFlatHeaderState() {
      var all = document.querySelector('.je-flat-check-all');
      var ids = flatPageIds();
      if (!all || !ids.length) return;
      var selectedCount = ids.filter(function (id) {
        return window.__jeFlatSelected.has(String(id));
      }).length;
      all.checked = selectedCount === ids.length;
      all.indeterminate = selectedCount > 0 && selectedCount < ids.length;
    }

    function syncAllFlatCheckboxes() {
      document.querySelectorAll('.je-flat-row .je-flat-checkbox').forEach(syncFlatCheckbox);
      syncFlatHeaderState();
    }

    window.__jeFlatSyncAll = syncAllFlatCheckboxes;

    function pruneFlatSelection() {
      var ids = new Set(flatPageIds().map(String));
      if (!ids.size) return;
      Array.from(window.__jeFlatSelected).forEach(function (id) {
        if (!ids.has(String(id))) window.__jeFlatSelected.delete(id);
      });
    }

    function dispatchLoadFlatRow(id) {
      if (typeof Livewire === 'undefined') {
        console.error('Livewire is not loaded.');
        return;
      }
      if (typeof Livewire.dispatch === 'function') {
        Livewire.dispatch('loadFlatRow.' + id, [id]);
      } else {
        window.livewire.emit('loadFlatRow.' + id, id);
      }
    }

    function forceLoadAllFlatRows() {
      document.querySelectorAll('[data-je-flat-row]').forEach(function (el) {
        if (el.dataset.loaded === '1') return;
        el.dataset.loaded = '1';
        dispatchLoadFlatRow(el.dataset.jeFlatRow);
      });
    }

    function initFlatObservers() {
      var rows = document.querySelectorAll('[data-je-flat-row]');
      if (!rows.length) return;

      if (!('IntersectionObserver' in window)) {
        forceLoadAllFlatRows();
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
          dispatchLoadFlatRow(el.dataset.jeFlatRow);
          observer.unobserve(el);
        });
      }, { rootMargin: '200px' });

      rows.forEach(function (el) { observer.observe(el); });
    }

    document.addEventListener('DOMContentLoaded', function () {
      pruneFlatSelection();
      initFlatObservers();
      syncAllFlatCheckboxes();
    });

    document.addEventListener('livewire:navigated', function () {
      pruneFlatSelection();
      syncAllFlatCheckboxes();
    });

    document.addEventListener('livewire:init', function () {
      var container = document.getElementById('entitybody-flat');
      if (container && window.MutationObserver) {
        new MutationObserver(syncAllFlatCheckboxes)
          .observe(container, { childList: true, subtree: true });
      }
      if (window.Livewire && typeof window.Livewire.hook === 'function') {
        window.Livewire.hook('morph.updated', syncAllFlatCheckboxes);
      }
      syncAllFlatCheckboxes();
    });

    document.addEventListener('change', function (e) {
      if (e.target.classList.contains('je-flat-check-all')) {
        var ids = flatPageIds();
        if (e.target.checked) {
          ids.forEach(function (id) { window.__jeFlatSelected.add(String(id)); });
          // Force-load every unloaded row so the selection is visible and
          // the checkbox inputs exist for the shared bulk-action bridge.
          forceLoadAllFlatRows();
        } else {
          ids.forEach(function (id) { window.__jeFlatSelected.delete(String(id)); });
        }
        syncAllFlatCheckboxes();
        document.dispatchEvent(new CustomEvent('je-flat-selection-changed'));
      } else if (e.target.classList.contains('je-flat-checkbox')) {
        var id = String(e.target.value);
        if (e.target.checked) window.__jeFlatSelected.add(id);
        else window.__jeFlatSelected.delete(id);
        syncFlatHeaderState();
        document.dispatchEvent(new CustomEvent('je-flat-selection-changed'));
      }
    });
  })();
</script>
@endpush
