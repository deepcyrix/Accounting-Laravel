<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 8px;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .ar-total-amt {
      font-weight: bold;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
  .page-break {
    page-break-after: auto;
  }

</style>
@include('reports.aging-report.ar-layout')
@livewire('reports.sales-summary-report.report-card', [
  'report_id' => request()->report_id,
  'start_month' => request()->start_month ?? 1,
  'end_month' => request()->end_month ?? 12,
  'start_year' => request()->start_year ?? null,
  'range' => request()->range ?? 5,
  'pdfView' => true,
  'has_breakdowns' => request()->has_breakdowns_pdf ?? false, 
])
