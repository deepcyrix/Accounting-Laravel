@php
    $statusBadgeClass = function (?string $status) {
        return match ($status) {
            'Draft'       => 'text-muted',
            'For Review'  => 'text-primary',
            'For Posting' => 'text-yellow',
            'Posted'      => 'text-green',
            default       => 'text-info',
        };
    };
    $formatDate = function ($value) {
        return $value ? \Carbon\Carbon::parse($value)->format('M d Y') : '—';
    };
    $formatQuarter = function ($value) {
        return $value ? strtoupper($value) : '—';
    };
    $formatOption = function ($value, array $options) {
        return $value ? ($options[$value] ?? $value) : '—';
    };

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
    $editing = $editing ?? false;
@endphp

<tbody class="je-flat-row" data-je-flat-row="{{ $journalEntryId }}" data-je-id="{{ $journalEntryId }}">
    @if ($editing)
        @php
            $basename = $journalEntry && $journalEntry->journable_type ? class_basename($journalEntry->journable_type) : null;
            $moduleLabel = $journalEntry->document_type ?? ($basename ? \Illuminate\Support\Str::headline($basename) : 'Manual Journal');
            $statusName = $journalEntry->latestStatus->name ?? null;
            $rowspan = max($journalEntryItems->count(), 1);
            $hasField = fn (string $name) => array_key_exists($name, $fields ?? []);
        @endphp

        @if ($editError || $editSuccess || $errors->has('lineDrafts'))
            <tr class="je-flat-alert-row">
                <td colspan="21" class="py-2">
                    @if ($editSuccess)
                        <div class="alert alert-success py-2 px-3 mb-1 small">{{ $editSuccess }}</div>
                    @endif
                    @if ($editError)
                        <div class="alert alert-danger py-2 px-3 mb-1 small">{{ $editError }}</div>
                    @endif
                    @error('lineDrafts')
                        <div class="alert alert-danger py-2 px-3 mb-1 small">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
        @endif

        @forelse ($journalEntryItems as $index => $item)
            @php
                $lineId = $item->id;
                $lineCredit = (float) str_replace(',', '', $lineDrafts[$lineId]['credit'] ?? 0);
                $lineDebit = (float) str_replace(',', '', $lineDrafts[$lineId]['debit'] ?? 0);
                $debitReadonly = $lineCredit > 0 && $lineDebit <= 0;
                $creditReadonly = $lineDebit > 0 && $lineCredit <= 0;
            @endphp
            <tr class="je-flat-line-row {{ $index === 0 ? 'group-start' : '' }}" data-je-flat-line="{{ $item->id }}">
                @if ($index === 0)
                    @include('livewire.core.journal-entry.table.journal-flat-edit-header-left', [
                        'journalEntry' => $journalEntry,
                        'rowspan' => $rowspan,
                        'moduleLabel' => $moduleLabel,
                        'statusName' => $statusName,
                        'statusBadgeClass' => $statusBadgeClass,
                    ])
                @endif

                <td>
                    @livewire('task-select', [
                        'name' => "je-card-{$journalEntry->id}-line-{$lineId}-account",
                        'placeholder' => 'Select Account',
                        'searchable' => true,
                        'options' => $accountOptions,
                        'preselected' => $lineDrafts[$lineId]['chart_of_account_id'] ?? null,
                    ], key("je-flat-account-{$journalEntry->id}-{$lineId}"))
                    @error("lineDrafts.{$lineId}.chart_of_account_id")
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </td>
                <td>
                    <input type="text" inputmode="decimal" x-mask:dynamic="$money($input)"
                           class="form-control form-control-sm text-end"
                           wire:model.blur="lineDrafts.{{ $lineId }}.debit"
                           @if ($debitReadonly) readonly @endif
                           placeholder="0.00">
                    @error("lineDrafts.{$lineId}.debit")
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </td>
                <td>
                    <input type="text" inputmode="decimal" x-mask:dynamic="$money($input)"
                           class="form-control form-control-sm text-end"
                           wire:model.blur="lineDrafts.{{ $lineId }}.credit"
                           @if ($creditReadonly) readonly @endif
                           placeholder="0.00">
                    @error("lineDrafts.{$lineId}.credit")
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </td>
                <td>
                    @if ($hasCustomer)
                        <select class="form-select form-select-sm mb-1"
                                wire:model.defer="lineDrafts.{{ $lineId }}.customer_id">
                            <option value="">(None)</option>
                            @foreach ($customerOptions as $option)
                                <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                            @endforeach
                        </select>
                    @endif
                    @if ($hasVendor)
                        @livewire('task-select', [
                            'name' => "je-card-{$journalEntry->id}-line-{$lineId}-vendor",
                            'placeholder' => '(None)',
                            'searchable' => true,
                            'options' => $vendorOptions,
                            'preselected' => $lineDrafts[$lineId]['vendor_id'] ?? null,
                        ], key("je-flat-vendor-{$journalEntry->id}-{$lineId}"))
                        @error("lineDrafts.{$lineId}.vendor_id")
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    @endif
                    @if (! $hasCustomer && ! $hasVendor)
                        <span class="text-muted">—</span>
                    @endif
                </td>

                @if ($index === 0)
                    @include('livewire.core.journal-entry.table.journal-flat-edit-header-right', [
                        'journalEntry' => $journalEntry,
                        'fields' => $fields,
                        'isServiceBilling' => $isServiceBilling,
                        'projects' => $projects,
                        'archived' => $archived,
                        'rowspan' => $rowspan,
                        'expenseAccountOptions' => $expenseAccountOptions ?? [],
                    ])
                @endif
                @if ($index === 0)
                    @include('livewire.core.journal-entry.table.journal-flat-edit-actions', [
                        'rowspan' => $rowspan,
                    ])
                @endif
            </tr>
        @empty
            <tr class="group-start">
                @include('livewire.core.journal-entry.table.journal-flat-edit-header-left', [
                    'journalEntry' => $journalEntry,
                    'rowspan' => 1,
                    'moduleLabel' => $moduleLabel,
                    'statusName' => $statusName,
                    'statusBadgeClass' => $statusBadgeClass,
                ])
                <td class="text-muted">—</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td>
                    <i class="ti ti-inbox-off me-2 text-muted"></i>
                    <span class="text-muted">No line items found.</span>
                </td>
                @include('livewire.core.journal-entry.table.journal-flat-edit-header-right', [
                    'journalEntry' => $journalEntry,
                    'fields' => $fields,
                    'isServiceBilling' => $isServiceBilling,
                    'projects' => $projects,
                    'archived' => $archived,
                    'rowspan' => 1,
                    'expenseAccountOptions' => $expenseAccountOptions ?? [],
                ])
                @include('livewire.core.journal-entry.table.journal-flat-edit-actions', [
                    'rowspan' => 1,
                ])
            </tr>
        @endforelse
    @elseif (! $loaded)
        <tr class="je-flat-placeholder" data-je-flat-placeholder="{{ $journalEntryId }}">
            <td colspan="21" class="text-center text-muted py-3">
                <div class="spinner-grow text-blue" role="status"></div><br>
                <span>Loading..</span>
            </td>
        </tr>
    @else
        @php
            $basename = $journalEntry && $journalEntry->journable_type ? class_basename($journalEntry->journable_type) : null;
            $moduleLabel = $journalEntry->document_type ?? ($basename ? \Illuminate\Support\Str::headline($basename) : 'Manual Journal');
            $statusName = $journalEntry->latestStatus->name ?? null;
            $rowspan = max($journalEntryItems->count(), 1);
            $hasField = fn (string $name) => array_key_exists($name, $fields ?? []);
        @endphp

        @forelse ($journalEntryItems as $index => $item)
            <tr class="je-flat-line-row {{ $index === 0 ? 'group-start' : '' }}" data-je-flat-line="{{ $item->id }}">
                @if ($index === 0)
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
                        @if ($journalEntry->categories->isNotEmpty())
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach ($journalEntry->categories as $category)
                                    <span class="badge badge-outline text-capitalize fw-normal fs-7"
                                          style="color: {{ $category->color }};">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                        @include('livewire.core.journal-entry.table.journal-flat-code-meta', [
                            'moduleLabel' => $moduleLabel,
                            'statusName' => $statusName,
                            'statusBadgeClass' => $statusBadgeClass,
                            'bankRecons' => $bankRecons,
                        ])
                    </td>
                @endif

                <td>
                    <span class="text-muted">{{ $item->chartOfAccount->display_code ?? '—' }}</span>
                    @if ($item->chartOfAccount?->label_name)
                        <span class="fw-semibold" title="{{ $item->chartOfAccount->label_name }}">{{ \Illuminate\Support\Str::limit($item->chartOfAccount->label_name, 50) }}</span>
                    @endif
                </td>
                <td class="text-end">
                    @if ($item->debit > 0)
                        {{ format2Dec($item->debit) }}
                    @endif
                </td>
                <td class="text-end">
                    @if ($item->credit > 0)
                        {{ format2Dec($item->credit) }}
                    @endif
                </td>
                <td>
                    @if ($item->customer)
                        <span class="badge badge-outline text-info">{{ $item->customer->entry }}</span>
                    @elseif ($item->vendor)
                        <span class="badge badge-outline text-warning">{{ $item->vendor->entry }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>

                @if ($index === 0)
                    <td rowspan="{{ $rowspan }}" class="merged">{{ $formatDate($journalEntry->journal_date) }}</td>
                    <td rowspan="{{ $rowspan }}" class="merged">{{ $formatDate($journalEntry->tax_date) }}</td>
                    <td rowspan="{{ $rowspan }}" class="merged text-truncate" style="max-width: 160px;" title="{{ $journalEntry->project?->name }}">
                        {{ $journalEntry->project?->name ?? '—' }}
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged text-wrap" style="white-space: normal; min-width: 180px; max-width: 260px;">
                        {{ $journalEntry->description ?: '—' }}
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged text-wrap" style="white-space: normal; min-width: 140px; max-width: 220px;">
                        {{ $journalEntry->remarks ?: '—' }}
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged">
                        @if ($journalEntry->supporting_document)
                            <i class="ti ti-paperclip me-1 text-muted"></i>{{ \Illuminate\Support\Str::limit($journalEntry->supporting_document, 40) }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged">{{ $formatQuarter($journalEntry->vat_quarter_filled) }}</td>
                    <td rowspan="{{ $rowspan }}" class="merged">{{ $formatQuarter($journalEntry->itr_quarter) }}</td>
                    <td rowspan="{{ $rowspan }}" class="merged">{{ $formatQuarter($journalEntry->ewt_quarter) }}</td>
                    <td rowspan="{{ $rowspan }}" class="merged">
                        @if ($hasField('receipt_date'))
                            {{ $formatDate($journalEntry->receipt_date) }}
                        @else
                            —
                        @endif
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged @if ($hasField('vat_category')) text-truncate @endif" @if ($hasField('vat_category')) style="max-width: 200px;" title="{{ $formatOption($journalEntry->vat_category, $vatCategoryOptions) }}" @endif>
                        @if ($hasField('vat_category'))
                            {{ $formatOption($journalEntry->vat_category, $vatCategoryOptions) }}
                        @else
                            —
                        @endif
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged">
                        @if ($hasField('deductibility'))
                            {{ $formatOption($journalEntry->deductibility, $deductibilityOptions) }}
                        @else
                            —
                        @endif
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged">
                        @if ($hasField('expense_type') && $journalEntry->expense_type)
                            {{ $journalEntry->expense_type }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td rowspan="{{ $rowspan }}" class="merged">
                        @if ($hasField('government_number') && $journalEntry->government_number)
                            {{ $journalEntry->government_number }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                @endif
                @if ($index === 0)
                    <td rowspan="{{ $rowspan }}" class="merged je-sticky-23">
                        @if (! $archived)
                            <button type="button" class="btn btn-sm btn-outline-primary" wire:click="startEdit">
                                <i class="ti ti-pencil me-1"></i> Edit
                            </button>
                        @else
                            <span class="small text-muted">Archived</span>
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr class="group-start">
                <td rowspan="1" class="merged je-flat-select je-sticky-1">
                    <input class="form-check-input align-middle my-0 je-flat-checkbox"
                           type="checkbox"
                           aria-label="Select entry {{ $journalEntry->code }}"
                           value="{{ $journalEntry->id }}">
                </td>
                <td rowspan="1" class="merged je-sticky-2">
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
                        'bankRecons' => $bankRecons,
                    ])
                </td>
                <td>—</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td>
                    <i class="ti ti-inbox-off me-2 text-muted"></i>
                    <span class="text-muted">No line items found.</span>
                </td>
                <td rowspan="1" class="merged">{{ $formatDate($journalEntry->journal_date) }}</td>
                <td rowspan="1" class="merged">{{ $formatDate($journalEntry->tax_date) }}</td>
                <td rowspan="1" class="merged">{{ $journalEntry->project?->name ?? '—' }}</td>
                <td rowspan="1" class="merged">{{ $journalEntry->description ?: '—' }}</td>
                <td rowspan="1" class="merged">{{ $journalEntry->remarks ?: '—' }}</td>
                <td rowspan="1" class="merged">
                    @if ($journalEntry->supporting_document)
                        <i class="ti ti-paperclip me-1 text-muted"></i>{{ \Illuminate\Support\Str::limit($journalEntry->supporting_document, 40) }}
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td rowspan="1" class="merged">{{ $formatQuarter($journalEntry->vat_quarter_filled) }}</td>
                <td rowspan="1" class="merged">{{ $formatQuarter($journalEntry->itr_quarter) }}</td>
                <td rowspan="1" class="merged">{{ $formatQuarter($journalEntry->ewt_quarter) }}</td>
                <td rowspan="1" class="merged">
                    @if ($hasField('receipt_date'))
                        {{ $formatDate($journalEntry->receipt_date) }}
                    @else
                        —
                    @endif
                </td>
                <td rowspan="1" class="merged">
                    @if ($hasField('vat_category'))
                        {{ $formatOption($journalEntry->vat_category, $vatCategoryOptions) }}
                    @else
                        —
                    @endif
                </td>
                <td rowspan="1" class="merged">
                    @if ($hasField('deductibility'))
                        {{ $formatOption($journalEntry->deductibility, $deductibilityOptions) }}
                    @else
                        —
                    @endif
                </td>
                <td rowspan="1" class="merged">
                    @if ($hasField('expense_type') && $journalEntry->expense_type)
                        {{ $journalEntry->expense_type }}
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td rowspan="1" class="merged">
                    @if ($hasField('government_number') && $journalEntry->government_number)
                        {{ $journalEntry->government_number }}
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td rowspan="1" class="merged je-sticky-23">
                    @if (! $archived)
                        <button type="button" class="btn btn-sm btn-outline-primary" wire:click="startEdit">
                            <i class="ti ti-pencil me-1"></i> Edit
                        </button>
                    @else
                        <span class="small text-muted">Archived</span>
                    @endif
                </td>
            </tr>
        @endforelse
    @endif
</tbody>
