<div>

  <div class="@if($pdfView == true) card page-break @endif">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter table-fixed-width text-nowrap table-bordered">

      <thead style="background-color: white">
        <tr class="text-end">
          <th class="dtheader text-start">Category</th>
          @foreach ($periods['years'] as $year)
            <th class="dtheader text-end">{{ $year }}</th>
          @endforeach
        </tr>
      </thead>

      <tbody class="text-end">
        @foreach ($categories as $category)
          @php
            $hasChildren = $category->children->isNotEmpty();
          @endphp
          <tr class="{{ $hasChildren ? 'cursor-pointer' : '' }}"
            @if($hasChildren) wire:click="toggle({{ $category->id }})" @endif
          >
            <td class="text-primary text-start fw-normal">
              {{ $category->name }}
              @if($hasChildren && $pdfView == false)
                <br>
                <span class="text-primary form-text">[click to expand]</span>
              @endif
            </td>
            @foreach ($periods['years'] as $year)
              @php
                $amount = $totalsByCategoryYear[$category->id][$year] ?? null;
              @endphp
              <td class="text-end">
                {{ $amount > 0 ? moneyFormat($amount) : '' }}
                <div class="text-primary fs-6">
                  {{ $amount > 0 && $grandTotalPerYear[$year] ? number_format($amount / $grandTotalPerYear[$year] * 100, 2) . '%' : "" }}
                </div>
              </td>
            @endforeach
            
          </tr>
        @endforeach
      </tbody>

      <tfoot class="ar-totals-footer text-end">
        <tr>
          <th class="subheader fs-5 text-end">
            Total
          </th>
          @foreach ($periods['years'] as $year)
            <td class="ar-total fw-bold">
              {{ isset($grandTotalPerYear[$year]) && $grandTotalPerYear[$year] > 0 ? moneyFormat($grandTotalPerYear[$year]) : '' }}
              <div class="text-primary fs-6">
                {{ isset($grandTotalPerYear[$year]) && $grandTotalPerYear[$year] > 0 ? number_format($grandTotalPerYear[$year]/$grandTotalPerYear[$year] * 100, 2). '%' : ""}}
              </div>
            </td>
          @endforeach
        </tr>
      </tfoot>

    </table>
  </div>

  @foreach ($categories as $category)
    @php
      $hasChildren = $category->children->isNotEmpty();
    @endphp
    <div id="breakdown-{{ $category->id }}">
      @if ($pdfView == true)
        @if ($hasChildren && $has_breakdowns)
          <div class="card-header mt-3">
            <h3>{{ $category->name }} Category Breakdown Sample</h3>
          </div>
          <div class="table-responsive">
            @livewire('reports.expense-summary.report-category-row',[
              'report_id' => encrypt($report_id),
              'categories' => $category->children,
              'parent_category' => $category,
              'custom_report' => $custom_report,
              'range' => $range,
              'start_month' => $start_month,
              'end_month' => $end_month,
              'start_year' => $start_year,
              'level' => $level + 1,
              'pdfView' => $pdfView,
              'has_breakdowns' => $has_breakdowns,
            ], key("row-$category->id-$level"))
          </div>
          
        @endif
      @else
        @if ($hasChildren && data_get($showChildren, $category->id))

          <div class="card-header mt-3">
            <h3>{{ $category->name }} Category Breakdown</h3>
          </div>
          <div class="">
            @livewire('reports.expense-summary.report-category-row',[
              'report_id' => encrypt($report_id),
              'categories' => $category->children,
              'parent_category' => $category,
              'custom_report' => $custom_report,
              'range' => $range,
              'start_month' => $start_month,
              'end_month' => $end_month,
              'start_year' => $start_year,
              'level' => $level + 1,
              'pdfView' => $pdfView,
              'has_breakdowns' => $has_breakdowns,
            ], key("row-$category->id-$level"))
          </div>
        
        @endif
      @endif
    </div>
  @endforeach

</div>
