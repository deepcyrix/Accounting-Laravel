{{--
    Merged header cells (left block) for the flat-grid edit mode.

    Renders Select / Code / Tax Date. Used by journal-flat-row.blade.php in editing mode.
--}}
<td rowspan="{{ $rowspan }}" class="merged je-flat-select je-sticky-1">
    <input class="form-check-input align-middle my-0 je-flat-checkbox"
           type="checkbox"
           aria-label="Select entry {{ $journalEntry->code }}"
           value="{{ $journalEntry->id }}">
</td>
<td rowspan="{{ $rowspan }}" class="merged je-sticky-2">
    <a href="{{ route('portal.journal-entry-summaries.show', array_filter([
            'journal_entry' => encrypt($journalEntry->id),
            'model' => $journalEntry->journable ? encrypt($journalEntry->journable_type) : null,
            'id' => $journalEntry->journable ? encrypt($journalEntry->journable->code) : null,
        ])) }}"
       target="_blank"
       class="text-primary fw-bold text-decoration-none">
        {{ $journalEntry->code }}
    </a>
    @include('livewire.core.journal-entry.table.journal-flat-code-meta', [
        'moduleLabel' => $moduleLabel,
        'statusName' => $statusName,
        'statusBadgeClass' => $statusBadgeClass,
        'bankRecons' => $bankRecons ?? $journalEntry->bank_recons,
    ])
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <input type="date" class="form-control form-control-sm" wire:model.defer="draft.tax_date">
    @error('draft.tax_date')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>