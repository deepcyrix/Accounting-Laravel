@extends('_layouts.'.userside())

@section('title', 'Statement of Changes in Equity')

@section('content')
    @include('reports.financial-statements._draft-header', [
        'statementTitle' => 'Statement of Changes in Equity',
        'periodDescription' => 'For the period '.$startDate->format('F j, Y').' to '.$reportDate->format('F j, Y'),
    ])

    <div class="container-fluid">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-sm table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Equity movement</th>
                            <th class="text-end">{{ $reportDate->format('Y') }}</th>
                            <th class="text-end">{{ $priorYearDate->format('Y') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-light fw-bold"><td colspan="3">CAPITAL STOCK</td></tr>
                        <tr><td>Authorized capital stock</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold"><td>Subscribed and paid-up capital</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Balance at beginning of period</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Capital contributions / issuances</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold border-top"><td>Balance at end of period</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="table-light fw-bold"><td colspan="3">RETAINED EARNINGS</td></tr>
                        <tr><td>Balance at beginning of period</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Net income / (loss) for the period</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Prior-period adjustments</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr><td>Dividends / distributions</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold border-top"><td>Balance at end of period</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="table-light fw-bold"><td>TOTAL EQUITY</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
