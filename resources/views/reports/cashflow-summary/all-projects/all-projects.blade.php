@push('styles')
  <style>
    .table-responsive {
      background-color: white;
      box-shadow: 0px 2px 5px rgba(17, 17, 26, 0.1);
    }

    .wrap-requestor {
      white-space: normal !important;
      word-break: break-word;
      min-width: 280px;
    }
  </style>
@endpush

<h3 class="fw-normal mt-3 mb-3">Cash Flow Summary (All Projects - As of {{ date('F d, Y', strtotime($endDate)) }})</h3>
<div class="card mt-3 mb-4">
  <div class="table-responsive">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered">
      <thead style="background-color: white">
        <tr class="text-end">
          <th class="dtheader text-start cursor-pointer">
            {{-- Projects --}}
            @sortablelink('name', 'Project')
          </th>
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualInvoiceCollection" label=" Actual Invoice Collections" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">a</span>
          </th>
          {{-- <th class="dtheader cursor-pointer">Actual Invoice CWT<i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">a</span></th> --}}
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualOtherInflow" label=" Actual Other Inflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">b</span>
          </th>
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualCashInflow" label=" Actual Cash Inflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">c = a + b </span>
          </th>
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualDisbursement" label=" Actual Disbursements" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">d</span>
          </th>
          <th id="grand-totalx" class="dtheader sorter-1 cursor-pointer">
            <x-sortable-custom column="getNetCashFlow" label="Net Cash Flow <span class='ms-1 text-green'>+</span>/<span class='text-pink'>(-)</span>" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow = c - d </span>
          </th>
        </tr>
      </thead>
      <tbody class="text-end">
        @foreach($projects as $project)
          <tr>
            {{-- Projects --}}
            <td class="wrap-requestor">
              <a href="{{ route('portal.projects.show', encrypt($project->code)) }}" target="_blank">
                {{ $project->name }}
              </a>
            </td>
            {{-- Actual Invoice Collections --}}
            <td data-value="{{ $actual_invoice_collections[$project->id] }}">
              {{ numReport($actual_invoice_collections[$project->id]) }}
              <div class="text-primary fs-6">
                {{ $sumActualInvoiceCollections > 0? decimalToPercent($actual_invoice_collections[$project->id] / $sumActualInvoiceCollections) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Actual Other Inflows --}}
            <td data-value="{{ $actual_other_inflows[$project->id] }}">
              {{ numReport($actual_other_inflows[$project->id]) }}
              <div class="text-primary fs-6">
                {{ $sumActualOtherInflow > 0 ? decimalToPercent($actual_other_inflows[$project->id] / $sumActualOtherInflow) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Actual Cash Inflows --}}
            <td data-value="{{ $actual_cash_inflows[$project->id] }}">
              {{ numReport($actual_cash_inflows[$project->id]) }}
              <div class="text-primary fs-6">
                {{ $sumActualCashInflow > 0 ? decimalToPercent($actual_cash_inflows[$project->id] / $sumActualCashInflow) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Actual Disbursements --}}
            <td data-value="
            {{ $actual_disbursements[$project->id] }}
            ">
              {{ moneyFormat($actual_disbursements[$project->id], true) }}
              <div class="text-primary fs-6">
                {{ $sumActualDisbursements > 0 ? decimalToPercent($actual_disbursements[$project->id] / $sumActualDisbursements) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Net Cash Flow --}}
            <td id="grand-total" class="text-end" data-value="
            {{ $net_cash_flow[$project->id] }}
            ">
              <div class="ar-total-amt text-{{ repColor($net_cash_flow[$project->id]) }}">
                @if($net_cash_flow[$project->id] > 0)
                  {{ numReport($net_cash_flow[$project->id]) }}
                @else
                  @if($net_cash_flow[$project->id] == 0)
                    0
                  @else
                    ({{ numReport(abs($net_cash_flow[$project->id])) }})
                  @endif
                @endif
              </div>
              <div class="text-primary fs-6 fw-bold">
                {{ $sumNetCashFlow > 0 ? decimalToPercent($net_cash_flow[$project->id] / $sumNetCashFlow) : decimalToPercent(0) }}
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        <tr>
          {{-- Projects --}}
          <td class="subheader fs-5">
           TOTAL <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
          </td>
          {{-- Actual Invoice Collections --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualInvoiceCollections) }}">{{ numReport($sumActualInvoiceCollections) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualInvoiceCollections > 0 ? decimalToPercent($sumActualInvoiceCollections / $sumActualInvoiceCollections) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Other Inflows --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualOtherInflow) }}">{{ numReport($sumActualOtherInflow) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualOtherInflow > 0 ? decimalToPercent($sumActualOtherInflow / $sumActualOtherInflow) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Cash Inflows --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualCashInflow) }}">{{ numReport($sumActualCashInflow) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualCashInflow > 0 ? decimalToPercent($sumActualCashInflow / $sumActualCashInflow) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Disbursements --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualDisbursements) }}">{{ numReport($sumActualDisbursements) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualDisbursements > 0 ? decimalToPercent($sumActualDisbursements / $sumActualDisbursements) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Net Cash Flow --}}
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumNetCashFlow) }}">
              @if($sumNetCashFlow > 0)
                {{ numReport($sumNetCashFlow) }}
              @else
                {{ $sumNetCashFlow == 0? '0': '('. numReport(abs($sumNetCashFlow)) .')' }}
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
</div>

@push('scripts')
{{-- <script src="{{ asset('doi/js/scripts/interface/plugins/sortable.min.js') }}"></script> --}}
<script defer>
  $(document).ready(function() {
    $('.sorter-1').trigger('click');
  });
</script>
@endpush
