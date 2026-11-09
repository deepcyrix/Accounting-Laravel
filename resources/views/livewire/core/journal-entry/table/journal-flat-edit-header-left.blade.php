{{--
    Merged header cells (left block) for the flat-grid edit mode.

    Renders the Select / Code columns as merged, read-only cells. The
    Voucher and Status values appear as small badges beneath the code.
    Used by journal-flat-row.blade.php in editing mode.

    Expected variables:
      $journalEntry, $rowspan, $moduleLabel, $statusName, $statusBadgeClass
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
