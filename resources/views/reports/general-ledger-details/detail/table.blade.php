<div class="table-responsive ledger-detail-scroll">
    @php
        $formatAmount = static function ($amount) {
            $amount = round((float) $amount, 2);

            if ($amount === 0.0) {
                return '';
            }

            $formatted = number_format(abs($amount), 2);

            return $amount < 0 ? "({$formatted})" : $formatted;
        };
    @endphp
    <table class="table table-sm table-bordered table-hover ledger-detail-table">
        <thead class="table-header-sticky">
            <tr class="table-light">
                <th>SUM of GLAMOUNT</th>
                <th colspan="5"></th>
                <th colspan="{{ $months->count() }}" class="text-center">MONTH</th>
                <th></th>
            </tr>
            <tr>
                <th>GL NAME</th>
                <th>NAME</th>
                <th>PROJECT</th>
                <th>REMARKS</th>
                <th>JE ID</th>
                <th>DOC LINK</th>
                @foreach ($months as $month)
                    <th class="text-end month-column">{{ $month }}</th>
                @endforeach
                <th class="text-end">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ledgerGroups as $group)
                @foreach ($group['details'] as $detail)
                    <tr>
                        <td>{{ $group['accountName'] }}</td>
                        <td>{{ $detail['name'] }}</td>
                        <td>{{ $detail['project'] }}</td>
                        <td>{{ $detail['remarks'] }}</td>
                        <td>
                            @if (!($isPdf ?? false))
                                <a href="{{ $detail['journalEntryLink'] }}" target="_blank" rel="noopener noreferrer">
                                    {{ $detail['journalEntryCode'] }}
                                </a>
                            @else
                                {{ $detail['journalEntryCode'] }}
                            @endif
                        </td>
                        <td>
                            @if (filled($detail['documentLink']))
                                @if (str_starts_with($detail['documentLink'], 'https://') || str_starts_with($detail['documentLink'], 'http://'))
                                    <a href="{{ $detail['documentLink'] }}" target="_blank" rel="noopener noreferrer">{{ $detail['documentLink'] }}</a>
                                @else
                                    {{ $detail['documentLink'] }}
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        @foreach ($months as $month)
                            <td class="text-end month-column">
                                @if ($detail['month'] === $month)
                                    {{ $formatAmount($detail['amount']) }}
                                @endif
                            </td>
                        @endforeach
                        <td class="text-end">{{ $formatAmount($detail['amount']) }}</td>
                    </tr>
                @endforeach
                <tr class="ledger-account-total fw-bold">
                    <td>{{ $group['accountName'] }} Total</td>
                    <td colspan="5"></td>
                    @foreach ($months as $month)
                        <td class="text-end month-column">{{ $formatAmount($group['monthlyTotals'][$month]) }}</td>
                    @endforeach
                    <td class="text-end">{{ $formatAmount($group['total']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $months->count() + 7 }}" class="text-center text-muted py-4">
                        No ledger details found for this period.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="ledger-grand-total fw-bold">
                <td>Grand Total</td>
                <td colspan="5"></td>
                @foreach ($months as $month)
                    <td class="text-end month-column">
                        {{ $formatAmount($grandTotals[$month]) }}
                    </td>
                @endforeach
                <td class="text-end">{{ $formatAmount($grandTotal) }}</td>
            </tr>
        </tfoot>
    </table>
</div>

<style>
    .ledger-detail-scroll {
        max-height: 70vh;
        overflow: auto;
    }

    .ledger-detail-table {
        min-width: max-content;
    }

    .ledger-detail-table .month-column {
        box-sizing: border-box;
        width: 110px;
        min-width: 110px;
        max-width: 110px;
        white-space: nowrap;
    }

    .ledger-detail-table thead th {
        position: sticky;
        background: #fff;
        z-index: 2;
        vertical-align: middle;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }

    .ledger-detail-table thead tr:first-child th {
        top: 0;
        height: 32px;
    }

    .ledger-detail-table thead tr:nth-child(2) th {
        top: 32px;
        height: 32px;
    }

    .ledger-detail-table tbody tr.ledger-account-total > * {
        background-color: #e3effb;
        color: #15598f;
        border-top: 1px solid #b8d5ef;
    }

    .ledger-detail-table tfoot tr.ledger-grand-total > * {
        background-color: #dceafb;
        color: #153265;
        border-top: 2px solid var(--tblr-primary);
        border-bottom: 4px double var(--tblr-primary) !important;
    }

    .ledger-detail-table tbody td:nth-child(4),
    .ledger-detail-table tbody td:nth-child(6) {
        white-space: nowrap;
    }
</style>
