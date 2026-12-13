@extends('_layouts.'.userside())

@section('title', 'Statement of Cash Flows')

@section('content')
    @include('reports.financial-statements._draft-header', [
        'statementTitle' => 'Statement of Cash Flows',
        'periodDescription' => 'For the period '.$startDate->format('F j, Y').' to '.$reportDate->format('F j, Y').' · Indirect method',
    ])

    <div class="container-fluid">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-sm table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Cash flow</th>
                            <th class="text-end">{{ $reportDate->format('Y') }}</th>
                            <th class="text-end">{{ $priorYearDate->format('Y') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-light fw-bold"><td colspan="3">CASH FLOWS FROM OPERATING ACTIVITIES</td></tr>
                        <tr><td>Net income / (loss) before income tax</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold"><td>Adjustments for non-cash and non-operating items</td><td></td><td></td></tr>
                        @foreach (['Depreciation and amortization', 'Other non-cash adjustments'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold border-top"><td>Operating income before working capital changes</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold"><td>Changes in working capital</td><td></td><td></td></tr>
                        @foreach (['Trade and other receivables', 'Inventories', 'Other current assets', 'Trade and other payables', 'Income tax payable', 'Other current liabilities'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold border-top"><td>Net cash provided by / (used in) operating activities</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="table-light fw-bold"><td colspan="3">CASH FLOWS FROM INVESTING ACTIVITIES</td></tr>
                        @foreach (['Acquisition of property, plant and equipment', 'Proceeds from sale of property, plant and equipment', 'Changes in other non-current assets'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold border-top"><td>Net cash provided by / (used in) investing activities</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="table-light fw-bold"><td colspan="3">CASH FLOWS FROM FINANCING ACTIVITIES</td></tr>
                        @foreach (['Capital contributions', 'Borrowings and other financing proceeds', 'Repayment of borrowings', 'Dividends / distributions'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold border-top"><td>Net cash provided by / (used in) financing activities</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="fw-bold border-top"><td>Net increase / (decrease) in cash</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Cash and cash equivalents at beginning of period</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold"><td>Cash and cash equivalents at end of period</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Cash ending balance per books</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Reconciliation difference</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
