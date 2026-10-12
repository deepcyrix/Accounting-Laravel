<div class="ss-field-wrap"
    data-name="{{ $name }}"
    data-value="{{ $text }}"
    data-selected="{{ $selectedId }}"
    data-disabled="{{ $disabled ? '1' : '0' }}"
    data-allow-create="{{ $allowCreate ? '1' : '0' }}"
    data-entity-label="{{ $entityLabel }}"
    data-min-chars="{{ (int) $minChars }}"
    x-data="{
        pid: '',
        term: '',
        linkedText: '',
        selectedId: null,
        disabled: false,
        allowCreate: false,
        entityLabel: 'record',
        minChars: 2,

        open: false,
        rows: [],
        hi: 0,
        seq: 0,

        portal() {
            return document.getElementById(this.pid);
        },

        normalize(value) {
            return (value || '').trim().replace(/\s+/g, ' ').toLowerCase();
        },

        init() {
            const d = this.$root.dataset;

            // Portal id is keyed on the field name, not the component id, so a
            // remount (new :key) reuses one element instead of orphaning it.
            this.pid = 'ss-portal-' + d.name;
            this.term = d.value || '';
            this.linkedText = (d.selected === '' || d.selected === undefined) ? '' : (d.value || '');
            this.selectedId = (d.selected === '' || d.selected === undefined) ? null : d.selected;
            this.disabled = d.disabled === '1';
            this.allowCreate = d.allowCreate === '1';
            this.entityLabel = d.entityLabel || 'record';
            this.minChars = parseInt(d.minChars || '2', 10);

            if (!document.getElementById(this.pid)) {
                const p = document.createElement('div');
                p.id = this.pid;
                p.style.cssText = 'position:absolute;z-index:99999;display:none;';
                document.body.appendChild(p);
            }

            window.addEventListener('scroll', () => { if (this.open) this.position(); }, true);
            window.addEventListener('resize', () => { if (this.open) this.position(); });

            document.addEventListener('click', (e) => {
                const portal = this.portal();
                if (this.open && !this.$root.contains(e.target) && portal && !portal.contains(e.target)) {
                    this.closeList();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.open) this.closeList();
            });

            // A creation fragment changed the selection server-side. Adopt it directly here
            // rather than waiting for a morph, since the value arrives via an event
            // after the fragment's own response has already been applied.
            this.$wire.$on('searchSelectCreated', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;

                if (!data || data.name !== this.$root.dataset.name) return;

                this.selectedId = data.id ?? null;
                this.term = data.text ?? '';
                this.linkedText = this.selectedId !== null ? this.term : '';
                this.closeList();
            });

            // A creation fragment can change the selection server-side; pick that up
            // without fighting the field while it is being typed into.
            this.$el.addEventListener('livewire:morph', () => {
                this.$nextTick(() => {
                    const d = this.$root.dataset;
                    const raw = d.selected;

                    this.selectedId = (raw === '' || raw === undefined) ? null : raw;
                    this.disabled = d.disabled === '1';

                    // A locked field must not keep an interactive list on screen.
                    if (this.disabled && this.open) {
                        this.open = false;
                        this.rows = [];
                        this.render();
                    }

                    // Adopt the server value unless the user is mid-typing here.
                    // A creation fragment finishing is not typing, so the field
                    // still syncs even though focus returned to it.
                    const input = this.$root.querySelector('input');
                    if (!input || document.activeElement !== input) {
                        this.term = d.value || '';
                    }

                    // Track what is linked so editing away from it re-offers create.
                    this.linkedText = this.selectedId !== null ? (d.value || '') : '';
                });
            });
        },

        destroy() {
            const portal = this.portal();
            if (portal) portal.remove();
        },

        async search() {
            if (this.disabled) return;

            const term = (this.term || '').trim();

            if (term.length < this.minChars) {
                this.closeList();
                return;
            }

            const ticket = ++this.seq;
            const found = await this.$wire.suggest(term);

            // A newer keystroke already superseded this request.
            if (ticket !== this.seq) return;

            // One exact match means the user is naming an existing record.
            const needle = this.normalize(term);
            const exact = (found || []).filter(r => this.normalize(r.text) === needle);

            if (exact.length === 1) {
                await this.applySelection(exact[0].id);
                return;
            }

            this.rows = (found || []).map(r => ({ action: 'pick', id: r.id, text: r.text }));

            // Offer create/unlink unless the text is exactly what is already linked.
            // Editing an existing row must still offer these, hence comparing the
            // typed text rather than testing whether a selection exists.
            const matchesLinked = this.selectedId !== null
                && this.selectedId !== ''
                && this.normalize(this.term) === this.normalize(this.linkedText);

            if (!matchesLinked) {
                if (this.allowCreate) this.rows.push({ action: 'create', text: term });
                this.rows.push({ action: 'typed', text: term });
            }

            this.hi = 0;
            this.open = true;
            this.render();
            this.position();
        },

        reveal() {
            const linked = this.selectedId !== null && this.selectedId !== '';
            if (this.disabled || linked) return;
            if ((this.term || '').trim().length >= this.minChars) this.search();
        },

        async choose(index) {
            const row = this.rows[index];
            if (!row) return;

            if (row.action === 'create') {
                this.closeList();
                await this.$wire.openCreateFragment(row.text);
                return;
            }

            if (row.action === 'typed') {
                await this.applySelection(null, row.text);
                return;
            }

            await this.applySelection(row.id);
        },

        async applySelection(id, text = null) {
            const result = id === null
                ? await this.$wire.useAsTyped(text)
                : await this.$wire.pick(id);

            this.selectedId = result && result.id !== undefined ? result.id : null;
            this.term = result && result.text !== undefined ? result.text : '';
            this.linkedText = this.selectedId !== null ? this.term : '';
            this.closeList();
        },

        async clearAll() {
            if (this.disabled) return;

            await this.$wire.clear();
            this.term = '';
            this.selectedId = null;
            this.linkedText = '';
            this.closeList();
        },

        closeList() {
            this.open = false;
            this.rows = [];
            this.hi = 0;
            this.render();
        },

        move(step) {
            if (!this.open || !this.rows.length) return;

            this.hi = (this.hi + step + this.rows.length) % this.rows.length;
            this.render();
        },

        pickHighlighted() {
            if (!this.open) return;
            this.choose(this.hi);
        },

        position() {
            const portal = this.portal();
            const field = this.$root.querySelector('input');
            if (!portal || !field) return;

            const r = field.getBoundingClientRect();
            portal.style.top = (r.bottom + window.scrollY) + 'px';
            portal.style.left = (r.left + window.scrollX) + 'px';
            portal.style.width = r.width + 'px';

            const highlighted = portal.querySelector('.ss-hi');
            if (highlighted) highlighted.scrollIntoView({ block: 'nearest' });
        },

        render() {
            const portal = this.portal();
            if (!portal) return;

            portal.innerHTML = '';

            if (!this.open) {
                portal.style.display = 'none';
                return;
            }

            const list = document.createElement('div');
            list.className = 'bg-white border rounded shadow-sm ss-list';

            if (!this.rows.length) {
                const empty = document.createElement('div');
                empty.className = 'ss-opt-empty';
                empty.textContent = 'No matches found';
                list.appendChild(empty);
            }

            const quote = String.fromCharCode(34);

            this.rows.forEach((row, index) => {
                const el = document.createElement('div');
                el.className = 'ss-opt'
                    + (row.action === 'create' ? ' ss-opt-create' : '')
                    + (row.action === 'typed' ? ' ss-opt-manual' : '')
                    + (index === this.hi ? ' ss-hi' : '');

                const icon = document.createElement('i');
                icon.className = row.action === 'pick'
                    ? 'ti ti-building-store'
                    : (row.action === 'create' ? 'ti ti-plus' : 'ti ti-pencil');
                el.appendChild(icon);

                const label = document.createElement('span');
                label.className = 'ss-opt-text';

                if (row.action === 'pick') {
                    label.textContent = row.text;
                } else {
                    const term = document.createElement('span');
                    term.className = 'ss-term';
                    term.textContent = quote + row.text + quote;

                    label.appendChild(document.createTextNode(row.action === 'create' ? 'Add ' : 'Use '));
                    label.appendChild(term);
                    label.appendChild(document.createTextNode(
                        row.action === 'create'
                            ? ' as new ' + this.entityLabel
                            : ' without linking'
                    ));
                }

                el.appendChild(label);
                el.addEventListener('click', () => this.choose(index));
                list.appendChild(el);
            });

            portal.appendChild(list);
            portal.style.display = 'block';
        }
    }"
