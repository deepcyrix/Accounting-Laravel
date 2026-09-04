<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 0.5rem;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }

  .dtheader {
    max-width: 100px;
    /* overflow: hidden; */
    word-wrap: break-word; 
    white-space: normal;
  }
  

  .ar-total {
    text-align: right;
  }
</style>

<div class="card mb-3" id="form-printable">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable" style="font-size: 15px;">
      <thead>
        <tr class="text-end py-1">
          <th class="dtheader">Date</th>
          <th class="dtheader">Actual Invoice Collection</th>
          <th class="dtheader">Actual Other Inflows</th>
          <th class="dtheader">Actual Cash Inflows</th>
          <th class="dtheader">Actual Disbursements</th>
          <th class="dtheader">Net Cash Flow Positive / (Negative)</th>
          
          {{-- @foreach($dateRanges as $date)
            <th class="dtheader">{{ date($headerFormats[$period], strtotime($date)) }}</th>
          @endforeach --}}
        </tr>
      </thead>
      <tbody class="text-end" style="text-align:center;">
        @foreach($dateRanges as $index => $date)
          <tr>
            @php
              $headerFormats = [
                'daily' => 'M d',
                'weekly' => 'M d',
                'monthly' => 'M Y',
                'quarterly' => 'M Y',
                'annually' => 'Y'
            ];
            @endphp
            <td style="text-align: left">{{ date($headerFormats[$period], strtotime($date)) }}</td>
            <td>{{ numReport($actual_invoice_collections[$date]) }}</td>
            <td>
              {{ numReport($actual_other_inflows[$date]) }}
            </td>
            <td>
              {{ numReport($sumActualInflows[$date]) }}
            </td>
            @if($disbursements[$date] > 0)
              <td>
                ({{ numReport($disbursements[$date]) }})
              </td>
            @else
              <td></td>
            @endif

            @php
              $currentNet = $net_cash_flow[$date];
              $previousNet = $index > 0 ? $net_cash_flow[$dateRanges[$index - 1]] : null;
              $isPositive = $currentNet > 0;
              $isIncrease = $index == 0 || ($index > 0 && $currentNet > $previousNet);
              $textClass = $isPositive ? ($isPositive ? 'text-green' : 'text-pink') : 'text-yellow';
            @endphp
            <td class="ar-total fw-bold" style="text-align: right">
              <span class="{{ $textClass }}">
                @if($isPositive)
                  {{ $isPositive ? numReport($currentNet) : '(' . numReport($currentNet) . ')' }}
                @else
                  {{ numReport($currentNet) }}
                @endif
              </span>
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot class="ar-totals-footer fw-bolds-footer text-end">
        <tr>
          <td class="subheader fs-5 text-start ps-4 ar-total fw-bowld">
            T o t a l
          </td>
          <td class="ar-total fw-bowld">
            {{ format2Dec(array_sum($actual_invoice_collections)) }}
          </td>
          <td class="ar-total fw-bowld">
            {{ format2Dec(array_sum($actual_other_inflows)) }}
          </td>
          <td class="ar-total fw-bowld">
            {{ format2Dec(array_sum($sumActualInflows)) }}
          </td>
          <td class="ar-total fw-bowld">
            {{ format2Dec(array_sum($disbursements)) }}
          </td>
          <td class="ar-total fw-bowld">
            {{ format2Dec(array_sum($net_cash_flow)) }}
          </td>
        </tr>
      </tfoot>
    </table>
  </div>

  <div id="sched-1">
    <h3 class="fw-normal">Schedule 1: Actual Invoice Collections</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table id="tbl-expInf" class="table card-table table-vcenter">
          <thead>
            <tr>
              {{-- <th class="dtheader">Project/Client Name</th> --}}
              <th class="dtheader"><x-sortable-header column="customer" label="Customer" /></th>
              <th class="dtheader"><x-sortable-header column="code" label="INV#" /></th>
              <th class="dtheader"><x-sortable-header column="description" label="Desc/Purpose" /></th>
              <th class="dtheader"><x-sortable-header column="category" label="Category" /></th>
              <th class="dtheader"><x-sortable-header column="collection_date" label="Collection Date" /></th>
              <th class="dtheader text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($invoices as $invoice)
              @forelse($invoice['transactions'] as $collection)
                <tr>
                  <td>{{ $invoice['customer'] }}</td>
                  <td>
                    @php
                      $invlink = 'portal.sales-invoices.show';
                      if($invoice['category'] == 'service'){
                        $invlink = 'portal.service-invoices.show';
                      }
                      if($invoice['category'] == 'progress-billing'){
                        $invlink = 'portal.progress-billing-invoices.show';
                      }
                    @endphp
                    <a class="show-record" href="{{ route($invlink,encrypt($invoice['code'])) }}">{{ $invoice['code'] }}</a>
                  </td>
                  <td>{{ $invoice['description'] }}</td>
                  <td>{{ kebabToWords($invoice['category']) }}</td>
                  <td>{{ date('M d, Y', strtotime($collection['date'])) }}</td>
                  <td class="text-end">{{ numReport($collection['amount']) }}</td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
                </tr>
              @endforelse
            @empty
              <tr>
                <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
              </tr>
            @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total fw-bold">
                {{ numReport(array_sum($actual_invoice_collections)) }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <!-- Schedule 2: Actual Other Inflows -->
  <div id="sched-2">
    <h3 class="fw-normal">Schedule 2: Actual Other Inflows</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table id="tbl-exp-otherInf" class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader"><x-sortable-header column="customer" label="Customer" /></th>
              <th class="dtheader"><x-sortable-header column="particulars" label="Particulars" /></th>
              <th class="dtheader"><x-sortable-header column="description" label="Desc/Purpose" /></th>
              <th class="dtheader"><x-sortable-header column="received_date" label="Received Date" /></th>
              <th class="dtheader text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($preloadOtherInflows as $inflow)
            <tr>
              <td>{{ $inflow->customer?->entry }}</td>
              <td>
                @foreach($inflow->items as $item)
                {{ $item->inflow_item }}
                @endforeach
              </td>
              <td>{{ $inflow->description }}</td>
              <td>{{ date('M d, Y', strtotime($inflow->received_date)) }}</td>
              <td class="text-end">
                @php
                  
                @endphp
                {{ numReport($inflow->bankTransactions->sum('pivot.allocated_amount')) }}
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="no-entries-print text-muted text-center">No entries to show</td>
            </tr>
            @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total fw-bold ms-auto">
                {{-- {{ numReport($preloadOtherInflows->sum('total_expected_amt')) }} --}}
                @php
                  $sumOtherInflowAmount = $preloadOtherInflows->sum(function ($inflow) {
                    return $inflow->bankTransactions->sum('pivot.allocated_amount');
                  });
                @endphp
                {{ numReport($sumOtherInflowAmount) }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <!-- Schedule 3: Actual Disbursements -->
  <div id="sched-3">
    <h3 class="fw-normal">Schedule 3: Actual Disbursements</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader"><x-sortable-header column="payee" label="Payee" /></th>
              <th class="dtheader"><x-sortable-header column="code" label="PRF#" /></th>
              <th class="dtheader"><x-sortable-header column="description" label="Desc/Purpose" /></th>
              <th class="dtheader"><x-sortable-header column="payment_date" label="Payment Date" /></th>
              <th class="dtheader text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($paymentRequests as $prf)
              @forelse($prf['transactions'] as $transaction)
                <tr>
                  <td>{{ $prf['payee'] }}</td>
                  <td>{{ $prf['code'] }}</td>
                  <td>{{ $prf['description'] }}</td>
                  <td>
                    {{ date('M d, Y', strtotime($transaction['date'])) }}
                  </td>
                  <td class="text-end">
                    {{ numReport($transaction['amount']) }}
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="no-entries-print text-muted text-center">No entries to show</td>
                </tr>
              @endforelse
            @empty
            <tr>
              <td colspan="5" class="no-entries-print text-muted text-center">No entries to show</td>
            </tr>
            @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total fw-bold ms-auto">
                {{ numReport(array_sum($disbursements)) }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>