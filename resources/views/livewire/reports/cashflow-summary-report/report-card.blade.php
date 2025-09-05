<div>

  <!-- Table Variant -->
  {{-- <div class="card m-3">
    <div class="card-body">
      <div class="table-responsive"> --}}
        {{-- <div id="container">
          <div class="form-table page-break">
          <!-- First Child -->
          coursename and pupils...
          </div>
          <div class="form-table page-break">
          <!-- Second Child -->
          coursename and pupils...
          </div>
          <div class="form-table page-break">
          <!-- Third Child -->
          coursename and pupils...
          </div>
          <div class="form-table page-break">
          <!-- Last Child -->
          coursename and pupils...
          </div>
        </div> --}}
        <div class="table-responsive">
          @livewire('reports.cashflow-summary-report.report-category-row', [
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
      {{-- </div>
    </div>
  </div> --}}

  <!-- Breakdown of the parent goes here -->

</div>
