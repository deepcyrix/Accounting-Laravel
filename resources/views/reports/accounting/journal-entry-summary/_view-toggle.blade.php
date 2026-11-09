<div class="je-view-toggle d-flex align-items-center gap-2 mb-3" data-je-view-toggle>
    <span class="text-muted small me-1">View:</span>
    <div class="btn-group btn-group-sm" role="group" aria-label="Journal entry view">
        <button type="button" class="btn btn-outline-primary je-view-btn" data-je-view="cards">Cards</button>
        <button type="button" class="btn btn-outline-primary je-view-btn" data-je-view="flat">Flat Grid</button>
    </div>
</div>

<script>
    (function () {
        var STORAGE_KEY = 'je-view-preference';
        var DEFAULT_VIEW = 'flat';

        function getPreference() {
            try {
                return localStorage.getItem(STORAGE_KEY) || DEFAULT_VIEW;
            } catch (e) {
                return DEFAULT_VIEW;
            }
        }

        function setPreference(view) {
            try {
                localStorage.setItem(STORAGE_KEY, view);
            } catch (e) {
                // localStorage may be unavailable in private browsing.
            }
        }

        function applyView(view, persist) {
            var isFlat = view === 'flat';

            document.querySelectorAll('[data-je-view="cards"]').forEach(function (btn) {
                btn.classList.toggle('active', !isFlat);
            });
            document.querySelectorAll('[data-je-view="flat"]').forEach(function (btn) {
                btn.classList.toggle('active', isFlat);
            });

            var cardsContainer = document.getElementById('entitybody');
            var flatContainer = document.getElementById('entitybody-flat');

            if (cardsContainer) {
                cardsContainer.style.display = isFlat ? 'none' : '';
            }
            if (flatContainer) {
                flatContainer.style.display = isFlat ? '' : 'none';
            }

            if (persist) {
                setPreference(view);
            }

            document.dispatchEvent(new CustomEvent('je-view-changed', {
                detail: { view: view }
            }));
        }

        function initToggle() {
            var preference = getPreference();
            if (preference !== 'cards' && preference !== 'flat') {
                preference = DEFAULT_VIEW;
            }
            applyView(preference, false);

            document.querySelectorAll('[data-je-view-toggle]').forEach(function (toggle) {
                if (toggle.dataset.jeViewToggleBound === '1') return;
                toggle.dataset.jeViewToggleBound = '1';

                toggle.addEventListener('click', function (e) {
                    var button = e.target.closest('[data-je-view]');
                    if (!button) return;
                    applyView(button.dataset.jeView, true);
                });
            });
        }

        document.addEventListener('DOMContentLoaded', initToggle);
        document.addEventListener('livewire:navigated', initToggle);
    })();
</script>
