<div>
    <p class="text-muted small mb-3">
        Drag accounts within each section. Changes stay staged until saved; saving refreshes the report and renumbers its notes.
    </p>

    @php
        $sectionLabels = [
            'assets' => 'Assets',
            'liabilities' => 'Liabilities',
            'equity' => 'Equity',
            'revenue' => 'Sales / Revenue',
            'expenses' => 'Expenses',
        ];
    @endphp

    @foreach ($stagedOrderBySection as $section => $accountIds)
        <div class="mb-3">
            <h4 class="small fw-bold mb-2">{{ $sectionLabels[$section] }}</h4>
            <ol
                class="list-group"
                x-data="{ draggedAccountId: null }"
                aria-label="{{ $sectionLabels[$section] }} account order">
                @foreach ($accountIds as $accountId)
                    @php
                        $account = $accountOptionsBySection[$section][$accountId];
                        $accountLabel = ($account['account_code'] ? $account['account_code'].' - ' : '')
                            .$account['label'];
                    @endphp
                    <li
                        class="list-group-item d-flex align-items-center"
                        style="cursor: grab;"
                        draggable="true"
                        wire:key="financial-statement-account-{{ $section }}-{{ $accountId }}"
                        x-on:dragstart="draggedAccountId = {{ $accountId }}; $event.dataTransfer.effectAllowed = 'move';"
                        x-on:dragover.prevent
                        x-on:drop.prevent.stop="if (draggedAccountId !== null) { const bounds = $event.currentTarget.getBoundingClientRect(); const placeAfter = $event.clientY > bounds.top + bounds.height / 2; $wire.moveAccount('{{ $section }}', draggedAccountId, {{ $accountId }}, placeAfter); } draggedAccountId = null;"
                        x-on:dragend="draggedAccountId = null">
                        <span class="text-muted fw-semibold me-2">{{ $loop->iteration }}.</span>
                        <i class="ti ti-grip-vertical text-muted me-2" aria-hidden="true"></i>
                        <span>{{ $accountLabel }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    @endforeach

    @error('stagedOrderBySection')
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror

    <div class="d-flex justify-content-end gap-2">
        <button
            class="btn btn-outline-secondary btn-sm"
            type="button"
            wire:click="discardChanges"
            wire:loading.attr="disabled"
            wire:target="moveAccount,discardChanges,save"
            @disabled(! $hasUnsavedChanges)>
            Discard
        </button>
        <button
            class="btn btn-primary btn-sm"
            type="button"
            wire:click="save"
            wire:loading.attr="disabled"
            wire:target="moveAccount,discardChanges,save"
            @disabled(! $hasUnsavedChanges)>
            <span wire:loading.remove wire:target="save">Save changes</span>
            <span wire:loading wire:target="save">Saving...</span>
        </button>
    </div>
</div>
