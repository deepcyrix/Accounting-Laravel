<div class="ss-modal-layer">
    <style>
        .ss-modal-layer {
            position: fixed;
            inset: 0;
            z-index: 100000;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            overflow-y: auto;
            padding: 3rem 1rem;
        }
        .ss-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
        }
        .ss-modal {
            position: relative;
            width: 100%;
            max-width: 480px;
        }
        .ss-modal-content {
            background: #fff;
            border-radius: .5rem;
            box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .2);
            overflow: hidden;
        }
        .ss-modal-header,
        .ss-modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            padding: .85rem 1rem;
        }
        .ss-modal-header {
            border-bottom: 1px solid #f1f1f1;
        }
        .ss-modal-footer {
            border-top: 1px solid #f1f1f1;
            justify-content: flex-end;
        }
        .ss-modal-body {
            padding: 1rem;
        }
    </style>

    <div class="ss-modal-backdrop"></div>

    <div class="ss-modal" role="dialog" aria-modal="true" aria-label="Add new vendor">
        <div class="ss-modal-content">
            <div class="ss-modal-header">
                <h5 class="modal-title">Add new vendor</h5>
                <button type="button" class="btn-close" aria-label="Close"
                    wire:click="$dispatch('searchSelectCloseFragment')"></button>
            </div>

            <div class="ss-modal-body">
                <div class="mb-3">
                    <label class="form-label required" for="ss-vendor-type">Vendor type</label>
                    <select id="ss-vendor-type"
                        class="form-select @error('vendor_type') is-invalid @enderror"
                        wire:model.live="vendor_type">
                        <option value="corporate">Corporate</option>
                        <option value="individual">Individual</option>
                    </select>
                    @error('vendor_type')
                        <span class="text-danger" role="alert">
                            <small><strong>{{ $message }}</strong></small>
                        </span>
                    @enderror
                </div>

                @if ($vendor_type === 'individual')
                    <div class="row g-2">
                        <div class="col-6 mb-3">
                            <label class="form-label required" for="ss-first-name">First name</label>
                            <input type="text"
                                id="ss-first-name"
                                class="form-control @error('first_name') is-invalid @enderror"
                                wire:model="first_name"
                                placeholder="e.g. Juan"
                                autocomplete="off">
                            @error('first_name')
                                <span class="text-danger" role="alert">
                                    <small><strong>{{ $message }}</strong></small>
                                </span>
                            @enderror
                        </div>

                        <div class="col-6 mb-3">
                            <label class="form-label" for="ss-middle-name">Middle name</label>
                            <input type="text"
                                id="ss-middle-name"
                                class="form-control @error('middle_name') is-invalid @enderror"
                                wire:model="middle_name"
                                placeholder="Optional"
                                autocomplete="off">
                            @error('middle_name')
                                <span class="text-danger" role="alert">
                                    <small><strong>{{ $message }}</strong></small>
                                </span>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label required" for="ss-last-name">Last name</label>
                            <input type="text"
                                id="ss-last-name"
                                class="form-control @error('last_name') is-invalid @enderror"
                                wire:model="last_name"
                                placeholder="e.g. Dela Cruz"
                                autocomplete="off">
                            @error('last_name')
                                <span class="text-danger" role="alert">
                                    <small><strong>{{ $message }}</strong></small>
                                </span>
                            @enderror
                        </div>
                    </div>
                @else
                    <div class="mb-3">
                        <label class="form-label required" for="ss-new-vendor-name">Company name</label>
                        <input type="text"
                            id="ss-new-vendor-name"
                            class="form-control @error('company_name') is-invalid @enderror"
                            wire:model="company_name"
                            placeholder="e.g. Meralco"
                            autocomplete="off"
                            x-init="$el.focus()">

                        @error('company_name')
                            <span class="text-danger" role="alert">
                                <small><strong>{{ $message }}</strong></small>
                            </span>
                        @enderror
                    </div>
                @endif

                @if ($duplicates)
                    <div class="alert alert-warning mb-0 py-2 px-3">
                        <div class="fw-semibold mb-1">
                            @if ($hasExactMatch)
                                This vendor already exists
                            @else
                                Similar vendors already exist
                            @endif
                        </div>

                        <ul class="list-unstyled mb-2">
                            @foreach ($duplicates as $duplicate)
                                <li class="d-flex align-items-center justify-content-between gap-2 py-1">
                                    <span class="text-truncate">{{ $duplicate['text'] }}</span>
                                    <button type="button" class="btn btn-sm btn-link p-0 flex-shrink-0"
                                        wire:click="link('{{ $duplicate['id'] }}')">
                                        Use this one
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        @if ($hasExactMatch)
                            <small class="d-block text-muted mb-0">
                                An identical name is already on the masterlist, so it will be linked instead of created.
                            </small>
                        @else
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-sm-new-variation"
                                wire:click="createAnyway">
                                Create "{{ trim($company_name) }}" anyway
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            <div class="ss-modal-footer">
                <button type="button" class="btn btn-link" wire:click="$dispatch('searchSelectCloseFragment')">
                    Cancel
                </button>

                @if (! $hasExactMatch)
                    <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="create">Create vendor</span>
                        <span wire:loading wire:target="create">Creating...</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
