{{--
    Flat-grid select bridge for JE summary pages.

    Flat-grid selection is tracked by journal-entry ID in
    `window.__jeFlatSelected` (survives lazy-loaded rows). This bridge writes
    the current selection into bulk-action modals so existing batch actions work.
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

    function selectedIds() {
        var domIds = Array.from(
            document.querySelectorAll('.je-flat-row .je-flat-checkbox:checked')
        ).map(function (cb) { return String(cb.value); });
        return Array.from(new Set(domIds.concat(flatTrackedIds())));
    }

    window.getJeCardSelectedIds = selectedIds;

    function syncSelectionMirror() {
        document.documentElement.dataset.jeCardSelection = selectedIds().join(',');
    }

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('je-flat-checkbox')
            || e.target.classList.contains('je-flat-check-all')) {
            syncSelectionMirror();
        }
    });

    document.addEventListener('je-flat-selection-changed', syncSelectionMirror);
    document.addEventListener('livewire:navigated', syncSelectionMirror);
    document.addEventListener('livewire:init', function () {
        if (window.Livewire && typeof window.Livewire.hook === 'function') {
            window.Livewire.hook('morph.updated', syncSelectionMirror);
        }
    });

    function writeSelectionIntoModal(modal) {
        var ids = selectedIds();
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

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-bs-target]');
        if (!trigger) return;
        if (!document.querySelector('.je-flat-row')) return;

        var targetSel = trigger.getAttribute('data-bs-target');
        if (!targetSel || targetSel.indexOf('#batch') !== 0) return;

        var modal = document.querySelector(targetSel);
        if (!modal) return;

        writeSelectionIntoModal(modal);
    }, true);

    document.addEventListener('show.bs.modal', function (e) {
        var modal = e.target;
        if (!modal || !modal.id || modal.id.indexOf('batch-') !== 0) return;
        if (modal.id === 'batch-delete') return;
        if (!document.querySelector('.je-flat-row')) return;
        writeSelectionIntoModal(modal);
    }, true);
})();
</script>