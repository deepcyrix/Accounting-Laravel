<div>
  <div class="@if($pdfView == true) card page-break @endif">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered">

      <thead style="background-color: white">
        <tr class="text-end">
          <th class="dtheader text-start cursor-pointer">
            <!-- Category -->
            Category
          </th>
          <th class="dtheader cursor-pointer text-end">
            Actual Invoice Collections
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">a</span>
          </th>
          <th class="dtheader cursor-pointer text-end">
            Actual Advance Collections
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">b</span>
          </th>
          <th class="dtheader cursor-pointer text-end">
            Actual Other Inflows
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">c</span>
          </th>
          <th class="dtheader cursor-pointer text-end">
            Actual Cash Inflows
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">d = a + b + c </span>
          </th>
          <th class="dtheader cursor-pointer text-end">
            Actual Disbursements
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">e</span>
          </th>
          <th id="grand-totalx" class="dtheader sorter-1 cursor-pointer text-end">
            Net Cash Flow <span class='ms-1 text-green'>+</span>/<span class='text-pink'>(-)</span>
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow = d - e </span>
          </th>
          <th class="dtheader">
            Expected Inflows
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">g</span>
          </th>
          <th class="dtheader">
            Expected Outflows
            <br>
            <span class="text-muted fw-normal fw-4 text-lowercase">h</span></th>
          <th id="grand-total" class="dtheader sorter-1">
            Cash Flow forecast
            <br>
            <span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><br><span class="text-muted fw-normal fw-4 text-lowercase">Cash Flow Forecast (i) = (f + g) - h </span>
          </th>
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
              {{-- @if($hasChildren)
                <i class="ti ti-layout-navbar-expand"></i>
              @endif --}}
              {{ $category->name }}
              @if($hasChildren && $pdfView == false)
                <br>
                <span class="text-primary form-text">[click to expand]</span>
              @endif
            </td>
            <!-- Actual Invoice Collections -->
            <td>
              {{ moneyFormat($actual_invoice_collections[$category->id], true) }}
              <div class="text-primary fs-6">
                {{ $grand_total_invoice_actuals > 0? decimalToPercent($actual_invoice_collections[$category->id] / $grand_total_invoice_actuals) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Actual Advance Collections -->
            <td>
              {{ moneyFormat($actual_receipts[$category->id], true) }}
              <div class="text-primary fs-6">
                {{ $grand_total_receipt_actuals > 0 ? decimalToPercent($actual_receipts[$category->id] / $grand_total_receipt_actuals) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Actual Other Inflows -->
            <td>
              {{ moneyFormat($actual_other_inflows[$category->id], true) }}
              <div class="text-primary fs-6">
                {{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($actual_other_inflows[$category->id] / $grand_total_other_inflow_actuals) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Actual Cash Inflows -->
            <td>
              {{ moneyFormat($actual_cash_inflows[$category->id], true) }}
              <div class="text-primary fs-6">
                {{ $grand_actual_cash_inflows > 0 ? decimalToPercent($actual_cash_inflows[$category->id] / $grand_actual_cash_inflows) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Actual Disbursements -->
            <td>
              @if($actual_disbursements[$category->id] != 0)
                ({{ moneyFormat($actual_disbursements[$category->id], true) }})
              @endif
              <div class="text-primary fs-6">
                {{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($actual_disbursements[$category->id] / $grand_total_payment_request_actuals) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Net Cash Flow -->
            <td>
              <div class="ar-total-amt text-{{ repColor($net_cash_flow[$category->id]) }}">
                @if($net_cash_flow[$category->id] > 0)
                  {{ moneyFormat($net_cash_flow[$category->id], true) }}
                @else
                  @if($net_cash_flow[$category->id] == 0)
                    0
                  @else
                    ({{ moneyFormat(abs($net_cash_flow[$category->id]), true) }})
                  @endif
                @endif
              </div>
              <div class="text-primary fs-6 fw-bold">
                {{ $grand_net_flow > 0 ? decimalToPercent($net_cash_flow[$category->id] / $grand_net_flow) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Expected Inflows -->
            <td>
              {{ moneyFormat($forecast_cash_inflows[$category->id]) }}
              <div class="text-primary fs-6">
                {{ $grand_expected_inflows > 0 ? decimalToPercent($forecast_cash_inflows[$category->id] / $grand_expected_inflows) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Expected Outflows -->
            <td>
              @if($forecast_cash_outflows[$category->id] > 0)
                ({{ moneyFormat($forecast_cash_outflows[$category->id]) }})
              @else
              0
              @endif
              <div class="text-primary fs-6">
                {{ $grand_expected_outflows > 0 ? decimalToPercent($forecast_cash_outflows[$category->id] / $grand_expected_outflows) : decimalToPercent(0) }}
              </div>
            </td>
            <!-- Cash Flow Forecat -->
            <td>
              <div class="ar-total-amt text-{{ repColor($forecast_cash_flow[$category->id]) }}">
                @if($forecast_cash_flow[$category->id] > 0)
                  {{ moneyFormat($forecast_cash_flow[$category->id]) }}
                @else
                  @if($forecast_cash_flow[$category->id] == 0)
                    0
                  @else
                    ({{ moneyFormat(abs($forecast_cash_flow[$category->id])) }})
                  @endif
                @endif
              </div>
              <div class="text-primary fs-6 fw-bold">
                {{ $grand_cash_flow_forecast > 0 ? decimalToPercent($forecast_cash_outflows[$category->id] / $grand_cash_flow_forecast) : decimalToPercent(0) }}
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>

      <tfoot class="ar-totals-footer text-end">
        <tr>

          <td class="subheader fs-5">
            TOTAL <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
          </td>
          <!-- Actual Invoice Collections -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_total_invoice_actuals) }}">
              {{ moneyFormat($grand_total_invoice_actuals) }}
            </div>
            <div class="text-primary fs-6">
              {{ $grand_total_invoice_actuals > 0 ? decimalToPercent($grand_total_invoice_actuals / $grand_total_invoice_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Actual Advance Collections -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_total_receipt_actuals) }}">
              {{ moneyFormat($grand_total_receipt_actuals) }}
            </div>
            <div class="text-primary fs-6">
              {{ $grand_total_receipt_actuals > 0 ? decimalToPercent($grand_total_receipt_actuals / $grand_total_receipt_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Actual Other Inflows -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_total_other_inflow_actuals) }}">
              {{ moneyFormat($grand_total_other_inflow_actuals) }}
            </div>
            <div class="text-primary fs-6">
              {{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($grand_total_other_inflow_actuals / $grand_total_other_inflow_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Actual Cash Inflows -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_actual_cash_inflows) }}">
              {{ moneyFormat($grand_actual_cash_inflows) }}
            </div>
            <div class="text-primary fs-6">
              {{ $grand_actual_cash_inflows > 0 ? decimalToPercent($grand_actual_cash_inflows / $grand_actual_cash_inflows) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Actual Disbursements -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-danger">
              {{ moneyFormat($grand_total_payment_request_actuals) }}
            </div>
            <div class="text-primary fs-6">
              {{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($grand_total_payment_request_actuals / $grand_total_payment_request_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Actual Net Cash Flow -->
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_net_flow) }}">
              @if($grand_net_flow > 0)
                {{ moneyFormat($grand_net_flow) }}
              @else
                {{ $grand_net_flow == 0? '0': '('. moneyFormat(abs($grand_net_flow)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_net_flow > 0 ? decimalToPercent($grand_net_flow / $grand_net_flow) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Expected Inflows -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_expected_inflows) }}">
              @if($grand_expected_inflows > 0)
                {{ moneyFormat($grand_expected_inflows) }}
              @else
                {{ $grand_expected_inflows == 0? '0': '('. moneyFormat(abs($grand_expected_inflows)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_expected_inflows > 0 ? decimalToPercent($grand_expected_inflows / $grand_expected_inflows) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Expected Outflows -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_expected_outflows) }}">
              @if($grand_expected_outflows > 0)
                {{ moneyFormat($grand_expected_outflows) }}
              @else
                {{ $grand_expected_outflows == 0? '0': '('. moneyFormat(abs($grand_expected_outflows)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_expected_outflows > 0 ? decimalToPercent($grand_expected_outflows / $grand_expected_outflows) : decimalToPercent(0) }}
            </div>
          </td>
          <!-- Cash Flow Forecast -->
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_cash_flow_forecast) }}">
              @if($grand_cash_flow_forecast > 0)
                {{ moneyFormat($grand_cash_flow_forecast) }}
              @else
                {{ $grand_cash_flow_forecast == 0? '0': '('. moneyFormat(abs($grand_cash_flow_forecast)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_cash_flow_forecast > 0 ? decimalToPercent($grand_cash_flow_forecast / $grand_cash_flow_forecast) : decimalToPercent(0) }}
            </div>
          </td>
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
            @livewire('reports.rolling-cash-flow.report-category-row',[
              'report_id' => encrypt($report_id),
              'categories' => $category->children,
              'parent_category' => $category,
              'custom_report' => $custom_report,
              'reportDate' => $reportDate,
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
            @livewire('reports.rolling-cash-flow.report-category-row',[
              'report_id' => encrypt($report_id),
              'categories' => $category->children,
              'parent_category' => $category,
              'custom_report' => $custom_report,
              'reportDate' => $reportDate,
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

@script
<script> 
  window.addEventListener('scroll-to-breakdown', event => { 
    // const el = $("#".event.detail[0].id); 
    const el = document.getElementById(event.detail[0].id); 

    if (el) { 
      el.scrollIntoView({ 
        behavior: 'smooth', 
        block: 'start' 
        }); 
    } 
  }); 
</script>
@endscript
