{{-- primecc\resources\views\livewire\task-select.blade.php --}}
<div
    data-ts-uid="{{ $name }}-{{ $this->getId() }}"
    x-data="{
        open: false,
        disabled: {{ $disabled ? 'true' : 'false' }},
        init() {
            const uid = '{{ $name }}-{{ $this->getId() }}';
            const self = this;

            // Disable Bootstrap's focus trap for any containing offcanvas/modal so the
            // portaled dropdown (and its search input) remain usable.
            const container = this.$el.closest('.offcanvas, .modal');
            if (container) {
                container.setAttribute('data-bs-focus', 'false');
            }

            // Create portal once, reuse on re-render
            if (!document.getElementById('ts-portal-' + uid)) {
                const p = document.createElement('div');
                p.id = 'ts-portal-' + uid;
                p.style.cssText = 'position:absolute;z-index:99999;display:none;';
                // Inside an offcanvas/modal the dropdown must stay within the dialog,
                // otherwise Bootstrap's focus trap bounces focus (incl. the search
                // box) back to the dialog's first focusable element.
                const dialog = this.$el.closest('.offcanvas, .modal');
                (dialog || document.body).appendChild(p);
            }

            this.$watch('open', val => {
                const portal = document.getElementById('ts-portal-' + uid);
                if (!portal) return;
                if (val) {
                    this._sync();
                    portal.style.display = 'block';
                    this._pos();
                    const si = portal.querySelector('.ts-search-input');
                    if (si) setTimeout(() => si.focus(), 50);
                } else {
                    portal.style.display = 'none';
                }
            });

            window.addEventListener('scroll', () => { if (this.open) this._pos(); }, true);
            window.addEventListener('resize', () => { if (this.open) this._pos(); });

            document.addEventListener('click', (e) => {
                const portal = document.getElementById('ts-portal-' + uid);
                if (!this.$el.contains(e.target) && portal && !portal.contains(e.target)) {
                    this.open = false;
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') this.open = false;
            });

            // After Livewire re-renders, re-sync portal content but KEEP open state
            this.$el.addEventListener('livewire:morph', () => {
                this.$nextTick(() => {
                    if (this.open) this._sync();
                });
            });
        },
        toggle() {
            if (this.disabled) return;
            this.open = !this.open;
        },
        _sync() {
            const uid = '{{ $name }}-{{ $this->getId() }}';
            const portal = document.getElementById('ts-portal-' + uid);
            const src = this.$el.querySelector('.ts-source');
            if (portal && src) portal.innerHTML = src.innerHTML;
        },
        _pos() {
            const uid = '{{ $name }}-{{ $this->getId() }}';
            const portal = document.getElementById('ts-portal-' + uid);
            const trigger = this.$el.querySelector('.ts-trigger');
            if (!portal || !trigger) return;
            const r = trigger.getBoundingClientRect();
            const host = portal.parentElement;
            const portalHeight = portal.offsetHeight || 240;

            if (host && host !== document.body) {
                const hr = host.getBoundingClientRect();
                let top = r.bottom - hr.top;
                if (top + portalHeight > hr.height - 8) {
                    const above = r.top - hr.top - portalHeight;
                    top = above >= 8 ? above : Math.max(8, hr.height - portalHeight - 8);
                }
                portal.style.top  = top + 'px';
                portal.style.left = (r.left - hr.left) + 'px';
            } else {
                let top = r.bottom + window.scrollY;
                if (r.bottom + portalHeight > window.innerHeight - 8) {
                    top = r.top + window.scrollY - portalHeight;
                    if (top < window.scrollY + 8) top = window.scrollY + 8;
                }
                portal.style.top  = top + 'px';
                portal.style.left = (r.left + window.scrollX) + 'px';
            }
            portal.style.width = r.width + 'px';
        }
    }"
