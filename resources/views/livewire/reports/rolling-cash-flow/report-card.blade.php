<div>

  <!-- Table Variant -->
  <div class="table-responsive">
    @livewire('reports.rolling-cash-flow.report-category-row', [
      // 'category' => $category,
      'categories' => $categories,
      'report_id' => encrypt($report_id),
      'custom_report' => $custom_report,
      'reportDate' => $reportDate,
      'level' => 0,
      'pdfView' => $pdfView,
      'has_breakdowns' => $has_breakdowns,
    ])
  </div>

  <!-- Breakdown of the parent goes here -->

</div>
