{{--
    Merged header cells (right block) for the flat-grid edit mode.

    Renders the posting/metadata columns as inputs, placed AFTER the
    line cells so the flat grid reads:
    Select · Code (with Voucher/Status badges) · Account · Debit · Credit · Counterparty ·
    Posting Date … Expense Type · Government Number.

    Used by journal-flat-row.blade.php in editing mode.

    Expected variables:
      $journalEntry, $fields, $isServiceBilling, $projects, $archived, $rowspan
--}}
@php
    $hasField = fn (string $name) => array_key_exists($name, $fields);
    $quarterOptions = [
        'q1' => 'Q1 (Jan - Mar)',
        'q2' => 'Q2 (Apr - Jun)',
        'q3' => 'Q3 (Jul - Sep)',
        'q4' => 'Q4 (Oct - Dec)',
    ];
    $vatCategoryOptions = [
        'domestic_purchase_of_goods' => 'Domestic Purchase of Goods',
        'domestic_purchase_of_services' => 'Domestic Purchase of Services',
        'purchases_not_qualified_for_input_vat' => 'Purchases Not Qualified For Input VAT',
        'importations_of_goods' => 'Importation of Goods',
        'others' => 'Others',
        'non_deductible' => 'Non-Deductible',
    ];
    $deductibilityOptions = [
        'deductible' => 'Deductible',
        'non_deductible' => 'Non-Deductible',
    ];
@endphp

<td rowspan="{{ $rowspan }}" class="merged">
    <input type="date" class="form-control form-control-sm" wire:model.defer="draft.journal_date">
    @error('draft.journal_date')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <input type="date" class="form-control form-control-sm" wire:model.defer="draft.tax_date">
    @error('draft.tax_date')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    @if ($isServiceBilling)
        <input type="text" class="form-control form-control-sm" value="{{ $journalEntry->project?->name ?? '—' }}" readonly>
    @elseif ($hasField('project_id'))
        @livewire('task-select', [
            'name' => "je-card-{$journalEntry->id}-project",
            'placeholder' => '(None)',
            'searchable' => true,
            'options' => $projects->pluck('name', 'id')->toArray(),
            'preselected' => $journalEntry->project_id,
        ], key("je-flat-project-{$journalEntry->id}"))
        @error('draft.project_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    @else
        —
    @endif
</td>
<td rowspan="{{ $rowspan }}" class="merged" style="min-width: 180px;">
    <textarea class="form-control form-control-sm" rows="2" wire:model.defer="draft.description" style="min-width: 220px; max-width: 320px; white-space: normal;"></textarea>
    @error('draft.description')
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
    <input type="text" class="form-control form-control-sm" wire:model.defer="draft.supporting_document" style="max-width: 220px;">
    @error('draft.supporting_document')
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
    @if ($hasField('receipt_date'))
        <input type="date" class="form-control form-control-sm" wire:model.defer="draft.receipt_date">
        @error('draft.receipt_date')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    @else
        —
    @endif
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    @if ($hasField('vat_category'))
        <select class="form-select form-select-sm" wire:model.defer="draft.vat_category">
            <option value="">(None)</option>
            @foreach ($vatCategoryOptions as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        @error('draft.vat_category')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    @else
        —
    @endif
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    @if ($hasField('deductibility'))
        <select class="form-select form-select-sm" wire:model.defer="draft.deductibility">
            <option value="">(None)</option>
            @foreach ($deductibilityOptions as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        @error('draft.deductibility')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    @else
        —
    @endif
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    @livewire('task-select', [
        'name' => "je-card-{$journalEntry->id}-expense-type",
        'placeholder' => 'Select Expense Type',
        'searchable' => true,
        'options' => $expenseAccountOptions ?? [],
        'preselected' => $journalEntry->expense_type,
        'disabled' => ! $hasField('expense_type'),
    ], key("je-flat-expense-type-{$journalEntry->id}"))
    @error('draft.expense_type')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
<td rowspan="{{ $rowspan }}" class="merged">
    <input type="text" class="form-control form-control-sm"
           wire:model.defer="draft.government_number"
           placeholder="Government number"
           @disabled(! $hasField('government_number'))>
    @error('draft.government_number')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</td>
