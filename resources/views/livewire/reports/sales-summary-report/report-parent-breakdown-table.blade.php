<div>
  <table class="table card-table table-fixed-width table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader">
          Breakdown of <b> {{ $parent_category->name }} </b>
        </th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-center">
            {{ $year }}
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @foreach ($categories as $category)
        @php
          $hasChildren = $category->children->isNotEmpty();
        @endphp
        <tr>
          <td class="text-primary text-center">
            @if ($hasChildren && $pdfView == false)
              <button 
                class="d-flex align-items-center w-100 border-0 bg-transparent px-3 py-2" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#collapse-{{ $report_id }}-{{ $category->code }}"
                aria-expanded="false"
                aria-controls="collapse-{{ $category->code }}">

                <!-- Toggle Icon Left -->
                <span class="me-2">
                  <i class="ti ti-chevron-down"></i>
                </span>

                <!-- Text Right -->
                <span class="text-primary">
                  {{ $category->name }}
                </span>
              </button>

            @else
              <div class="text-primary">
                {{ $category->name }}
              </div>
            @endif
          </td>

          @foreach ($periods['years'] as $year)
            @php
              $amount = $groupedSales[$category->code][$year] ?? null;
            @endphp
            <td class="text-center">
              {{ $amount > 0 ? moneyFormat($amount) : '' }}
              <div class="text-primary fs-6">
                {{ $amount > 0 && $yearlyTotals[$year] ? number_format($amount / $yearlyTotals[$year] * 100, 2) . '%' : "" }}
              </div>
            </td>
          @endforeach
        </tr>

        <tr class="collapse accordion-allocation-table" id="collapse-{{ $report_id }}-{{ $category->code }}">
          <td colspan="{{ count($periods['years']) + 1 }}">
            @if ($hasChildren)
              <div class="card">
                <div class="card-body">
                  <div class="table-responsive">
                    @livewire('reports.sales-summary-report.report-parent-breakdown-table',[
                      'categories' => $category->children,
                      'parent_category' => $category,
                      'custom_report' => $custom_report,
                      'groupedSales' => $groupedSales,
                      'yearlyTotals' => $yearlyTotals,
                      'periods' => $periods,
                      'pdfView' => $pdfView
                    ])
                  </div>
                </div>
              </div>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
