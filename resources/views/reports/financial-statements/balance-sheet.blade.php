@extends('_layouts.'.userside())

@section('title', 'Balance Sheet')

@section('content')
    @include('reports.financial-statements._draft-header', [
        'statementTitle' => 'Statement of Financial Position',
        'periodDescription' => 'As of '.$reportDate->format('F j, Y'),
    ])

    <div class="container-fluid">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-sm table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Account</th>
                            <th class="text-center">Notes</th>
                            <th class="text-end">{{ $reportDate->format('Y') }}</th>
                            <th class="text-end">{{ $priorYearDate->format('Y') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-light fw-bold"><td colspan="4">ASSETS</td></tr>
                        <tr class="fw-bold"><td colspan="4">Current assets</td></tr>
                        @foreach (['Cash and cash equivalents', 'Trade and other receivables', 'Inventories', 'Other current assets'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-center">&mdash;</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold"><td>Total current assets</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="fw-bold"><td colspan="4">Non-current assets</td></tr>
                        @foreach (['Property, plant and equipment', 'Deferred tax assets', 'Other non-current assets'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-center">&mdash;</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold"><td>Total non-current assets</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="table-light fw-bold"><td>TOTAL ASSETS</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="table-light fw-bold"><td colspan="4">LIABILITIES AND EQUITY</td></tr>
                        <tr class="fw-bold"><td colspan="4">Current liabilities</td></tr>
                        @foreach (['Trade and other payables', 'Other current liabilities', 'Income tax payable'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-center">&mdash;</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold"><td>Total current liabilities</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="fw-bold"><td colspan="4">Non-current liabilities</td></tr>
                        <tr><td>Other non-current liabilities</td><td class="text-center">&mdash;</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold"><td>Total non-current liabilities</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="fw-bold"><td>Total liabilities</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>

                        <tr class="fw-bold"><td colspan="4">Equity</td></tr>
                        @foreach (['Share capital', 'Retained earnings', 'Other equity'] as $line)
                            <tr><td>{{ $line }}</td><td class="text-center">&mdash;</td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        @endforeach
                        <tr class="fw-bold"><td>Total equity</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                        <tr class="table-light fw-bold"><td>TOTAL LIABILITIES AND EQUITY</td><td></td><td class="text-end">&mdash;</td><td class="text-end">&mdash;</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
