@extends('_layouts.'.userside())

@section('title', 'Statement of Cash Flows')

@section('content')
    @include('reports.financial-statements._draft-header', [
        'statementTitle' => 'Statement of Cash Flows',
        'periodDescription' => 'Comparative balances and changes through '.$reportDate->format('F j, Y'),
        'draftMessage' => 'COA balances are generated from the Balance Sheet; change columns compare each period with the next older period.',
    ])

    <div class="container-fluid">
        @include('reports.financial-report._report-sidebar', ['activeReport' => 'statement-of-cash-flows'])
        @include('reports.financial-report._report-generator', ['activeReport' => 'statement-of-cash-flows'])

        <div class="card">
            <div class="table-responsive">
                @include('reports.financial-statements._cash-flow-statement-table')
            </div>
        </div>
    </div>
@endsection
