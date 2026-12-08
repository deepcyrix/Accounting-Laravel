{{--
    Mid merged header cells for flat-grid edit mode.
--}}
@php
    $hasField = fn (string $name) => array_key_exists($name, $fields);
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

<td rowspan="{{ $rowspan }}" class="merged" style="min-width: 180px;">
    <textarea class="form-control form-control-sm" rows="2" wire:model.defer="draft.description" style="min-width: 220px; max-width: 320px; white-space: normal;"></textarea>
    @error('draft.description')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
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