{{--
    Cards select bridge.

    Makes the per-card `.je-card-checkbox` inputs and flat-grid `.je-flat-checkbox`
    inputs behave like the table's `input.form-check-input` for the shared bulk-action
    modals, without requiring changes to `_partials/checkbox-js` (which scopes to
    `closest('table')`).

    - Select-all (`checkbox.checkAll` and `.je-card-check-all`) is handled
      in `cards.blade.php`; the flat-grid `.je-flat-check-all` is handled in
      `journal-flat-grid.blade.php`.
    - Flat-grid selection is tracked by journal-entry ID (not by DOM), so it
      survives lazy-loaded rows: `window.__jeFlatSelected` is the authoritative
      set for flat-grid selection. This bridge merges that set with any checked
      checkboxes, so unloaded rows on the current page are still submitted.
    - Exposes `window.getJeCardSelectedIds()` for any script that needs the
      current selection.
    - On any element with `[data-bs-target="#batch-…"]` (bulk-action trigger),
      captures the currently-checked card IDs into a hidden input named
      `bulkids` inside the target form, so the existing modals submit them.
--}}
<script>
(function () {
    function flatTrackedIds() {
        if (!window.__jeFlatSelected || typeof window.__jeFlatSelected.forEach !== 'function') {
            return [];
        }
        var ids = [];
        window.__jeFlatSelected.forEach(function (id) { ids.push(String(id)); });
        return ids;
    }

    function selectedCardIds() {
        var cardIds = Array.from(
            document.querySelectorAll('.je-card .je-card-checkbox:checked')
        ).map(function (cb) { return cb.value; });
        var flatIds = Array.from(
            document.querySelectorAll('.je-flat-row .je-flat-checkbox:checked')
        ).map(function (cb) { return cb.value; });

        // Rows not yet rendered by the lazy-loader have no checkbox in the DOM,
        // so we must also include the IDs tracked on the client by the flat-grid
        // select-all handler. Without this, an unloaded row silently drops out of
        // the bulk selection even though the user "selected" it.
        flatIds = flatIds.concat(flatTrackedIds());

        return Array.from(new Set(cardIds.concat(flatIds)));
    }

    window.getJeCardSelectedIds = selectedCardIds;

    // Mirror checkbox changes to a stable data attribute so external
    // scripts / modals can inspect the current selection synchronously.
    function syncSelectionMirror() {
        var ids = selectedCardIds();
        document.documentElement.dataset.jeCardSelection = ids.join(',');
    }

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('je-card-checkbox')
            || e.target.classList.contains('je-card-check-all')
            || e.target.classList.contains('je-flat-checkbox')
            || e.target.classList.contains('je-flat-check-all')) {
            syncSelectionMirror();
        }
    });

    // Keep the mirror fresh when lazy-loaded rows re-sync the flat-grid selection.
    document.addEventListener('je-flat-selection-changed', syncSelectionMirror);
    document.addEventListener('livewire:navigated', syncSelectionMirror);
    document.addEventListener('livewire:init', function () {
        if (window.Livewire && typeof window.Livewire.hook === 'function') {
            window.Livewire.hook('morph.updated', syncSelectionMirror);
        }
    });

    // Write the current selection into a bulk-action modal's hidden
    // `bulkids` input and its visible `<span class="idLength">` count.
    // The bulk-action component's own `show.bs.modal` handler
    // only queries `#entitybody`, so it misses the flat grid
    // (`#entitybody-flat`) — the modal would show "0 items" even with a
    // selection, and could overwrite `bulkids` with an empty list.
    // This helper is the single source of truth for JE pages.
    function writeSelectionIntoModal(modal) {
        var ids = selectedCardIds();
        var form = modal.querySelector('form');
        if (form) {
            var hidden = form.querySelector('input[name="bulkids"]')
                || modal.querySelector('input[name="bulkids"]');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'bulkids';
                form.appendChild(hidden);
            }
            hidden.value = ids.join(',');
        }
        var count = modal.querySelector('.idLength');
        if (count) {
            count.textContent = String(ids.length);
        }
        return ids;
    }

    // Intercept bulk-action modal triggers before Bootstrap shows them.
    // Any element carrying `data-bs-target="#<bulkModalId>"` inside a page
    // that also renders `.je-card` or `.je-flat-row` gets the selection written
    // into the hidden `bulkids` input of the modal's form.
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-bs-target]');
        if (!trigger) return;
        if (!document.querySelector('.je-card') && !document.querySelector('.je-flat-row')) return;

        var targetSel = trigger.getAttribute('data-bs-target');
        if (!targetSel || targetSel.indexOf('#batch') !== 0) return;

        var modal = document.querySelector(targetSel);
        if (!modal) return;

        // Always sync — even with zero selection — so a previous page's
        // `bulkids`/count cannot leak into this modal.
        writeSelectionIntoModal(modal);
    }, true); // capture phase, runs before Bootstrap's own listener

    // `show.bs.modal` fires after Bootstrap opens the modal; refresh the
    // count and `bulkids` there too so the displayed "N items" matches the
    // (possibly lazy-loaded) selection at show time. This runs in the
    // capture phase so it is not clobbered by the component's legacy
    // `#entitybody`-only handler when that handler is also bound.
    document.addEventListener('show.bs.modal', function (e) {
        var modal = e.target;
        if (!modal || !modal.id || modal.id.indexOf('batch-') !== 0) return;
        if (modal.id === 'batch-delete') return; // handled by _partials.modals.batch-delete-js
        if (!document.querySelector('.je-card') && !document.querySelector('.je-flat-row')) return;
        writeSelectionIntoModal(modal);
    }, true);
})();
</script>
