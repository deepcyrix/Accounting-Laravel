{{--
    Small "note" badges shown under the Code cell in the flat grid.

    Voucher (module label) and Status used to be separate sticky columns;
    they now sit beneath the code as compact, note-like badges. Linked bank
    reconciliations are listed on the next line, under those badges.

    Expected variables:
      $moduleLabel, $statusName, $statusBadgeClass, $bankRecons
--}}
@php
    $recons = $bankRecons ?? ($journalEntry->bank_recons ?? collect());
@endphp
<div class="je-flat-code-meta d-flex flex-wrap align-items-center gap-1 mt-1">
    @if ($moduleLabel)
        <span class="badge badge-outline text-info fw-normal fs-7">{{ $moduleLabel }}</span>
    @endif
    @if ($statusName)
        <span class="badge badge-outline {{ $statusBadgeClass($statusName) }} text-capitalize fw-normal fs-7">
            {{ $statusName }}
        </span>
    @else
        <span class="badge badge-outline text-muted fw-normal fs-7">No Status</span>
    @endif
    @if ($recons->isNotEmpty())
        <div class="small text-muted w-100">
            Bank Recon:
            @foreach ($recons as $bankRecon)
                <div>- <a href="{{ route('portal.bank-recons.show', encrypt($bankRecon->code)) }}">{{ $bankRecon->code }}</a></div>
            @endforeach
        </div>
    @endif
</div>
