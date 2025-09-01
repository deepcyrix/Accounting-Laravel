<div>
  {{-- @php
    $indent = $level * 1.5;
    $hasChildren = $childrens->isNotEmpty();
  @endphp --}}

  <!-- Table Variant Option 2 -->
  <table class="table card-table table-fixed-width table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader">{{ $custom_report->label_name }}</th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">{{ $year }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @foreach ($categories as $category)
        @php
          $hasChildren = $category->children->isNotEmpty();
        @endphp
        <tr>
          <td class="text-primary">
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
            <td class="text-end">
              {{ $amount > 0 ? moneyFormat($amount) : '' }}
              <div class="text-primary fs-6">
                {{ $amount > 0 && $yearlyTotals[$year] ? number_format($amount / $yearlyTotals[$year] * 100, 2) . '%' : "" }}
              </div>
            </td>
          @endforeach
        </tr>

        @if ($pdfView == false)
          <tr class="collapse accordion-allocation-table" id="collapse-{{ $report_id }}-{{ $category->code }}">
            <td colspan="{{ count($periods['years']) + 1 }}">
              @if ($hasChildren)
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
                      ])
                    </div>
                  </div>
                </div>
              @endif
            </td>
          </tr>
        @endif
        
      @endforeach
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr>
        <th class="subheader fs-5 text-end">
          Total
        </th>
        @foreach ($periods['years'] as $year)
          <td class="ar-total fw-bold">
            {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? moneyFormat($yearlyTotals[$year]) : '' }}
            <div class="text-primary fs-6">
              {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? number_format($yearlyTotals[$year]/$yearlyTotals[$year] * 100, 2). '%' : ""}}
            </div>
          </td>
        @endforeach
      </tr>
    </tfoot>
  </table>

  <!-- Card Variant -->
  {{-- <div class="mb-3 ms-{{ $level * 3 }}">
    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <!-- <div class="d-flex align-items-center"> -->
          @if ($hasChildren)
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
          
        <!-- </div> -->

        <div class="d-flex"></div>

        <div class="d-flex">
          @foreach ($periods['years'] as $year)
            @php
              $amount = $groupedSales[$category->code][$year] ?? null;
            @endphp
            <div class="text-end me-5">
              <strong>{{ $amount > 0 ? moneyFormat($amount) : '-' }}</strong><br>
              <small class="text-muted">
                {{ $amount > 0 && $yearlyTotals[$year] 
                  ? number_format($amount / $yearlyTotals[$year] * 100, 2) . '%' 
                  : '' 
                }}
              </small>
              <div class="text-primary">{{ $year }}</div>
            </div>
          @endforeach
        </div>

      </div>

      @if ($hasChildren)
        <div id="collapse-{{ $report_id }}-{{ $category->code }}" class="collapse show">
          <div class="card-body">
            @foreach ($childrens as $child)
              @livewire('reports.sales-summary-report.report-category-row', [
                'category' => $child,
                'report_id' => encrypt($report_id),
                'groupedSales' => $groupedSales,
                'yearlyTotals' => $yearlyTotals,
                'periods' => $periods,
                'level' => $level + 1,
              ], key($child->id))
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </div> --}}


</div>
