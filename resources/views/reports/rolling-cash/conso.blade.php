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
              'p1' => 'Inflow & Outflow',
              'p2' => 'Excluding VAT',
              'p3' => 'with Cash Balance Beginning & Ending'
            ];
            $selected = request()->perspective ?? 'p1';
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div>
    {{-- @if(request()->perspective != 'p1') --}}
    <div class="col-auto ps-2">
      <div id="select-view bank-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Bank Balance:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-bank" name="bank_options" id="form-bank-options" disabled>
          @php
            $perspectives = [
              'includeUnconfirmed' => 'Include Unconfirmed Balance',
              'onlyConfirmed' => 'Confirmed Balance Only'
            ];
            $selected = request()->bank_options;
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div>
    {{-- @endif --}}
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
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>
<div id="rcff-reportt" class="container-fluid d-none">
  <div class="row mt-2 px-2">
    <div id="form-printable" class="col-lg-12">
      <div class="card pb-0 mb-3">
        <div class="report-header-print">
          <img src="{{ asset('doi/assets/branding/doi-wave/top-cut.png') }}" alt="doi-reports-header">
        </div>
        <div class="card-body-print my-4 mx-3">
          <div class="report-header-print-details mt-5">
            <img class="print-logo" id="client_logo" src="{{ getSftpStaticFile($organization->logo) }}" height="60px" />
            <h3 class="report-title-print">Cash Position Report &<br /> Rolling Cash Flow Forecast ({{ request()->period? ucfirst(request()->period):'Daily' }})</h3>
            <span class="report-date-title-print mb-3">
              As of {{ request()->period ? date('M d, Y', strtotime(reset($rangeBefore))) : date('M d, Y', strtotime(end($rangeBefore))) }} -
              {{ request()->reportDate ? date('M d, Y', strtotime(request()->reportDate)) : date('M d, Y') }}
            </span>
          </div>

          <section id="cash-pos-report" class="mt-4">
            <h3>1. Cash Position Report</h3>
            <div class="row justify-content-center">
              <div class="col-auto">
                <div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>
                <!----------------- !! One Entry Sample Instance Start !! --------------

                  Notes: The 'one-entry' class is essential to be included in the <table> element for a one entry (one column result) instance. Kindly do not forget to include it, oki? Thanks alot and thank you very much. And I thank you. Thank you. Thanks. :D

                  <table id="tbl-cash-pos" class="tbl-rcff one-entry table-responsive table-vcenter text-nowrap w-auto">
                  <thead>
                    <tr>
                    <th></th>
                    <th>Bank Ending Balances</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                    <th>AUB USD ***5508 (Disbursing Account)</th>
                    <td>6,541,029,122.05</td>
                    </tr>
                    <tr>
                    <th>BPI PHP ***8193 (Checking Account)</th>
                    <td>930,431,009.02</td>
                    </tr>
                    <tr>
                    <th>BDO PHP ***4404 (Savings Account)</th>
                    <td>189,990,200.00</td>
                    </tr>
                    <tr>
                    <th>BPI PHP ***9227 (Checking Account)</th>
                    <td>12,019,126.55</td>
                    </tr>
                    <tr>
                    <th>Metrobank PHP ***1987 (Savings Account)</th>
                    <td>2,960,234.00</td>
                    </tr>
                  </tbody>

                  <tbody class="summary">
                    <tr class="grand-total-print">
                    <th>Total</th>
                    <td>7,676,429,691.62</td>
                    </tr>
                  </tbody>
                  </table>

                ----------------- !! One Entry Sample Instance End !! -------------->

                <table id="tbl-cash-pos" class="tbl-rcff table-responsive table-vcenter" style="width:100%;">
                  <thead>
                    <tr>
                      <th></th>
                      @php sort($rangeBefore) @endphp
                      @foreach($rangeBefore as $date)
                        <th>{{ aesDate($date, request()->period) }}</th>
                      @endforeach
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($bankBalances->pluck('bank_account_id')->unique() as $bb)
                      @php
                        $ba = App\Models\Banking\BankAccount::find($bb);
                      @endphp
                    @if(!$ba)
                    @continue
                    @endif
                    <tr>
                      <th>{{ $ba->bank_filter }}</th>
                      @foreach($rangeBefore as $date)
                        <td class="text-end">
                         {{-- other currency start --}}
                          {{ decimy($ba->balances()->where('date','<=', $date)->latest('date')->first()? $ba->balances()->where('date','<=', $date)->latest('date')->first()->balance : 0) }}
                        </td>
                      @endforeach
                    </tr>
                    @endforeach
                  </tbody>

                  <tbody class="summary">
                    <tr class="grand-total-print">
                      <th>Total</th>
                      @foreach($rangeBefore as $date)
                        @php
                          $balanceSum = 0;
                          foreach ($bankAccounts as $account){
                            $balanceSum += $account->balances()->where('date','<=', $date)->latest('date')->first()?->balance;
                          }
                        @endphp
                        <td class="text-end">{{ decimy($balanceSum) }}</td>
                      @endforeach
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>

          <div class="pagebreak-print"></div>

          <section id="rolling-cff-report" class="mt-5">
            <h3>2. Rolling Cash Flow Forecast Surplus/(Deficit)</h3>
            <div class="row justify-content-center">
              <div class="col-auto">
                <div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>

                  <table id="tbl-rolling-cf-print" class="tbl-rcff table-responsive table-vcenter">
                    <thead>
                      <tr>
                        <th></th>
                        @php sort($rangeFromNow) @endphp
                        @foreach($rangeFromNow as $date)
                          <th>{{ aesDate($date, request()->period) }}</th>
                        @endforeach
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th>Cash Position/<i>Running Balance</i></th>
                        <td>{{ decimy($rollingCash1[0]) }}</td>
                        <td>{{ decimy($rollingCash2[0]) }}</td>
                        <td>{{ decimy($rollingCash3[0]) }}</td>
                        <td>{{ decimy($rollingCash4[0]) }}</td>
                        <td>{{ decimy($rollingCash5[0]) }}</td>
                      </tr>
                      <tr class="sublabel-print pb-0">
                        <th colspan="2" class="pb-0"><span class="small pb-0"><i>Expected Additions to Cash</i></span></th>
                      </tr>
                      <tr>
                        <th>Invoice Collections (Schedule 1)</th>
                        @foreach($invoiceTotals as $invoiceTotal)
                          <td>{{ decimy($invoiceTotal) }}</td>
                        @endforeach
                      </tr>
                      <tr>
                        <th>Other Inflows (Schedule 2)</th>
                        @foreach($otherInflowTotals as $otherInflowTotal)
                          <td>{{ decimy($otherInflowTotal) }}</td>
                        @endforeach
                      </tr>
                      <tr class="sub-total-print">
                        <th>Expected Available Cash</th>
                        <td>{{ decimy($rollingCash1[1]) }}</td>
                        <td>{{ decimy($rollingCash2[1]) }}</td>
                        <td>{{ decimy($rollingCash3[1]) }}</td>
                        <td>{{ decimy($rollingCash4[1]) }}</td>
                        <td>{{ decimy($rollingCash5[1]) }}</td>
                      </tr>
                      <tr class="sublabel-print pb-0">
                        <th colspan="2" class="pb-0"><span class="small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
                      </tr>
                      <tr>
                      <th>Disbursements (Schedule 3)</th>
                        @foreach($paymentRequestTotals as $paymentRequestTotal)
                          <td>({{ decimy($paymentRequestTotal) }})</td>
                        @endforeach
                      <tr>
                        <th>Budget Allocations (Schedule 4)</th>
                        @foreach($budgetAllocationTotals as $budgetAllocationTotal)
                        <td>({{ decimy($budgetAllocationTotal) }})</td>
                        @endforeach
                      </tr>
                      <tr class="sub-total-print">
                        <th>Expected Disbursements</th>
                        <td>({{ decimy($rollingCash1[3]) }})</td>
                        <td>({{ decimy($rollingCash2[3]) }})</td>
                        <td>({{ decimy($rollingCash3[3]) }})</td>
                        <td>({{ decimy($rollingCash4[3]) }})</td>
                        <td>({{ decimy($rollingCash5[3]) }})</td>
                      </tr>
                    </tbody>
                    <tbody class="summary">
                      <tr class="grand-total-print">
                        <th>
                          Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
                        </th>
                        <td>
                          <span class="text-{{ $rollingCash1[2] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash1[2]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash2[2] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash2[2]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash3[2] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash3[2]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash4[2] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash4[2]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash5[2] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash5[2]) }}
                          </span>
                        </td>
                      </tr>
                    </tbody>
                    {{-- <tbody><td class="pt-3 pb-1 bg-white">Less</td></tr></tbody> --}}
                    <tbody class="summary pt-3 mt-3">
                      <tr class="sublabel-print pb-0">
                        <th colspan="2" class="pb-0"><span class="small pb-0"><i>Less</i></span></th>
                      </tr>
                      <tr>
                        <th>VAT Collection Reserves</th>
                        <td>({{ decimy($rollingCash1[4]) }})</td>
                        <td>({{ decimy($rollingCash2[4]) }})</td>
                        <td>({{ decimy($rollingCash3[4]) }})</td>
                        <td>({{ decimy($rollingCash4[4]) }})</td>
                        <td>({{ decimy($rollingCash5[4]) }})</td>
                      </tr>
                      <tr class="grand-total-print">
                        <th>Funds Available for Working Capital</th>
                        <td>
                          <span class="text-{{ $rollingCash1[5] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash1[5]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash1[5] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash2[5]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash1[5] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash3[5]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash1[5] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash4[5]) }}
                          </span>
                        </td>
                        <td>
                          <span class="text-{{ $rollingCash1[5] > 0? 'green':'pink' }}">
                            {{ decimy($rollingCash5[5]) }}
                          </span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
          </section>
          <div class="pagebreak-print"></div>
          <section id="sched-expInf" class="scheds-print mt-5">
            <div class="mb-3 text-muted"><i>All figures in PHP unless stated</i></div>
            <h3 class="mb-3">Schedule 1: Expected Invoice Collections</h3>
            <table id="tbl-expInf" class="table tbl-sched table-vcenter mb-0" style="width:100%">
              <thead>
                <tr>
                  <th>Project/Client Name</th>
                  <th>Customer</th>
                  <th>INV#</th>
                  <th>Desc/Purpose</th>
                  <th>Category</th>
                  <th>Collection Due Date</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                @forelse($invoices as $invoice)
                <tr>
                  <td>{{ $invoice->project?->name }}</td>
                  <td>{{ $invoice->customer?->entry }}</td>
                  <td>{{ $invoice->code }}</td>
                  <td>{{ $invoice->invoiceItems->first()?->description }}</td>
                  <td>{{ ucfirst($invoice->category) }}</td>
                  <td class="py-0">
                  <span class="date">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                  @if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')))
                  <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
                  @endif
                  </td>
                  <td>{{ decimy($invoice->total) }}</td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
                </tr>
                @endforelse
              </tbody>
            </table>
            <div class="row ps-1 pe-2">
              <div class="grand-total-print offset-8 col-4 d-flex">
                <div>Total</div>
                <div class="ms-auto">{{ decimy($invoices->sum('total')) }}</div>
              </div>
            </div>
          </section>

          <section id="sched-otherInf" class="scheds-print">
            <h3 class="mb-3">Schedule 2: Expected Other Inflows</h3>
            <table id="tbl-exp-otherInf" class="table tbl-sched table-vcenter mb-0" style="width:100%">
            <thead>
              <tr>
                <th>Project/Client Name</th>
                <th>Customer</th>
                <th>Particulars</th>
                <th>Desc/Purpose</th>
                <th>Approximate Due Date</th>
                <th>Amount</th>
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
                <td>{{ decimy($othInflow->total_expected_amt) }}</td>
                </td>
              </tr>
            @empty
            <tr>
              <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
            </tr>
            @endforelse
            </tbody>
          </table>
          <div class="row ps-1 pe-2">
            <div class="grand-total-print offset-8 col-4 d-flex">
              <div>Total</div>
              <div class="ms-auto">{{ decimy($otherInflows->sum('total_expected_amt')) }}</div>
            </div>
          </div>
          </section>

          <section id="sched-anticipatedDisb" class="scheds-print">
            <h3 class="mb-3">Schedule 3: Anticipated Disbursements</h3>
            <table id="tbl-anticipated-disb" class="table tbl-sched table-vcenter mb-0" style="width:100%">
              <thead>
                <tr>
                  <th>Project/Client Name</th>
                  <th>Payee</th>
                  <th>PRF#</th>
                  <th>Desc/Purpose</th>
                  <th>Required Payment Date</th>
                  <th>Amount</th>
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
                  <td>{{ decimy($pr->total_amt) }}</td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
                </tr>
                @endforelse
              </tbody>
            </table>
            <div class="row ps-1 pe-2">
              <div class="grand-total-print offset-8 col-4 d-flex">
                <div>Total</div>
                <div class="ms-auto">{{ decimy($paymentRequests->sum('total_amt')) }}</div>
              </div>
            </div>
          </section>

          <section id="sched-anticipatedBudgetAlloc" class="scheds-print">
            <h3 class="mb-3">Schedule 4: Anticipated Budget Allocations</h3>
            <table id="tbl-anticipated-budgAlloc" class="table tbl-sched table-vcenter mb-0" style="width:100%">
              <thead>
                <tr>
                  <th>Project/Client Name</th>
                  <th>Payee</th>
                  <th>Particulars</th>
                  <th>Desc/Purpose</th>
                  <th>Approximate Date</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                @forelse($budgetAllocations as $ba)
                <tr>
                  <td>{{ $ba->project?->name }}</td>
                  <td>{{ $ba->payee?->entry }}</td>
                  {{-- <td>{{ $ba->notes }}</td> --}}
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
                  <td>{{ decimy($ba->total_amt) }}</td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
                </tr>
                @endforelse
              </tbody>
            </table>
            <div class="row ps-1 pe-2">
              <div class="grand-total-print offset-8 col-4 d-flex">
                <div>Total</div>
                <div class="ms-auto">{{ decimy($budgetAllocations->sum('total_amt')) }}</div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="rcff-report-table" class="row">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>

  <div section="rolling-cf">

    @if(request()->perspective == 'p1' || !request()->perspective)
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
            </tfoot>
          </table>
        </div>
      </div>
    </div>
    @endif

    @if(request()->perspective == 'p3')
    <!--  Rolling Cash Flow Forecast Surplus/(Deficit) -->
    <h3 class="fw-normal">Cash Position Report</h3>
    <div section="cashpos">
      <!-- CASH POSITION -->
      {{-- <h4 class="fw-normal ps-2 pt-1" style="font-size:1.1em">Cash Position Report</h4> --}}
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
          @foreach($bankBalances->pluck('bank_account_id')->unique() as $bb)
            @php
              $ba = App\Models\Banking\BankAccount::find($bb);
            @endphp
            @if(!$ba)
              @continue
            @endif
            <tr>
              <th class="text-primary fw-normal">
                <a target="_blank" href="{{ route(userside(). '.bank-transactions.index', encrypt($ba->id)) }}">{{ $ba->bank_filter }}
                </a>
              </th>
              @foreach($rangeBefore as $date)
                <td class="text-end">
                {{ decimy($ba->balances()->where('date','<=', $date)->latest('date')->first()? $ba->balances()->where('date','<=', $date)->latest('date')->first()->balance : 0) }}
                </td>
              @endforeach
            </tr>
          @endforeach
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr class="">
              <td class="subheader fs-5 text-end">
                  <span class="pe-4">Total</span>
              </td>
              @foreach($rangeBefore as $date)
                @php
                  $balanceSum = 0;
                  foreach ($bankAccounts as $account){
                    $balanceSum += $account->balances()->where('date','<=', $date)->latest('date')->first()?->balance;
                  }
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
    </div>
    @endif

    {{-- <h4 class="fw-normal ps-2 pt-1" style="font-size:1.1em">Rolling Cash Flow Forecast</h4>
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
              <th class="text-primary">Cash Position/<i>Running Balance</i></th>
              <td class="text-end">{{ decimy($rollingCash1[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash2[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash3[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash4[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash5[0]) }}</td>
            </tr>
            <tr class="sublabel">
              <th colspan="6"><span class="fw-normal text-muted small pb-0"><i>Expected Additions to Cash</i></span></th>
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
          </tfoot>
        </table>
      </div>
    </div> --}}

    <!--  Rolling Cash Flow Forecast Surplus/(Deficit) -->
    @if(request()->perspective == 'p2' || request()->perspective == 'p3')
    <h3 class="fw-normal">1. Cash Position Report</h3>
    <div section="cashpos">
      {{-- <h3 class="fw-normal ps-2 pt-1" style="font-size:1.1em">Cash Position Report</h3> --}}
      <!-- CASH POSITION -->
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
          @foreach($bankBalances->pluck('bank_account_id')->unique() as $bb)
            @php
              $ba = App\Models\Banking\BankAccount::find($bb);
            @endphp
            @if(!$ba)
              @continue
            @endif
            <tr>
              <th class="text-primary fw-normal">
                <a target="_blank" href="{{ route(userside(). '.bank-transactions.index', encrypt($ba->id)) }}">{{ $ba->bank_filter }}
                </a>
              </th>
              @foreach($rangeBefore as $date)
                <td class="text-end">
                {{ decimy($ba->balances()->where('date','<=', $date)->latest('date')->first()? $ba->balances()->where('date','<=', $date)->latest('date')->first()->balance : 0) }}
                </td>
              @endforeach
            </tr>
          @endforeach
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr class="">
              <td class="subheader fs-5 text-end">
                  <span class="pe-4">Total</span>
              </td>
              @foreach($rangeBefore as $date)
                @php
                  $balanceSum = 0;
                  foreach ($bankAccounts as $account){
                    $balanceSum += $account->balances()->where('date','<=', $date)->latest('date')->first()?->balance;
                  }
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
    </div>
    @endif

    @if(request()->perspective == 'p2')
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
            </tfoot>
          </table>
        </div>
      </div>
    </div>
    @endif

    {{-- <h4 class="fw-normal ps-2 pt-1" style="font-size:1.1em">Rolling Cash Flow Forecast</h4>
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
              <th class="text-primary">Cash Position/<i>Running Balance</i></th>
              <td class="text-end">{{ decimy($rollingCash1[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash2[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash3[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash4[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash5[0]) }}</td>
            </tr>
            <tr class="sublabel">
              <th colspan="6"><span class="fw-normal text-muted small pb-0"><i>Expected Additions to Cash</i></span></th>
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
          </tfoot>
        </table>
      </div>
    </div> --}}
  </div>
  <div section="scheds">
    <!-- Schedule 1: Expected Invoice Collections -->
    <h3 class="fw-normal">Schedule 1: Expected Invoice Collections</h3>
    <div class="card mb-3">
      <div class="border-bottom p-2 px-3">
        <div class="d-flex">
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
        </div>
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
              <td>{{ ucfirst($invoice->category) }}</td>
              <td class="py-0">
                <span class="date">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                @if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')))
                <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
                @endif
              </td>
              <td class="text-end">{{ decimy($invoice->total) }}</td>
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
                  {{-- <p class="ps-4 m-0 text-muted fs-5">Showing <span>1</span> to <span>8</span> of <span>16</span> entries</p>
                  <ul class="pagination m-0 ms-auto">
                    <li class="page-item disabled">
                      <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="15 6 9 12 15 18" /></svg>
                      </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item"><a class="page-link" href="#">5</a></li>
                    <li class="page-item">
                      <a class="page-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="9 6 15 12 9 18" /></svg>
                      </a>
                    </li>
                  </ul> --}}
                  {!! $invoices->render() !!}
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total">{{ decimy($invoicesQuery->sum('total')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <!-- Schedule 2: Expected Other Inflows -->
    <h3 class="fw-normal">Schedule 2: Expected Other Inflows</h3>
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
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total ms-auto">{{ decimy($otherInflows->sum('total_expected_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Schedule 3: Anticipated Disbursements -->
    <h3 class="fw-normal">Schedule 3: Anticipated Disbursements</h3>
    <div class="card mb-3">
      <div class="border-bottom p-2 px-3">
        <div class="d-flex">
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
        </div>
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
                <div class="d-flex align-items-center pe-2 fs-5">
                  <p class="ps-4 m-0 text-muted">Showing <span>1</span> to <span>8</span> of <span>16</span> entries</p>
                  <ul class="pagination m-0 ms-auto">
                    <li class="page-item disabled">
                      <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="15 6 9 12 15 18" /></svg>
                      </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item"><a class="page-link" href="#">5</a></li>
                    <li class="page-item">
                      <a class="page-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="9 6 15 12 9 18" /></svg>
                      </a>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2"class="ar-total ms-auto">{{ decimy($paymentRequests->sum('total_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Schedule 4: Anticipated Budget Allocations -->
    <h3 class="fw-normal">Schedule 4: Anticipated Budget Allocations</h3>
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
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total</span></td>
              <td colspan="2" class="ar-total ms-auto">{{ decimy($budgetAllocations->sum('total_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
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
