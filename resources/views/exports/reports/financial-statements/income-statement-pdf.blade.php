<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Statement of Profit or Loss</title>
    <style>
        @page {
            size: A4 landscape;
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

        table {
            min-width: 0 !important;
        }

        td[style*="border-top: 2px solid #6c757d"] {
            border-color: #000 !important;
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
            color: #153265;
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

        * {
            background: transparent !important;
            color: #000 !important;
            font-family: "Times New Roman", Times, serif !important;
        }
    </style>
</head>
<body>
    <header class="report-heading">
        <h1>Statement of Profit or Loss</h1>
        <p>{{ $organization->name }}</p>
        <p>For the period {{ $startDate->format('F j, Y') }} to {{ $reportDate->format('F j, Y') }}</p>
        <p>COA Level {{ $coaLevel }}</p>
    </header>

    @include('reports.financial-statements._income-statement-statement-table', ['excelExport' => false])

    @if ($incomeStatementNotes !== [])
        <section class="notes-section">
            <h2>Notes to Financial Statements</h2>
            @include('reports.financial-statements._income-statement-notes-tables', ['excelExport' => false])
        </section>
    @endif
</body>
</html>
