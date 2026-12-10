<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>General Ledger Detail Report</title>
    <style>
        @page {
            size: A3 landscape;
            margin: 10mm;
        }

        body {
            color: #1f2937;
            font-family: Arial, sans-serif;
            font-size: 9px;
        }

        .report-heading {
            margin-bottom: 12px;
        }

        .report-heading h1 {
            color: #153265;
            font-size: 18px;
            margin: 0 0 4px;
        }

        .report-heading p {
            margin: 2px 0;
        }
    </style>
</head>
<body>
    <header class="report-heading">
        <h1>General Ledger Detail</h1>
        <p>{{ $organization->name }}</p>
        <p>{{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}</p>
    </header>

    @include('reports.general-ledger-details.detail.table')

    <style>
        .ledger-detail-scroll {
            max-height: none !important;
            overflow: visible !important;
        }

        .ledger-detail-table {
            border-collapse: collapse;
            font-size: 8px;
            min-width: 0 !important;
            width: 100%;
        }

        .ledger-detail-table th,
        .ledger-detail-table td {
            border: 1px solid #cbd5e1;
            padding: 3px 4px;
        }

        .ledger-detail-table .month-column {
            max-width: none !important;
            min-width: 52px !important;
            width: auto !important;
        }

        .ledger-detail-table thead {
            display: table-header-group;
        }

        .ledger-detail-table thead th {
            background-color: #e3effb;
            position: static !important;
        }

        .ledger-detail-table tbody tr,
        .ledger-detail-table tfoot tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .ledger-detail-table tbody tr.ledger-account-total > * {
            background-color: #e3effb;
            color: #15598f;
        }

        .ledger-detail-table tfoot {
            display: table-row-group;
        }

        .ledger-detail-table tfoot tr.ledger-grand-total > * {
            background-color: #dceafb;
            border-bottom: 4px double #153265;
            color: #153265;
        }
    </style>
</body>
</html>
