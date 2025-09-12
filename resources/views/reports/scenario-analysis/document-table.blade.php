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
    page-break-before: always;
  }

</style>
@include('reports.aging-report.ar-layout')
<div section="rolling-cf">
  @livewire(
    'reports.scenario-analysis-report.summary-card',
    [
        'scenario_id' => request()->scenario_id,
        'date' => request()->report_date ?? date('m/d/Y'),
        'period' => request()->period ?? 'daily',
        'pdfView' => true,
        'categories' => request()->categories
      ]
  )
  @if (request()->has_breakdowns)
    @livewire(
      'reports.scenario-analysis-report.other-inflow-tab',
      [
          'scenario_id' => request()->scenario_id,
          'date' => request()->report_date ?? date('m/d/Y'),
          'period' => request()->period ?? 'daily',
          'categories' => request()->categories ?? [],
          'pdfView' => true,
        ]
    )
    @livewire(
      'reports.scenario-analysis-report.budget-allocation-tab',
      [
          'scenario_id' => request()->scenario_id,
          'date' => request()->report_date ?? date('m/d/Y'),
          'period' => request()->period ?? 'daily',
          'categories' => request()->categories ?? [],
          'pdfView' => true,
        ]
    )
    
  @endif
  
</div>