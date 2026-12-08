{{--
    Tail merged header cells for flat-grid edit mode.
    Renders Supporting Doc, Posting Date, Remarks, VAT Qtr, ITR Qtr, EWT Qtr.
--}}
@php
    $quarterOptions = [
        'q1' => 'Q1',
        'q2' => 'Q2',
        'q3' => 'Q3',
        'q4' => 'Q4',
    ];
@endphp

<td rowspan="{{ $rowspan }}" class="merged">
    <input type="text" class="form-control form-control-sm" wire:model.defer="draft.supporting_document" style="max-width: 220px;">
    @error('draft.supporting_document')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <input type="date" class="form-control form-control-sm" wire:model.defer="draft.journal_date">
    @error('draft.journal_date')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged" style="min-width: 140px;">
    <textarea class="form-control form-control-sm" rows="2" wire:model.defer="draft.remarks" style="min-width: 180px; max-width: 280px; white-space: normal;"></textarea>
    @error('draft.remarks')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <select class="form-select form-select-sm" wire:model.defer="draft.vat_quarter_filled">
        <option value="">(None)</option>
        @foreach ($quarterOptions as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    </select>
    @error('draft.vat_quarter_filled')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <select class="form-select form-select-sm" wire:model.defer="draft.itr_quarter">
        <option value="">(None)</option>
        @foreach ($quarterOptions as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    </select>
    @error('draft.itr_quarter')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <select class="form-select form-select-sm" wire:model.defer="draft.ewt_quarter">
        <option value="">(None)</option>
        @foreach ($quarterOptions as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    </select>
    @error('draft.ewt_quarter')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <input type="date" class="form-control form-control-sm" wire:model.defer="draft.receipt_date">
    @error('draft.receipt_date')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>