@extends('_layouts.'.userside())

@section('title', 'Income Statement')

@section('content')
    @include('reports.financial-statements._draft-header', [
        'statementTitle' => 'Statement of Profit or Loss',
        'periodDescription' => 'For the period '.$startDate->format('F j, Y').' to '.$reportDate->format('F j, Y'),
    ])

    <div class="container-fluid">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-sm table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Account</th>
                            <th class="text-center">Notes</th>
                            <th class="text-end">{{ $reportDate->format('Y') }} YTD</th>
                            <th class="text-end">%</th>
                            <th class="text-end">{{ $priorYearDate->format('Y') }} YTD</th>
                            <th class="text-end">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ([
                            'Revenue',
                            'Cost of sales',
                            'Gross profit',
                            'Selling and marketing expenses',
                            'General and administrative expenses',
                            'Operating income',
                            'Other income and expenses',
                            'Net income before tax',
                            'Provision for income tax',
                            'Net income after tax',
                        ] as $line)
                            <tr class="{{ in_array($line, ['Gross profit', 'Operating income', 'Net income before tax', 'Net income after tax'], true) ? 'fw-bold border-top' : '' }}">
                                <td>{{ $line }}</td>
                                <td class="text-center">&mdash;</td>
                                <td class="text-end">&mdash;</td>
                                <td class="text-end">&mdash;</td>
                                <td class="text-end">&mdash;</td>
                                <td class="text-end">&mdash;</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