>
    <div class="form-floating input-icon ss-field">
        <input
            type="text"
            class="form-control"
            id="{{ $name }}"
            name="{{ $name }}"
            x-model="term"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            @disabled($disabled)
            @input.debounce.250ms="search()"
            @click="reveal()"
            @focus="reveal()"
            @keydown.down.prevent="move(1)"
            @keydown.up.prevent="move(-1)"
            @keydown.enter="if (open) { $event.preventDefault(); pickHighlighted(); }">
        <label for="{{ $name }}" class="form-label {{ $required ? 'required' : '' }}">{{ $placeholder }}</label>

        @if (! $disabled)
            <button type="button" class="ss-clear" @click="clearAll()" title="Clear search">
                <i class="ti ti-x"></i>
            </button>
        @endif
    </div>

    @unless ($disabled)
        <small class="ss-field-note">
            <i class="ti ti-info-circle"></i>
            Type to search the masterlist, or add a new vendor.
        </small>
    @endunless

    @if ($showCreateFragment && $creationFragment)
        @livewire($creationFragment, $fragmentParams, key("create-fragment-{$name}"))
    @endif
</div>

@once
    @push('styles')
        <style>
            .ss-field-note {
                display: block;
                margin-top: .25rem;
                font-size: .7rem;
                line-height: 1.25;
                color: #adb5bd;
            }

            .ss-field .ss-clear {
                position: absolute;
                top: 0;
                right: 0;
                bottom: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 2.5rem;
                padding: 0;
                border: 0;
                background: transparent;
                color: #adb5bd;
                cursor: pointer;
                z-index: 3;
            }
            .ss-field .ss-clear:hover {
                color: #dc3545;
            }
            .ss-list {
                max-height: 260px;
                overflow-y: auto;
            }
            .ss-opt {
                display: flex;
                align-items: center;
                gap: .4rem;
                padding: .45rem .6rem;
                cursor: pointer;
                font-size: .875rem;
                line-height: 1.3;
                border-bottom: 1px solid #f1f1f1;
            }
            .ss-opt:last-child {
                border-bottom: 0;
            }
            .ss-opt-text {
                white-space: normal;
                overflow-wrap: anywhere;
            }
            .ss-opt:hover,
            .ss-hi {
                background-color: #f1f5fd;
            }
            .ss-opt-create {
                color: #0d6efd;
                background-color: #fbfdff;
            }
            .ss-opt-manual {
                color: #6c757d;
                background-color: #fbfdff;
            }
            .ss-term {
                font-weight: 600;
            }
            .ss-opt-empty {
                padding: .5rem .6rem;
                font-size: .85rem;
                color: #adb5bd;
            }
        </style>
    @endpush
@endonce
