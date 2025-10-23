<div>
  @if ($pdfView == false)
    <!-- Loading Indicator -->
    <div class="text-center">
      <div class="text-center" wire:loading>
        <div class="spinner-grow text-blue" role="status"></div><br>
        <span>Loading..</span>
      </div>
    </div>
  @endif
  

  <h3>{{ ucfirst($period) }} Summary</h3>
  <div class="card m-3">
    <div class="card-body" wire:loading.remove>
      <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
          <thead>
            @php sort($rangeFromNow) @endphp
            <tr>
              <th class="dtheader"></th>
              @foreach($rangeFromNow as $date)
                <th class="dtheader text-end">{{ aesDate($date, ucfirst($period)) }}</th>
              @endforeach
              {{-- <th class="dtheader">Total</th> --}}
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="text-primary">Cash Position/Running Balance</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat($data['previous_balance']) }}</td>
              @endforeach
            </tr>
            <tr class="sub-total-print single-rule">
            </tr>
            <tr class="sublabel">
              <th colspan="1"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
              <th colspan="11"></th>
            </tr>
            <tr>
              <th class="text-primary">Projected Invoice Collections</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ decimy($data['invoices']) }}</td>
              @endforeach
            </tr>
            <tr>
              <th class="text-primary">Advance Collections</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ decimy($data['receipts']) }}</td>
              @endforeach
            </tr>
            <tr>
              <th class="text-primary">Other Inflows</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ decimy($data['other_inflows']) }}</td>
              @endforeach
            </tr>
            <tr class="sub-total-print single-rule">
              <th class="text-primary">Subtotal Expected Available Cash</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">
                  <b>{{ moneyFormat($data['expected_available_cash']) }}</b>
                </td>
              @endforeach
            </tr>
            <tr class="sublabel">
              <th colspan="1"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
              <th colspan="11"></th>
            </tr>
            <tr>
              <th class="text-primary">Forecasted Disbursements</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">({{ decimy($data['payment_requests']) }})</td>
              @endforeach
            </tr>
            <tr>
              <th class="text-primary">Budget Allocations</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">({{ decimy($data['budget_allocations']) }})</td>
              @endforeach
            </tr>
            <tr class="sub-total-print single-rule">
              <th class="text-primary">Subtotal Expected Disbursements</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">
                  <b>({{ decimy($data['expected_disbursements']) }})</b>
                </td>
              @endforeach
            </tr>
          </tbody>
          <tfoot class="ar-totals-footer">
            <tr>
              <th class="subheader fs-5 text-start">
                Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
              </th>
              @foreach($rollingCashData as $data)
                <td class="ar-total text-end">
                  <span class="text-{{ $data['working_capital'] > 0 ? 'green' : 'pink' }}">
                    <b>{{ moneyFormat($data['working_capital']) }}</b>
                  </span>
                </td>
              @endforeach
            </tr>
            {{-- <tr>
              <th class="text-primary">Total</th>
              @foreach($rollingCashData as $data)
                <td class="ar-total">
                  <strong>
                    {{ decimy($data['net_balance']) }}
                  </strong>
                </td>
              @endforeach
              <td class="ar-total">
                <strong>
                  {{ decimy($rollingCashData->sum('net_balance')) }}
                </strong>
              </td>
            </tr> --}}
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
