<div>
  {{-- @if ($pdfView == false) --}}
    <!-- Loading Indicator -->
    {{-- <div class="text-center">
      <div class="text-center" wire:loading>
        <div class="spinner-grow text-blue" role="status"></div><br>
        <span>Loading..</span>
      </div>
    </div> --}}
  {{-- @endif --}}

  <!-- Table Variant -->
  <div class="card m-3">
    <div class="card-body">
      <div class="table-responsive">
          @livewire('reports.sales-summary-report.report-category-row', [
            // 'category' => $category,
            'categories' => $categories,
            'report_id' => encrypt($report_id),
            'custom_report' => $custom_report,
            'groupedSales' => $groupedSales,
            'yearlyTotals' => $yearlyTotals,
            'periods' => $periods,
            'level' => 0,
            'pdfView' => $pdfView,
            'has_breakdowns' => $has_breakdowns,
          ])
      </div>
    </div>
  </div>

  @if ($pdfView == true && $has_breakdowns == true)
    
    @foreach ($categories as $category)
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            @livewire('reports.sales-summary-report.report-parent-breakdown-table',[
              'report_id' => encrypt($report_id),
              'categories' => $category->children,
              'parent_category' => $category,
              'groupedSales' => $groupedSales,
              'yearlyTotals' => $yearlyTotals,
              'periods' => $periods,
              'pdfView' => $pdfView,
            ])
          </div>
        </div>
      </div>
    @endforeach
    
  @endif
  

  <!-- Card Variant -->

  {{-- <div class="">
    @foreach ($categories as $category)
      @livewire('reports.sales-summary-report.report-category-row', [
        'category' => $category,
        'report_id' => encrypt($report_id),
        'groupedSales' => $groupedSales,
        'yearlyTotals' => $yearlyTotals,
        'periods' => $periods,
        'level' => 0,
      ], key($category->id))
    @endforeach
  </div>

  <div class="mb-4">
    <div class="card shadow-sm border border-primary">
      <div class="card-header d-flex justify-content-between align-items-center">
        <strong class="ms-3">Total</strong>
        
        <div class="d-flex">
          @foreach ($periods['years'] as $year)
            @php
              $amount = $yearlyTotals[$year] ?? 0;
            @endphp
            <div class="text-end me-5">
              <strong>{{ $amount > 0 ? moneyFormat($amount) : '-' }}</strong><br>
              <div class="text-muted fs-6">
                {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? number_format($yearlyTotals[$year]/$yearlyTotals[$year] * 100, 2). '%' : ""}}
              </div>
              <small class="text-primary">{{ $year }}</small>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div> --}}

</div>
