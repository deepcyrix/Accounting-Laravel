<div>

  {{-- <div class="card m-3">
    <div class="card-body"> --}}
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
                    {{ $sumActualInvoiceCollections > 0? decimalToPercent($actual_invoice_collections[$category->id] / $sumActualInvoiceCollections) : decimalToPercent(0) }}
                  </div>
                </td>
                <!-- Actual Advance Collections -->
                <td>
                  {{ moneyFormat($actual_receipts[$category->id], true) }}
                  <div class="text-primary fs-6">
                    {{ $sumActualReceipts > 0? decimalToPercent($actual_receipts[$category->id] / $sumActualReceipts) : decimalToPercent(0) }}
                  </div>
                </td>
                <!-- Actual Other Inflows -->
                <td>
                  {{ moneyFormat($actual_other_inflows[$category->id], true) }}
                  <div class="text-primary fs-6">
                    {{ $sumActualOtherInflow > 0 ? decimalToPercent($actual_other_inflows[$category->id] / $sumActualOtherInflow) : decimalToPercent(0) }}
                  </div>
                </td>
                <!-- Actual Cash Inflows -->
                <td>
                  {{ moneyFormat($actual_cash_inflows[$category->id], true) }}
                  <div class="text-primary fs-6">
                    {{ $sumActualCashInflow > 0 ? decimalToPercent($actual_cash_inflows[$category->id] / $sumActualCashInflow) : decimalToPercent(0) }}
                  </div>
                </td>
                <!-- Actual Disbursements -->
                <td>
                  @if($actual_disbursements[$category->id] != 0)
                    ({{ moneyFormat($actual_disbursements[$category->id], true) }})
                  @endif
                  <div class="text-primary fs-6">
                    {{ $sumActualDisbursements > 0 ? decimalToPercent($actual_disbursements[$category->id] / $sumActualDisbursements) : decimalToPercent(0) }}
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
                    {{ $sumNetCashFlow > 0 ? decimalToPercent($net_cash_flow[$category->id] / $sumNetCashFlow) : decimalToPercent(0) }}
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
                <div class="ar-total-amt text-{{ repColor($sumActualInvoiceCollections) }}">{{ moneyFormat($sumActualInvoiceCollections) }}</div>
                <div class="text-primary fs-6">
                  {{ $sumActualInvoiceCollections > 0 ? decimalToPercent($sumActualInvoiceCollections / $sumActualInvoiceCollections) : decimalToPercent(0) }}
                </div>
              </td>
              <!-- Actual Advance Collections -->
              <td class="ar-total fw-bold">
                <div class="ar-total-amt text-{{ repColor($sumActualReceipts) }}">{{ moneyFormat($sumActualReceipts) }}</div>
                <div class="text-primary fs-6">
                  {{ $sumActualReceipts > 0 ? decimalToPercent($sumActualReceipts / $sumActualReceipts) : decimalToPercent(0) }}
                </div>
              </td>
              <!-- Actual Other Inflows -->
              <td class="ar-total fw-bold">
                <div class="ar-total-amt text-{{ repColor($sumActualOtherInflow) }}">{{ moneyFormat($sumActualOtherInflow) }}</div>
                <div class="text-primary fs-6">
                  {{ $sumActualOtherInflow > 0 ? decimalToPercent($sumActualOtherInflow / $sumActualOtherInflow) : decimalToPercent(0) }}
                </div>
              </td>
              <!-- Actual Cash Inflows -->
              <td class="ar-total fw-bold">
                <div class="ar-total-amt text-{{ repColor($sumActualCashInflow) }}">{{ moneyFormat($sumActualCashInflow) }}</div>
                <div class="text-primary fs-6">
                  {{ $sumActualCashInflow > 0 ? decimalToPercent($sumActualCashInflow / $sumActualCashInflow) : decimalToPercent(0) }}
                </div>
              </td>
              <!-- Actual Disbursements -->
              <td class="ar-total fw-bold">
                <div class="ar-total-amt text-danger">{{ moneyFormat($sumActualDisbursements) }}</div>
                <div class="text-primary fs-6">
                  {{ $sumActualDisbursements > 0 ? decimalToPercent($sumActualDisbursements / $sumActualDisbursements) : decimalToPercent(0) }}
                </div>
              </td>
              <!-- Actual Net Cash Flow -->
              <td id="grand-total" class="ar-total fw-bold">
                <div class="ar-total-amt text-{{ repColor($sumNetCashFlow) }}">
                  @if($sumNetCashFlow > 0)
                    {{ moneyFormat($sumNetCashFlow) }}
                  @else
                    {{ $sumNetCashFlow == 0? '0': '('. moneyFormat(abs($sumNetCashFlow)) .')' }}
                  @endif
                </div>
                <div class="text-primary fs-6">
                  {{ $sumNetCashFlow > 0 ? decimalToPercent($sumNetCashFlow / $sumNetCashFlow) : decimalToPercent(0) }}
                </div>
              </td>

            </tr>
          </tfoot>

        </table>
      </div>
    {{-- </div>
  </div> --}}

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
              @livewire('reports.cashflow-summary-report.report-category-row',[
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
              @livewire('reports.cashflow-summary-report.report-category-row',[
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

