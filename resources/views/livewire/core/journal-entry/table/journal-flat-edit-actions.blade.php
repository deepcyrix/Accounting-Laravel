{{--
    Merged Actions cell for the flat-grid edit mode.

    Rendered by the caller AFTER the line cells (and after the line
    editors), so it lands in the Actions column defined by the grid
    header. See journal-flat-edit-header.blade.php for the merged
    header cells, which intentionally exclude this cell.

    Expected variables: $rowspan
--}}
<td rowspan="{{ $rowspan }}" class="merged je-sticky-23">
    <div class="d-flex flex-column gap-1">
        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelEdit">Cancel</button>
        <button type="button" class="btn btn-sm btn-primary" wire:click="saveEdit" wire:loading.attr="disabled" wire:target="saveEdit">
            <i class="ti ti-device-floppy me-1"></i> Save
        </button>
    </div>
</td>
