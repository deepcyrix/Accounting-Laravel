@extends('_layouts.'.userside())

@section('title', 'Statement of Changes in Equity')

@section('content')
    @include('reports.financial-statements._draft-header', [
        'statementTitle' => 'Statement of Changes in Equity',
        'periodDescription' => 'For the period '.$startDate->format('F j, Y').' to '.$reportDate->format('F j, Y'),
    ])

    <div class="container-fluid">
        @include('reports.financial-report._report-sidebar', ['activeReport' => 'statement-of-changes-in-equity'])

        @include('reports.financial-report._report-generator', ['activeReport' => 'statement-of-changes-in-equity'])
        <div class="card">
            <div class="table-responsive">
                <table class="table table-sm table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Equity movement</th>
                            @foreach ($comparisonPeriods as $period)
                                <th class="text-end">{{ $period['label'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-light fw-bold"><td colspan="{{ 1 + count($comparisonPeriods) }}">CAPITAL STOCK</td></tr>
                        <tr><td>Authorized capital stock</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr class="fw-bold"><td>Subscribed and paid-up capital</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr><td>Balance at beginning of period</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr><td>Capital contributions / issuances</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr class="fw-bold border-top"><td>Balance at end of period</td>@include('reports.financial-statements._period-placeholder-cells')</tr>

                        <tr class="table-light fw-bold"><td colspan="{{ 1 + count($comparisonPeriods) }}">RETAINED EARNINGS</td></tr>
                        <tr><td>Balance at beginning of period</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr><td>Net income / (loss) for the period</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr><td>Prior-period adjustments</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr><td>Dividends / distributions</td>@include('reports.financial-statements._period-placeholder-cells')</tr>
                        <tr class="fw-bold border-top"><td>Balance at end of period</td>@include('reports.financial-statements._period-placeholder-cells')</tr>

                        <tr class="table-light fw-bold">
                            <td>TOTAL EQUITY</td>
                            @include('reports.financial-statements._period-placeholder-cells')
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
