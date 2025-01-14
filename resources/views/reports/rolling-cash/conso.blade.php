<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view" name="perspective" id="form-perspective">
          @php
            $perspectives = [
              'rolling_cashflow_forecast_perspective' => 'Rolling Cashflow Forecast',
              'excluding_vat_perspective' => 'Excluding VAT',
              'inflows_and_outflows_perspective' => 'Inflows & Outflows Only'
            ];
            $selected = request()->perspective ?? 'rolling_cashflow_forecast_perspective';
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->input('period');
          @endphp
          @foreach($periods as $periodx)
            <option {{ $selectedPeriod == $periodx ? 'selected' : '' }}>{{ $periodx }}</option>
          @endforeach
        </select>
      </div>
    </div>
    {{-- <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" />
      </div>
    </div> --}}
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="report_date" class="form-control" value="{{ request()->report_date ?? date('m/d/Y') }}"/>
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>

<div id="rcff-report-table" class="row">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>

  <div section="rolling-cf">

    @if(request()->perspective == 'inflows_and_outflows_perspective')
      <div section="rolling-cf">
        <!--  Rolling Cash Flow Forecast Surplus/(Deficit) -->
        <h3 class="fw-normal">Rolling Cash Flow Forecast Surplus/(Deficit)</h3>
        <div class="card mb-3">
          <div class="table-responsive">
            <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
              <thead style="background-color: white">
                <tr>
                  <th class="dtheader"></th>
                  @php sort($rangeFromNow) @endphp
                  @foreach($rangeFromNow as $date)
                    <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-primary"><a href="#sched-1">Invoice Collections (Schedule 1)</a></th>
                  @foreach($invoiceTotals as $invoiceTotal)
                  <td class="text-end">{{ decimy($invoiceTotal) }}</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary"><a href="#sched-2">Other Inflows (Schedule 2)</a></th>
                  @foreach($otherInflowTotals as $otherInflowTotal)
                  <td class="text-end">{{ decimy($otherInflowTotal) }}</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary">Expected Income Cash</th>
                  <td class="text-end ar-total">{{ decimy($rollingCash1[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash2[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash3[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash4[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash5[1]) }}</td>
                </tr>
                <tr class="sublabel">
                  <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary"><a href="#sched-3">Disbursements (Schedule 3)</a></th>
                  @foreach($paymentRequestTotals as $paymentRequestTotal)
                  <td class="text-end">({{ decimy($paymentRequestTotal) }})</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary"><a href="#sched-4">Budget Allocations (Schedule 4)</a></th>
                  @foreach($budgetAllocationTotals as $budgetAllocationTotal)
                  <td class="text-end">({{ decimy($budgetAllocationTotal) }})</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc/*#5db5f1*/;">
                  <th class="text-primary">Expected Disbursements</th>
                  <td class="text-end">({{ decimy($rollingCash1[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash2[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash3[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash4[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash5[3]) }})</td>
                </tr>
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr>
                  <th class="subheader fs-5 text-start">
                    Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
                  </th>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash1[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash1[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash2[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash2[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash3[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash3[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash4[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash4[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash5[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash5[2]) }}
                    </span>
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    @endif

    <!-- Cash Position Report -->
    @if(request()->perspective == 'excluding_vat_perspective' || request()->perspective == 'rolling_cashflow_forecast_perspective' || !request()->perspective)
      <h3 class="fw-normal">1. Cash Position Report</h3>
      <div section="cashpos">
        {{-- <h3 class="fw-normal ps-2 pt-1" style="font-size:1.1em">Cash Position Report</h3> --}}
        <!-- CASH POSITION START-->
        <div class="card mb-3 bg-white">
          <div class="table-responsive">
            <table id="tbl-cash-pos" class="table card-table table-vcenter text-nowrap">
              <thead>
                <tr>
                  <th class="dtheader"></th>
                  @php sort($rangeBefore) @endphp
                  @foreach($rangeBefore as $date)
                    <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                @forelse ($bankAccounts as $bankAccount)
                  <tr>
                    <th class="text-primary fw-normal">
                      <a target="_blank" href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">
                        {{ $bankAccount->bank_filter }}
                        {{-- Sample Bank Account --}}
                      </a>
                    </th>
                    @foreach($rangeBefore as $date)
                      <td class="text-end">
                        {{ format2Dec($bankAccount->getPreviousBalanceAttribute($date)) }}
                      </td>
                    @endforeach
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
                  </tr>
                @endforelse
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr class="">
                  <td class="subheader fs-5 text-end">
                      <span class="pe-4">Total</span>
                  </td>
                  @foreach($rangeBefore as $date)
                    @php
                      $balanceSum = 0;
                      foreach ($bankAccounts as $account) {
                        $balanceSum += $account->getPreviousBalanceAttribute($date);
                      }
                      // foreach ($bankAccounts as $account){
                      //   $balanceSum += $account->balances()->where('date','<=', $date)->latest('date')->first()?->balance;
                      // }
                    @endphp
                    <td class="text-end ar-total">
                      {{ decimy($balanceSum) }}
                    </td>
                  @endforeach
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
          <!-- CASH POSITION END-->
      </div>
    @endif

    <!-- Rolling Cashflow Forecast -->
    @if(request()->perspective == 'excluding_vat_perspective' || request()->perspective == 'rolling_cashflow_forecast_perspective' || !request()->perspective)
      <div section="rolling-cf">
        <!--  Rolling Cash Flow Forecast Surplus/(Deficit) -->
        <h3 class="fw-normal">2. Rolling Cash Flow Forecast Surplus/(Deficit)</h3>
        <div class="card mb-3">
          <div class="table-responsive">
            <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
              <thead style="background-color: white">
                <tr>
                  <th class="dtheader"></th>
                  @php sort($rangeFromNow) @endphp
                  @foreach($rangeFromNow as $date)
                    <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-primary">Cash Position/Running Balance</th>
                  <td class="text-end ar-total">{{ decimy($rollingCash1[0]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash2[0]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash3[0]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash4[0]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash5[0]) }}</td>
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                </tr>
                <tr class="sublabel">
                  <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary">Invoice Collections (Schedule 1)</th>
                  @foreach($invoiceTotals as $invoiceTotal)
                  <td class="text-end">{{ decimy($invoiceTotal) }}</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary">Other Inflows (Schedule 2)</th>
                  @foreach($otherInflowTotals as $otherInflowTotal)
                  <td class="text-end">{{ decimy($otherInflowTotal) }}</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary">Expected Available Cash</th>
                  <td class="text-end ar-total">{{ decimy($rollingCash1[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash2[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash3[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash4[1]) }}</td>
                  <td class="text-end ar-total">{{ decimy($rollingCash5[1]) }}</td>
                </tr>
                <tr class="sublabel">
                  <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary">Disbursements (Schedule 3)</th>
                  @foreach($paymentRequestTotals as $paymentRequestTotal)
                  <td class="text-end">({{ decimy($paymentRequestTotal) }})</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary">Budget Allocations (Schedule 4)</th>
                  @foreach($budgetAllocationTotals as $budgetAllocationTotal)
                  <td class="text-end">({{ decimy($budgetAllocationTotal) }})</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc/*#5db5f1*/;">
                  <th class="text-primary">Expected Disbursements</th>
                  <td class="text-end">({{ decimy($rollingCash1[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash2[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash3[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash4[3]) }})</td>
                  <td class="text-end">({{ decimy($rollingCash5[3]) }})</td>
                </tr>
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr>
                  <th class="subheader fs-5 text-start">
                    Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
                  </th>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash1[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash1[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash2[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash2[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash3[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash3[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash4[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash4[2]) }}
                    </span>
                  </td>
                  <td class="ar-total">
                    <span class="text-{{ $rollingCash5[2] > 0? 'green':'pink' }}">
                      {{ decimy($rollingCash5[2]) }}
                    </span>
                  </td>
                </tr>
                {{-- <tr><td colspan="6" class=" bg-white"></td></tr> --}}


                @if(request()->perspective == 'excluding_vat_perspective')
                  <tr class="sublabel text-start">
                    <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Less</i></span></th>
                  </tr>
                  <tr>
                    <th class="text-primary text-start">VAT Collection Reserves</th>
                    <td>({{ decimy($rollingCash1[4]) }})</td>
                    <td>({{ decimy($rollingCash2[4]) }})</td>
                    <td>({{ decimy($rollingCash3[4]) }})</td>
                    <td>({{ decimy($rollingCash4[4]) }})</td>
                    <td>({{ decimy($rollingCash5[4]) }})</td>
                  </tr>

                  <tr>
                    <th class="subheader fs-5 text-start">Funds Available for Working Capital</th>
                    <td class="ar-total">
                      <span class="text-{{ $rollingCash1[5] > 0? 'green':'pink' }}">
                        {{ decimy($rollingCash1[5]) }}
                      </span>
                    </td>
                    <td class="ar-total">
                      <span class="text-{{ $rollingCash2[5] > 0? 'green':'pink' }}">
                        {{ decimy($rollingCash2[5]) }}
                      </span>
                    </td>
                    <td class="ar-total">
                      <span class="text-{{ $rollingCash3[5] > 0? 'green':'pink' }}">
                        {{ decimy($rollingCash3[5]) }}
                      </span>
                    </td>
                    <td class="ar-total">
                      <span class="text-{{ $rollingCash4[5] > 0? 'green':'pink' }}">
                        {{ decimy($rollingCash4[5]) }}
                      </span>
                    </td>
                    <td class="ar-total">
                      <span class="text-{{ $rollingCash5[5] > 0? 'green':'pink' }}">
                        {{ decimy($rollingCash5[5]) }}
                      </span>
                    </td>
                  </tr>
                @endif
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    @endif

  </div>

  {{-- Expected Inflows/Outflows Start --}}
  <div section="scheds">
    <!-- Schedule 1: Expected Invoice Collections -->
    <h3 class="fw-normal" id="sched-1">Schedule 1: Expected Invoice Collections</h3>
    <div class="card mb-3">
      <div class="border-bottom p-2 px-3">
        {{-- <div class="d-flex">
          <div class="text-muted">
            Show
            <div class="mx-2 d-inline-block">
              <select name="n-entries" class="form-select form-select-sm" aria-label="Select number of entries to show">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="75">75</option>
              </select>
            </div>
            entries
          </div>
          <div class="ms-auto text-muted">
            Search:
            <div class="ms-2 d-inline-block">
              <input type="text" class="form-control form-control-sm" aria-label="Search report">
            </div>
          </div>
        </div> --}}
      </div>
      <div class="table-responsive">
        <table id="tbl-expInf" class="table card-table table-vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Customer</th>
              <th class="dtheader">INV#</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Category</th>
              <th class="dtheader">Collection Due Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($invoices as $invoice)
            <tr>
              <td >{{ $invoice->project?->name }}</td>
              <td>{{ $invoice->customer?->entry }}</td>
              <td>{{ $invoice->code }}</td>
              <td>{{ $invoice->invoiceItems->first()?->description }}</td>
              <td>{{ kebabToWords($invoice->category) }}</td>
              <td class="py-0">
                <span class="date">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                @if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')))
                <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
                @endif
              </td>
              @php
                // dump($invoice->ewt);
              @endphp
              <td class="text-end">{{ decimy($invoice->total - ($invoice->histories->sum('amount')) - $invoice->ewt) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
            </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="7">
                <div class="px-3">
                  {!! $invoices->appends(request()->input())->render() !!}
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              @php
                $actual_collected = $invoicesQuery->get()->flatMap(function ($invoice){
                  return $invoice->histories->pluck('amount');
                })->sum();
                $ewt = $invoicesQuery->sum('ewt');
                $totalInvoice = $invoicesQuery->sum('total') - ($actual_collected + $ewt)
              @endphp
              {{-- <td colspan="2" class="ar-total">{{ decimy($invoicesQuery->sum('total') - $invoicesQuery->sum('ptd')) }}</td> --}}
              <td colspan="2" class="ar-total">{{ decimy($totalInvoice) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <!-- Schedule 2: Expected Other Inflows -->
    <h3 class="fw-normal" id="sched-2">Schedule 2: Expected Other Inflows</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table id="tbl-exp-otherInf" class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Customer</th>
              <th class="dtheader">Particulars</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Approximate Due Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($otherInflows as $othInflow)
            <tr>
              <td>{{ $othInflow->project?->name }}</td>
              <td>{{ $othInflow->customer?->entry }}</td>
              <td>
                <ul style="list-style-type: circle;">
                  @foreach($othInflow->items as $ai)
                    <li>{{ $ai->inflow_item }}</li>
                  @endforeach
                </ul>
              </td>
              <td>{{ $othInflow->description }}</td>
              <td>
                <span class="date">{{ date('M d, Y', strtotime($othInflow->expected_date)) }}</span>
                @if(isPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')))
                  <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
                @endif
              </td>
              <td class="text-end">{{ decimy($othInflow->total_expected_amt) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
            </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="7">
                <div class="px-3">
                  {!! $otherInflows->appends(request()->input())->render() !!}
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total ms-auto">{{ decimy($otherInflowsQuery->sum('total_expected_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Schedule 3: Anticipated Disbursements -->
    <h3 class="fw-normal" id="sched-3">Schedule 3: Anticipated Disbursements</h3>
    <div class="card mb-3">
      <div class="border-bottom p-2 px-3">
        {{-- <div class="d-flex">
          <div class="text-muted">
            Show
            <div class="mx-2 d-inline-block">
              <select name="n-entries" class="form-select form-select-sm" aria-label="Select number of entries to show">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="75">75</option>
              </select>
            </div>
            entries
          </div>
          <div class="ms-auto text-muted">
            Search:
            <div class="ms-2 d-inline-block">
              <input type="text" class="form-control form-control-sm" aria-label="Search report">
            </div>
          </div>
        </div> --}}
      </div>
      <div class="table-responsive">
        <table class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Payee</th>
              <th class="dtheader">PRF#</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Required Payment Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($paymentRequests as $pr)
          <tr>
            <td>{{ $pr->project?->name }}</td>
            <td>{{ $pr->payee?->entry }}</td>
            <td>{{ $pr->code }}</td>
            <td>{{ $pr->purpose }}</td>
            <td class="py-0">
              <span class="date">{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</span>
              @if(isPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d')))
              <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
              @endif
            </td>
            <td class="text-end">{{ decimy($pr->total_amt) }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
          </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="7">
                <div class="px-3">
                  {!! $paymentRequests->appends(request()->input())->render() !!}
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2"class="ar-total ms-auto">{{ decimy($eloPaymentRequests->sum('total_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Schedule 4: Anticipated Budget Allocations -->
    <h3 class="fw-normal" id="sched-4">Schedule 4: Anticipated Budget Allocations</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Payee</th>
              <th class="dtheader">Particulars</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Approximate Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($budgetAllocations as $ba)
          <tr>
            <td>{{ $ba->project?->name }}</td>
            <td>{{ $ba->payee?->entry }}</td>
            <td>
              <ul style="list-style-type: circle;">
              @foreach($ba->allocationItems as $ai)
                <li>{{ $ai->allocation_item }}</li>
              @endforeach
              </ul>
            </td>
            <td>{{ $ba->purpose }}</td>
            <td>
              <span class="date">{{ date('M d, Y', strtotime($ba->approx_date)) }}</span>
              @if(isPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')))
                <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
              @endif
            </td>
            <td class="text-end">{{ decimy($ba->total_amt) }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
          </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="7">
                <div class="px-3">
                  {!! $budgetAllocations->appends(request()->input())->render() !!}
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total</span></td>
              <td colspan="2" class="ar-total ms-auto">{{ decimy($budgetQuery->sum('total_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  {{-- Expected Inflows/Outflows End --}}
</div>

@push('scripts')
  <script>
    /* Shows and Hides the date fields based on selected option*/
    $(document).ready(function() {
      $('#sel-view-allp').on('select2:select', function(e) {
        var selectedValue = e.params.data.id;
        $('#as-of-date').toggle(selectedValue == '1');
        $('#custom-date-range').toggle(selectedValue == '2');
      });
      $('#sel-view-allp').trigger('select2:select');
    });
  </script>
@endpush
