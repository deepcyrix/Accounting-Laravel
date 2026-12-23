<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Statement of Financial Position</title>
    <style>
        @page {
            size: A4 {{ count($comparisonPeriods) > 5 ? 'landscape' : 'portrait' }};
            margin: 10mm;
        }

        body {
            color: #000;
            font-family: "Times New Roman", Times, serif;
            font-size: 10px;
        }

        h1 {
            color: #000;
            font-size: 18px;
            margin: 0 0 4px;
        }

        .report-heading {
            margin-bottom: 12px;
        }

        .report-heading p {
            margin: 2px 0;
        }

        .balance-sheet-variance-warning {
            border: 1px solid #666;
            margin-bottom: 12px;
            padding: 8px;
        }

        table {
            border-collapse: collapse;
            font-size: 9px;
            margin-bottom: 12px;
            width: 100%;
        }

        th,
        td {
            border: none;
            padding: 4px 5px;
        }

        th {
            background: transparent;
            text-align: left;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .table-light {
            background: transparent;
        }

        .fw-bold {
            font-weight: bold;
        }

        h2 {
            color: #000;
            font-size: 14px;
            margin: 18px 0 8px;
        }

        .notes-section {
            break-before: page;
            page-break-before: always;
        }

        h3 {
            font-size: 12px;
            margin: 12px 0 6px;
        }

        tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        table {
            min-width: 0 !important;
        }

        * {
            background: transparent !important;
            color: #000 !important;
            font-family: "Times New Roman", Times, serif !important;
        }
    </style>
</head>
<body>
    <header class="report-heading">
        <h1>Statement of Financial Position</h1>
        <p>{{ $organization->name }}</p>
        <p>As of {{ $reportDate->format('F j, Y') }}</p>
    </header>

    @include('reports.financial-statements._balance-sheet-variance-warning')
    @include('reports.financial-statements._balance-sheet-statement-table', ['excelExport' => false])

    @if ($balanceSheetNotes !== [])
        <section class="notes-section">
            <h2>Notes to Financial Statements</h2>
            @include('reports.financial-statements._balance-sheet-notes-tables', ['excelExport' => false])
        </section>
    @endif
</body>
</html>