>
    @if($label)
        <label class="form-label {!! $required ? 'required' : '' !!}">{!! $label !!}</label>
    @endif

    {{-- Hidden select for form submission --}}
    @if($multiple)
        <select name="{{ $name }}[]" id="{{ $name }}" multiple class="d-none" {{ $required ? 'required' : '' }} {{ $disabled ? 'disabled' : '' }}>
            @foreach($options as $value => $option)
                @php $text = is_array($option) ? ($option['text'] ?? $value) : $option; @endphp
                <option value="{{ $value }}" {{ in_array($value, (array)$selected) ? 'selected' : '' }}>{{ $text }}</option>
            @endforeach
        </select>
    @else
        <select name="{{ $name }}" id="{{ $name }}" class="d-none" {{ $required ? 'required' : '' }} {{ $disabled ? 'disabled' : '' }}>
            <option value="">{{ $placeholder }}</option>
            @foreach($options as $value => $option)
                @php $text = is_array($option) ? ($option['text'] ?? $value) : $option; @endphp
                <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $text }}</option>
            @endforeach
        </select>
    @endif

    {{-- Trigger --}}
    <div
        class="d-flex align-items-center justify-content-between w-100 p-2 bg-white border rounded ts-trigger {{ $disabled ? 'bg-light text-muted' : '' }}"
        style="min-height: 38px; cursor: {{ $disabled ? 'not-allowed' : 'pointer' }};"
        @click="toggle()"
    >
        <div class="flex-grow-1 trigger-content">
            @if($multiple)
                @if(is_array($selected) && count($selected) > 0)
                    <div class="d-flex flex-wrap gap-1">
                        @foreach(array_slice($selected, 0, 3) as $selValue)
                            @if(isset($options[$selValue]))
                                @php $text = is_array($options[$selValue]) ? ($options[$selValue]['text'] ?? $selValue) : $options[$selValue]; @endphp
                                <span class="badge bg-primary d-inline-flex align-items-center" title="{{ $text }}">
                                    <span class="badge-text">{{ $text }}</span>
                                    @if(!$disabled && $clearable)
                                        <button type="button" class="btn-close btn-close-white ms-1 p-0"
                                                style="font-size:8px;width:12px;height:12px;"
                                                wire:click.stop="removeOption('{{ $selValue }}')"
                                                @click.stop></button>
                                    @endif
                                </span>
                            @endif
                        @endforeach
                        @if(count($selected) > 3)
                            <span class="badge bg-secondary">+{{ count($selected) - 3 }}</span>
                        @endif
                    </div>
                @else
                    <span class="text-muted">{{ $placeholder }}</span>
                @endif
            @else
                @if($selected !== '' && $selected !== null && isset($options[$selected]))
                    @php $text = is_array($options[$selected]) ? ($options[$selected]['text'] ?? $selected) : $options[$selected]; @endphp
                    <span class="ts-selected-text" title="{{ $text }}">{{ $text }}</span>
                @else
                    <span class="text-muted">{{ $placeholder }}</span>
                @endif
            @endif
        </div>
        @if(!$disabled)
            <span class="text-muted ms-2 ts-arrow" :class="{ 'ts-arrow-open': open }">▼</span>
        @endif
    </div>

    {{-- Source — hidden, cloned into portal --}}
    <div class="ts-source" style="display:none;">
        <div class="bg-white border rounded shadow-sm" style="border-top:none; border-radius:0 0 6px 6px; overflow:hidden;">
            @if($searchable)
                <div class="p-2 border-bottom">
                    <input
                        type="text"
                        class="form-control form-control-sm ts-search-input"
                        placeholder="Search..."
                        oninput="window.__tsSearch(this)"
                        onclick="event.stopPropagation()"
                    >
                </div>
            @endif
            <div style="max-height:200px; overflow-y:auto;">
                @forelse($this->filteredOptions as $value => $option)
                    @php
                        $text = is_array($option) ? ($option['text'] ?? $value) : $option;
                        $isSelected = $multiple ? in_array($value, (array)$selected) : $selected == $value;
                    @endphp
                    <div
                        class="p-2 ts-opt {{ $isSelected ? 'ts-opt-on' : '' }}"
                        data-value="{{ $value }}"
                        data-wire-id="{{ $this->getId() }}"
                        data-uid="{{ $name }}-{{ $this->getId() }}"
                        data-multiple="{{ $multiple ? '1' : '0' }}"
                        onclick="window.__tsSelect(this)"
                    >
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="white-space:normal;word-break:break-word;line-height:1.3;color:{{ $isSelected ? '#1ea1f1' : '#333' }};{{ $isSelected ? 'font-weight:500;' : '' }}">{{ $text }}</span>
                            @if($isSelected)<span style="color:#1ea1f1;font-weight:bold;flex-shrink:0;">✓</span>@endif
                        </div>
                    </div>
                @empty
                    <div class="p-2 text-muted">No options found</div>
                @endforelse
            </div>
        </div>
    </div>

    @if($clearable && $allowClear && !$disabled && ((!$multiple && $selected !== '' && $selected !== null) || ($multiple && count((array)$selected) > 0)))
        <button type="button" class="btn btn-link btn-sm p-0 mt-1" style="color:#dc3545;" wire:click="clearSelection" @click.stop>Clear</button>
    @endif
</div>

@once
    @push('styles')
    <style>
    .trigger-content { overflow:hidden; min-width:0; }
    .ts-trigger {
        transition: border-color .15s ease, box-shadow .15s ease;
        max-width: 100%;
    }
    .ts-trigger:hover { border-color: #86b7fe; }
    .ts-selected-text {
        display: block;
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
        max-width: 100%;
        padding-right: 5px;
        color: #333;
    }
    .badge-text { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:120px; display:inline-block; }
    .ts-opt { cursor:pointer; transition:background .1s; }
    .ts-opt:hover { background:#f8f9fa; }
    .ts-opt-on { background:#f0f0f0; }
    .ts-arrow { transition:transform .2s; font-size:12px; }
    .ts-arrow-open { transform:rotate(180deg); }
    .badge.bg-primary, .badge.bg-secondary { color:white !important; }
    </style>
    @endpush

    @push('scripts')
    <script>
    window.__tsSearch = function(input) {
        const term = input.value.toLowerCase();
        const wrap = input.closest('[id^="ts-portal-"]');
        if (!wrap) return;
        wrap.querySelectorAll('.ts-opt').forEach(function(o) {
            o.style.display = o.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    };

    window.__tsSelect = function(el) {
        const wireId   = el.dataset.wireId;
        const uid      = el.dataset.uid;
        const value    = el.dataset.value;
        const multiple = el.dataset.multiple === '1';

        // For single select: close portal immediately before Livewire re-renders
        if (!multiple) {
            const portal = document.getElementById('ts-portal-' + uid);
            if (portal) portal.style.display = 'none';

            // Also set Alpine open = false so $watch stays in sync
            const root = document.querySelector('[data-ts-uid="' + uid + '"]');
            if (root && root._x_dataStack && root._x_dataStack[0]) {
                root._x_dataStack[0].open = false;
            }
        }

        window.Livewire.find(wireId).call('selectOption', value);
    };
    </script>
    @endpush
@endonce