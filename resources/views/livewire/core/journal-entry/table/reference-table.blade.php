@php
    $isInflow = str_contains($modelClass ?? '', '\\Inflows\\');

    $statusBadgeClass = function (?string $status) {
        return match ($status) {
            'Draft' => 'text-muted',
            'For Review' => 'text-primary',
            'For Posting' => 'text-yellow',
            'Posted' => 'text-green',
            default => 'text-info',
        };
    };

    $formatDate = function ($value, string $format = 'F d, Y') {
        return $value ? \Carbon\Carbon::parse($value)->format($format) : '—';
    };

    $formatQuarter = function ($value) {
        return $value ? strtoupper($value) : '—';
    };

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

    $colspan = $isInflow ? 14 : 17;
@endphp

<div>
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Linked Bank Reconciliation Entries</h4>
        </div>
        <div class="card-body p-0">
            <div class="je-flat-container">
                <div class="table-responsive table-scroll je-flat-wrapper">
                    <table class="table card-table table-vcenter text-nowrap datatable je-flat-table">
                        <thead>
                            <tr>
                                <th class="dtheader text-center je-sticky-2" style="left: 0;">Code</th>
                                <th class="dtheader text-center">Tax Date</th>
                                <th class="dtheader text-center">Counterparty</th>
                                <th class="dtheader text-center">Description</th>
                                @unless ($isInflow)
                                    <th class="dtheader text-center">VAT Category</th>
                                    <th class="dtheader text-center">Deductibility</th>
                                @endunless
                                <th class="dtheader text-center">Project Name</th>
                                <th class="dtheader text-center">GL Account</th>
                                <th class="dtheader text-center">Debit</th>
                                <th class="dtheader text-center">Credit</th>
                                <th class="dtheader text-center">Supporting Doc</th>
                                <th class="dtheader text-center">Posting Date</th>
                                <th class="dtheader text-center">Remarks</th>
                                <th class="dtheader text-center">VAT Qtr</th>
                                <th class="dtheader text-center">ITR Qtr</th>
                                <th class="dtheader text-center">EWT Qtr</th>
                                @unless ($isInflow)
                                    <th class="dtheader text-center">Receipt Date</th>
                                @endunless
                            </tr>
                        </thead>

                        @forelse ($journalEntries as $entry)
                            @php
                                $lines = $entry->lines->sortBy('id')->values();
                                $rowspan = max($lines->count(), 1);
                                $statusName = $entry->latestStatus->name ?? null;
                                $bankRecon = $entry->journable?->bankRecon;
                            @endphp
                            <tbody>
                                @forelse ($lines as $index => $item)
                                    <tr class="je-flat-line-row {{ $index === 0 ? 'group-start' : '' }}">
                                        @if ($index === 0)
                                            <td rowspan="{{ $rowspan }}" class="merged je-sticky-2" style="left: 0;">
                                                <a href="{{ route('portal.journal-entries.show', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
                                                   class="text-primary fw-bold text-decoration-none">
                                                    {{ $entry->code }}
                                                </a>
                                                <div class="mt-1 d-flex flex-wrap gap-1">
                                                    @if ($statusName)
                                                        <span class="badge badge-outline {{ $statusBadgeClass($statusName) }} text-capitalize fw-normal fs-6">{{ $statusName }}</span>
                                                    @else
                                                        <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">No Status</span>
                                                    @endif
                                                </div>
                                                @if ($bankRecon)
                                                    <div class="small text-muted mt-1">
                                                        Bank Recon:
                                                        <a href="{{ route('portal.bank-recons.show', encrypt($bankRecon->code)) }}">{{ $bankRecon->code }}</a>
                                                    </div>
                                                @endif
                                            </td>
                                            <td rowspan="{{ $rowspan }}" class="merged">{{ $formatDate($entry->tax_date) }}</td>
                                        @endif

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
                                            <td rowspan="{{ $rowspan }}" class="merged text-wrap" style="white-space: normal; min-width: 180px; max-width: 260px;"><span title="{{ $entry->description }}">{!! nl2br(e(\Illuminate\Support\Str::limit($entry->description ?? '', 50, '…'))) !!}</span></td>
                                            @unless ($isInflow)
                                                <td rowspan="{{ $rowspan }}" class="merged">{{ $entry->vat_category ? ($vatCategoryOptions[$entry->vat_category] ?? $entry->vat_category) : '—' }}</td>
                                                <td rowspan="{{ $rowspan }}" class="merged">{{ $entry->deductibility ? ($deductibilityOptions[$entry->deductibility] ?? $entry->deductibility) : '—' }}</td>
                                            @endunless
                                            <td rowspan="{{ $rowspan }}" class="merged text-truncate" style="max-width: 160px;" title="{{ $entry->project?->name }}">{{ $entry->project?->name ?? '—' }}</td>
                                        @endif

                                        <td>
                                            @if ($item->chartOfAccount?->display_code)
                                                <span class="text-muted">{{ $item->chartOfAccount->display_code }}</span>
                                            @endif
                                            @if ($item->chartOfAccount?->label_name)
                                                <span class="fw-semibold" title="{{ $item->chartOfAccount->label_name }}">{{ \Illuminate\Support\Str::limit($item->chartOfAccount->label_name, 50, '…') }}</span>
                                            @elseif (! $item->chartOfAccount)
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td class="text-end">@if ($item->debit > 0){{ format2Dec($item->debit) }}@endif</td>
                                        <td class="text-end">@if ($item->credit > 0){{ format2Dec($item->credit) }}@endif</td>

                                        @if ($index === 0)
                                            <td rowspan="{{ $rowspan }}" class="merged">
                                                @if ($entry->supporting_document)
                                                    <i class="ti ti-paperclip me-1 text-muted"></i><span title="{{ $entry->supporting_document }}">{{ \Illuminate\Support\Str::limit($entry->supporting_document, 50, '…') }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td rowspan="{{ $rowspan }}" class="merged">{{ $formatDate($entry->journal_date) }}</td>
                                            <td rowspan="{{ $rowspan }}" class="merged text-wrap" style="white-space: normal; min-width: 140px; max-width: 220px;" title="{{ $entry->remarks }}">{{ $entry->remarks ? \Illuminate\Support\Str::limit($entry->remarks, 50, '…') : '—' }}</td>
                                            <td rowspan="{{ $rowspan }}" class="merged">{{ $formatQuarter($entry->vat_quarter_filled) }}</td>
                                            <td rowspan="{{ $rowspan }}" class="merged">{{ $formatQuarter($entry->itr_quarter) }}</td>
                                            <td rowspan="{{ $rowspan }}" class="merged">{{ $formatQuarter($entry->ewt_quarter) }}</td>
                                            @unless ($isInflow)
                                                <td rowspan="{{ $rowspan }}" class="merged">{{ $formatDate($entry->receipt_date) }}</td>
                                            @endunless
                                        @endif
                                    </tr>
                                @empty
                                    <tr class="group-start">
                                        <td class="merged je-sticky-2" style="left: 0;">
                                            <a href="{{ route('portal.journal-entries.show', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}" class="text-primary fw-bold text-decoration-none">{{ $entry->code }}</a>
                                            <div class="mt-1 d-flex flex-wrap gap-1">
                                                @if ($statusName)
                                                    <span class="badge badge-outline {{ $statusBadgeClass($statusName) }} text-capitalize fw-normal fs-6">{{ $statusName }}</span>
                                                @else
                                                    <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">No Status</span>
                                                @endif
                                            </div>
                                            @if ($bankRecon)
                                                <div class="small text-muted mt-1">Bank Recon: <a href="{{ route('portal.bank-recons.show', encrypt($bankRecon->code)) }}">{{ $bankRecon->code }}</a></div>
                                            @endif
                                        </td>
                                        <td class="merged">{{ $formatDate($entry->tax_date) }}</td>
                                        <td><span class="text-muted">—</span></td>
                                        <td class="merged text-wrap" style="white-space: normal; min-width: 180px; max-width: 260px;"><span title="{{ $entry->description }}">{!! nl2br(e(\Illuminate\Support\Str::limit($entry->description ?? '', 50, '…'))) !!}</span></td>
                                        @unless ($isInflow)
                                            <td class="merged">{{ $entry->vat_category ? ($vatCategoryOptions[$entry->vat_category] ?? $entry->vat_category) : '—' }}</td>
                                            <td class="merged">{{ $entry->deductibility ? ($deductibilityOptions[$entry->deductibility] ?? $entry->deductibility) : '—' }}</td>
                                        @endunless
                                        <td class="merged">{{ $entry->project?->name ?? '—' }}</td>
                                        <td class="text-muted">—</td>
                                        <td class="text-end"></td>
                                        <td class="text-end"></td>
                                        <td class="merged">@if ($entry->supporting_document)<i class="ti ti-paperclip me-1 text-muted"></i><span title="{{ $entry->supporting_document }}">{{ \Illuminate\Support\Str::limit($entry->supporting_document, 50, '…') }}</span>@else<span class="text-muted">—</span>@endif</td>
                                        <td class="merged">{{ $formatDate($entry->journal_date) }}</td>
                                        <td class="merged text-wrap" style="white-space: normal; min-width: 140px; max-width: 220px;" title="{{ $entry->remarks }}">{{ $entry->remarks ? \Illuminate\Support\Str::limit($entry->remarks, 50, '…') : '—' }}</td>
                                        <td class="merged">{{ $formatQuarter($entry->vat_quarter_filled) }}</td>
                                        <td class="merged">{{ $formatQuarter($entry->itr_quarter) }}</td>
                                        <td class="merged">{{ $formatQuarter($entry->ewt_quarter) }}</td>
                                        @unless ($isInflow)
                                            <td class="merged">{{ $formatDate($entry->receipt_date) }}</td>
                                        @endunless
                                    </tr>
                                @endforelse
                            </tbody>
                        @empty
                            <tbody>
                                <tr>
                                    <td colspan="{{ $colspan }}" class="text-center text-muted py-4">
                                        <i class="ti ti-inbox icon me-2"></i> No journal entries found.
                                    </td>
                                </tr>
                            </tbody>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
