{{--
    Merged Actions cell for the flat-grid edit mode.
--}}
<td rowspan="{{ $rowspan }}" class="merged je-sticky-23">
    <div class="d-flex flex-column gap-1">
        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelEdit">Cancel</button>
        <button type="button" class="btn btn-sm btn-primary" wire:click="saveEdit" wire:loading.attr="disabled" wire:target="saveEdit">
            <i class="ti ti-device-floppy me-1"></i> Save
        </button>
    </div>
</td>