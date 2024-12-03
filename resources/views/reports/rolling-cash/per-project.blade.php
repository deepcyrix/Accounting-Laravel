<form>
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-project" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Project:</span>
        </span>
        <select class="sel-project tblr-input-round" name="project">
          @foreach($projects as $projectx)
            <option
              value="{{ $projectx->code }}"
              {{ request()->project == $projectx->code ? 'selected' : '' }}
            >
              {{ $projectx->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    {{-- <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round" name="select-view">
          <option value="p1">Inflow & Outflow</option>
          <option value="p2">Excluding VAT</option>
        </select>
      </div>
    </div> --}}
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->period;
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
{{-- <h3 class="fw-normal mb-3">Rolling Cash Flow Forecast (Per Project)</h3> --}}
<div id="rcff-report-table">
  <h3 class="project-label">{{ $project->name }}</h3>
  <div class="card mb-4 ps-0">
    <div class="table-responsive">
      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead style="background-color: white">
          <tr class="text-end py-1">
            <th class="dtheader"></th>
            @php sort($rangeFromNow) @endphp
            @foreach($rangeFromNow as $date)
              <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody class="text-end">
          <tr>
            <th class="text-start fw-normal ps-4 text-primary">Cash Position/Running Balance</th>
            <td class="text-end ar-total">{{ decimy($rollingCash1[0]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash2[0]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash3[0]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash4[0]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash5[0]) }}</td>
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
          </tr>
          <tr class="sublabel text-start">
            <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
          </tr>
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-1">Invoice Collections (Schedule 1)</a></th>
            @foreach($invoiceTotals as $invoiceTotal)
              <td class="text-end">{{ decimy($invoiceTotal) }}</td>
            @endforeach
          </tr>
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-2">Other Inflows (Schedule 2)</a></th>
            @foreach($otherInflowTotals as $otherInflowTotal)
            <td class="text-end">{{ decimy($otherInflowTotal) }}</td>
            @endforeach
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
            <th class="text-primary text-start ps-4">Expected Available Cash</th>
            <td class="text-end ar-total">{{ decimy($rollingCash1[1]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash2[1]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash3[1]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash4[1]) }}</td>
            <td class="text-end ar-total">{{ decimy($rollingCash5[1]) }}</td>
          </tr>
          <tr class="sublabel text-start">
            <th colspan="12" class="pb-1 ps-4"><span class="fw-normal text-muted small"><i>Anticipated Subtractions from Cash</i></span></th>
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-3">Disbursements (Schedule 3)</a></th>
            @foreach($paymentRequestTotals as $paymentRequestTotal)
            <td class="text-end">({{ decimy($paymentRequestTotal) }})</td>
            @endforeach
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-4">Budget Allocations (Schedule 4)</a></th>
            @foreach($budgetAllocationTotals as $budgetAllocationTotal)
            <td class="text-end">({{ decimy($budgetAllocationTotal) }})</td>
            @endforeach
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
            <th class="text-primary text-start ps-4">Expected Disbursements</th>
            <td class="text-end">({{ decimy($rollingCash1[3]) }})</td>
            <td class="text-end">({{ decimy($rollingCash2[3]) }})</td>
            <td class="text-end">({{ decimy($rollingCash3[3]) }})</td>
            <td class="text-end">({{ decimy($rollingCash4[3]) }})</td>
            <td class="text-end">({{ decimy($rollingCash5[3]) }})</td>
          </tr>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <th class="subheader fs-5 text-start ps-4">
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

<div>
  <!-- Schedule 1: Expected Invoice Collections -->
  <h3 class="fw-normal" id="sched-1">Schedule 1: Expected Invoice Collections</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table id="tbl-expInf" class="table card-table table-vcenter">
        <thead>
          <tr>
            {{-- <th class="dtheader">Customer</th> --}}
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
            {{-- <td>{{ $invoice->customer?->entry }}</td> --}}
            <td>
              <a class="show-record" target="_blank" href="{{ $invoice->route_link }}">{{ $invoice->code }}</a>
            </td>
            <td>{{ $invoice->invoiceItems->first()?->description }}</td>
            <td>{{ ucfirst($invoice->category) }}</td>
            <td class="py-0">
              <span class="date">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
              @if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')))
              <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
              @endif
            </td>
            <td class="text-end">{{ decimy($invoice->total - $invoice->ptd - $invoice->ewt) }}</td>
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
                {!! $invoices->render() !!}
              </div>
            </td>
          </tr>
          <tr>
            <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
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
            {{-- <th class="dtheader">Customer</th> --}}
            <th class="dtheader">Code</th>
            <th class="dtheader">Particulars</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Approximate Due Date</th>
            <th class="dtheader text-center">Amount</th>
          </tr>
        </thead>
        <tbody>
        @forelse($otherInflows as $othInflow)
          <tr>
            {{-- <td>{{ $othInflow->customer?->entry }}</td> --}}
            <td>
              <a class="show-record" target="_blank" href="{{ $othInflow->route_link }}">{{ $othInflow->code }}</a>
            </td>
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
            <td colspan="4" class="no-entries-print text-muted text-center">No entries to show</td>
          </tr>
        @endforelse
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="7">
              <div class="px-3">
                {!! $otherInflows->render() !!}
              </div>
            </td>
          </tr>
          <tr>
            <td colspan="2" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2" class="ar-total ms-auto">{{ decimy($otherInflowsQuery->sum('total_expected_amt')) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Schedule 3: Anticipated Disbursements -->
  <h3 class="fw-normal" id="sched-3">Schedule 3: Anticipated Disbursements</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table class="table card-table vcenter">
        <thead>
          <tr>
            {{-- <th class="dtheader">Payee</th> --}}
            <th class="dtheader">PRF#</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Required Payment Date</th>
            <th class="dtheader text-center">Amount</th>
          </tr>
        </thead>
        <tbody>
        @forelse($paymentRequests as $pr)
        <tr>
          {{-- <td>{{ $pr->payee?->entry }}</td> --}}
          <td>
            <a class="show-record" target="_blank" href="{{ $pr->route_link }}">{{ $pr->code }}</a>
          </td>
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
          <td colspan="5" class="no-entries-print text-muted text-center">No entries to show</td>
        </tr>
        @endforelse
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="7">
              <div class="px-3">
                {!! $paymentRequests->render() !!}
              </div>
            </td>
          </tr>
          <tr>
            <td colspan="3" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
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
            {{-- <th class="dtheader">Payee</th> --}}
            <th class="dtheader">Particulars</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Approximate Date</th>
            <th class="dtheader text-center">Amount</th>
          </tr>
        </thead>
        <tbody>
        @forelse($budgetAllocations as $ba)
        <tr>
          {{-- <td>{{ $ba->payee?->entry }}</td> --}}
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
          <td colspan="4" class="no-entries-print text-muted text-center">No entries to show</td>
        </tr>
        @endforelse
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="7">
              <div class="px-3">
                {!! $budgetAllocations->render() !!}
              </div>
            </td>
          </tr>
          <tr>
            <td colspan="2" class="subheader fs-5 text-end"><span class="pe-4">Total</span></td>
            <td colspan="2" class="ar-total ms-auto">{{ decimy($budgetQuery->sum('total_amt')) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
