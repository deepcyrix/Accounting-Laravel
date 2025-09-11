<div>

  <!-- Table Variant -->
  <div class="table-responsive">
      @livewire('reports.sales-summary-report.report-category-row', [
        // 'category' => $category,
        'categories' => $categories,
        'report_id' => encrypt($report_id),
        'custom_report' => $custom_report,
        'range' => $range,
        'start_month' => $start_month,
        'end_month' => $end_month,
        'start_year' => $start_year,
        'level' => 0,
        'pdfView' => $pdfView,
        'has_breakdowns' => $has_breakdowns,
      ])
  </div>

</div>
