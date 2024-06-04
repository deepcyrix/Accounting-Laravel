<form>
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-project" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Project:</span>
        </span>
        <select class="sel-project tblr-input-round" name="select-proj">
          <option value="p1">All Projects</option>
          <option value="p1" selected>ABC Beach Resort and Waterpark</option>
          <option value="p2">Cavite-Makati Skyway</option>
          <option value="p3">Steel Supply Replenishments</option>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round" name="select-view">         
          <option value="p1">Inflow & Outflow</option>
          <option value="p2">Excluding VAT</option>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="rcf_type" class="form-select">
          <option>Daily</option>
          <option>Weekly</option>
          <option>Monthly</option>
          <option>Quarterly</option>
          <option>Annually</option>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="dates" class="form-control" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>
<h3 class="fw-normal mb-3">Rolling Cash Flow Forecast (Per Project)</h3>
<div id="rcff-report-table">
  <h3 class="project-label">ABC Beach Resort and Waterpark</h3>
  <div class="card mb-4 ps-0">
    <div class="table-responsive">
      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead style="background-color: white">
          <tr class="text-end py-1">
            <th class="dtheader"></th>
            <th class="dtheader">Apr 10</th>
            <th class="dtheader">Apr 11</th>
            <th class="dtheader">Apr 12</th>
            <th class="dtheader">Apr 13</th>
            <th class="dtheader">Apr 14</th>
            <th class="dtheader">Apr 15</th>
            <th class="dtheader">Apr 16</th>
          </tr>
        </thead>
        <tbody class="text-end">
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-1">Invoice Collections (Schedule 1)</a></th>
            <td>5,000,000</td>
            <td>8,000,000 </td>
            <td>6,000,000</td>
            <td>7,000,000</td>
            <td>9,000,000</td>
            <td>10,000,000</td>
            <td>8,000,000</td>
          </tr>
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-2">Other Inflows (Schedule 2)</a></th>
            <td>3,000,000</td>
            <td>2,000,000</td>
            <td>4,000,000</td>
            <td>1,000,000</td>
            <td>5,000,000</td>
            <td>3,000,000</td>
            <td>2,000,000</td>
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
            <th class="text-primary text-start ps-4">Expected Available Cash</th>
            <td>8,000,000</td>
            <td>10,000,000</td>
            <td>10,000,000</td>
            <td>8,000,000</td>
            <td>14,000,000</td>
            <td>13,000,000</td>
            <td>10,000,000</td>
          </tr>
          <tr class="sublabel text-start">
            <th colspan="12" class="pb-1 ps-4"><span class="fw-normal text-muted small"><i>Anticipated Subtractions from Cash</i></span></th>
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-3">Disbursements (Schedule 3)</a></th>
            <td>(4,000,000)</td>
            <td>(5,000,000)</td>
            <td>(3,000,000)</td>
            <td>(6,000,000)</td>
            <td>(2,000,000)</td>
            <td>(5,000,000)</td>
            <td>(4,000,000)</td>
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-3">Budget Allocations (Schedule 4)</a></th>
            <td>(4,000,000)</td>
            <td>(5,000,000)</td>
            <td>(3,000,000)</td>
            <td>(6,000,000)</td>
            <td>(2,000,000)</td>
            <td>(5,000,000)</td>
            <td>(4,000,000)</td>
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
            <th class="text-primary text-start ps-4">Expected Disbursements</th>
            <td>8,000,000</td>
            <td>10,000,000</td>
            <td>10,000,000</td>
            <td>8,000,000</td>
            <td>14,000,000</td>
            <td>13,000,000</td>
            <td>10,000,000</td>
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
            <td class="ar-total">
              <span class="text-{{ $rollingCash5[2] > 0? 'green':'pink' }}">
                {{ decimy($rollingCash5[2]) }}
              </span>
            </td>
            <td class="ar-total">
              <span class="text-{{ $rollingCash5[2] > 0? 'green':'pink' }}">
                {{ decimy($rollingCash5[2]) }}
              </span>
            </td>
          </tr>
          {{-- <tr><td colspan="6" class=" bg-white"></td></tr> --}}
          
          {{-- <tr class="sublabel text-start">
            <th colspan="12" class="pb-1 ps-4"><span class="fw-normal text-muted small"><i>Less</i></span></th>
          </tr>
          <tr>
            <th class="text-primary text-start ps-4">VAT Collection Reserves</th>
            <td>({{ decimy($rollingCash1[4]) }})</td>
            <td>({{ decimy($rollingCash2[4]) }})</td>
            <td>({{ decimy($rollingCash3[4]) }})</td>
            <td>({{ decimy($rollingCash4[4]) }})</td>
            <td>({{ decimy($rollingCash5[4]) }})</td>
            <td>({{ decimy($rollingCash5[4]) }})</td>
            <td>({{ decimy($rollingCash5[4]) }})</td>
          </tr>
          <tr>
            <th class="subheader fs-5 text-start ps-4">Funds Available for Working Capital</th>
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
            <td class="ar-total">
              <span class="text-{{ $rollingCash5[5] > 0? 'green':'pink' }}">
                {{ decimy($rollingCash5[5]) }}
              </span>
            </td>
            <td class="ar-total">
              <span class="text-{{ $rollingCash5[5] > 0? 'green':'pink' }}">
                {{ decimy($rollingCash5[5]) }}
              </span>
            </td>
          </tr> --}}
        </tfoot>
        {{-- <tfoot class="ar-totals-footer fw-bolds-footer text-end">
          <tr>
            <th class="subheader fs-5 text-start ps-4">
              Net Cash Flow <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
            </th>
            <td class="ar-total fw-bold">
              <span class="text-green"> 
                4,000,000
              </span>
            </td>
            <td class="ar-total fw-bold">
              <span class="text-green"> 
                5,000,000
              </span>
            </td>
            <td class="ar-total fw-bold">
              <span class="text-green"> 
                7,000,000
              </span>
            </td>
            <td class="ar-total fw-bold">
              <span class="text-pink"> 
                2,000,000
              </span>
            </td>
            <td class="ar-total fw-bold">
              <span class="text-green"> 
                12,000,000
              </span>
            </td>
            <td class="ar-total fw-bold">
              <span class="text-pink"> 
                8,000,000
              </span>
            </td>
            <td class="ar-total fw-bold">
              <span class="text-pink"> 
                6,000,000
              </span>
            </td>
          </tr>
        </tfoot> --}}
      </table>
    </div>
  </div>
</div>

<div>
  <!-- Schedule 1: Expected Invoice Collections -->
  <h3 class="fw-normal">Schedule 1: Expected Invoice Collections</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table id="tbl-expInf" class="table card-table table-vcenter">
        <thead>
          <tr>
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
            <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2" class="ar-total">{{ decimy($invoices->sum('total')) }}</td>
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
    <div class="table-responsive">
      <table class="table card-table vcenter">
        <thead>
          <tr>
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
