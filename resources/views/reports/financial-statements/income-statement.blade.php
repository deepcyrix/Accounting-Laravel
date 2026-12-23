@extends('_layouts.'.userside())

@section('title', 'Income Statement')

@section('content')
    @include('reports.financial-statements._draft-header', [
        'statementTitle' => 'Statement of Profit or Loss',
        'periodDescription' => 'For the period '.$startDate->format('F j, Y').' to '.$reportDate->format('F j, Y'),
    ])

    <div class="container-fluid">
        @include('reports.financial-report._report-sidebar', ['activeReport' => 'income-statement'])

        <div class="d-flex justify-content-end mb-3">
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                    <i class="ti ti-file-export me-2 icon"></i> Export
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#income-statement-excel-export">
                        <i class="ti ti-file-type-xls icon me-2"></i> Excel
                    </a>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#income-statement-pdf-export">
                        <i class="ti ti-file-type-pdf icon me-2"></i> PDF
                    </a>
                </div>
            </div>
        </div>
        @include('reports.financial-report._report-generator', ['activeReport' => 'income-statement'])
        
        @include('reports.financial-statements._income-statement-account-order')
        <div class="card">
            <div class="table-responsive">
                @include('reports.financial-statements._income-statement-statement-table', ['excelExport' => false])
            </div>
        </div>

        @if ($incomeStatementNotes !== [])
            <div class="card mt-3">
                <div class="card-header">
                    <h2 class="card-title mb-0">Notes to Financial Statements</h2>
                </div>
                <div class="card-body">
                    @include('reports.financial-statements._income-statement-notes-tables')
                </div>
            </div>
        @endif
    </div>
@endsection

@section('modals')
    @include('_partials.modals.export', [
        'modal_id' => 'income-statement-excel-export',
        'url' => route('portal.financial-reports.income-statement.exportExcel', request()->only(['period', 'year', 'quarter', 'month', 'compare_periods', 'coa_level'])),
        'file_type' => 'xlsx',
        'note_message' => 'The .xlsx extension will be added to the file name.',
    ])

    @include('_partials.modals.pdf-export', [
        'modal_id' => 'income-statement-pdf-export',
        'url' => route('portal.financial-reports.income-statement.generatePdf', request()->only(['period', 'year', 'quarter', 'month', 'compare_periods', 'coa_level'])),
    ])
@endsection
