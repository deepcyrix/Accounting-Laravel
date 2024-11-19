<form>
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-project" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Project:</span>
        </span>
        <select class="sel-project tblr-input-round" name="project">
          {{-- <option value="p1">All Projects</option> --}}
          @foreach($projects as $projectx)
            <option value="{{ $projectx->code }}" {{ $projectx->code == request()->project? 'selected': ($loop->first ? 'selected' : '') }}>
              {{ $projectx->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view-pp" name="perspective">
          {{-- , 'p2' => 'Excluding VAT' --}}
          @php
              $perspectives = ['p1' => 'Inflow & Outflow'];
              $selected = request()->perspective;
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>
              {{ $value }}
            </option>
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
              $selectedPeriod = request()->period;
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
<h3 class="fw-normal mb-3">Cash Flow Summary (Per Project)</h3>
<div id="rcff-report-table">
  <h3 class="project-label">{{ $project->name }}</h3>
  <div class="card mb-4 ps-0">
    <div class="table-responsive">
      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead style="background-color: white">
          <tr class="text-end py-1">
            <th class="dtheader"></th>
            @php
              $headerFormats = [
                'daily' => 'M d',
                'weekly' => 'M d',
                'monthly' => 'M Y',
                'quarterly' => 'M Y',
                'annually' => 'Y'
            ];
            @endphp
            @foreach($dateRanges as $date)
              <th class="dtheader">{{ date($headerFormats[$period], strtotime($date)) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody class="text-end">
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-1">Actual Invoice Collections (Schedule 1)</a></th>
            @foreach($dateRanges as $date)
              <td>{{ numReport($actual_invoice_collections[$date]) }}</td>
            @endforeach
          </tr>
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-2">Actual Other Inflows (Schedule 2)</a></th>
            @foreach($dateRanges as $date)
              <td>
                {{ numReport($actual_other_inflows[$date]) }}
              </td>
            @endforeach
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
            <th class="text-primary text-start ps-4">Actual Cash Inflows</th>
            @foreach($dateRanges as $date)
              <td>
                {{ numReport($sumActualInflows[$date]) }}
              </td>
            @endforeach
          </tr>
          <tr class="sublabel text-start">
            <th colspan="12" class="pb-1 ps-4"><span class="fw-normal text-muted small"><i>Less</i></span></th>
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-3">Actual Disbursements (Schedule 3)</a></th>
            @foreach($dateRanges as $date)
              @if($disbursements[$date] > 0)
                <td>
                  ({{ numReport($disbursements[$date]) }})
                </td>
              @else
                <td></td>
              @endif
            @endforeach
          </tr>
          {{-- <tr>
            <th class="text-primary text-start ps-4">VAT Collections</th>
            @foreach($dateRanges as $date)
              @if($vr[$date] > 0)
              <td>({{ numReport($vr[$date]) }})</td>
              @else
              <td>0</td>
              @endif
            @endforeach
          </tr> --}}
        </tbody>
        <tfoot class="ar-totals-footer fw-bolds-footer text-end">
          <tr>
            <th class="subheader fs-5 text-start ps-4">
              Net Cash Flow <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
            </th>
            @foreach($dateRanges as $index => $date)
              @php
                $currentNet = $net_cash_flow[$date];
                $previousNet = $index > 0 ? $net_cash_flow[$dateRanges[$index - 1]] : null;
                $isPositive = $currentNet > 0;
                $isIncrease = $index == 0 || ($index > 0 && $currentNet > $previousNet);
                $textClass = $isPositive ? ($isPositive ? 'text-green' : 'text-pink') : 'text-yellow';
              @endphp

              <td class="ar-total fw-bold">
                <span class="{{ $textClass }}">
                  @if($isPositive)
                    {{ $isPositive ? numReport($currentNet) : '(' . numReport($currentNet) . ')' }}
                  @else
                    {{ numReport($currentNet) }}
                  @endif
                </span>
              </td>
            @endforeach
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>


<!-- Schedule 1: Actual Invoice Collections -->
<div id="sched-1">
  <h3 class="fw-normal">Schedule 1: Actual Invoice Collections</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table id="tbl-expInf" class="table card-table table-vcenter">
        <thead>
          <tr>
            {{-- <th class="dtheader">Project/Client Name</th> --}}
            <th class="dtheader">Customer</th>
            <th class="dtheader">INV#</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Category</th>
            <th class="dtheader">Collection Date</th>
            <th class="dtheader text-end">Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse($invoices as $invoice)
            @forelse($invoice['histories'] as $collection)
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

<!-- Schedule 1: Actual Invoice Collections (Excluding VAT) -->
{{-- <div id="sched-1">
  <h3 class="fw-normal">Schedule 1: Actual Invoice Collections (Excluding VAT)</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table id="tbl-expInf" class="table card-table table-vcenter">
        <thead>
          <tr>
            <th class="dtheader">Customer</th>
            <th class="dtheader">INV#</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Category</th>
            <th class="dtheader">Collection Date</th>
            <th class="dtheader text-end">VAT Amount</th>
            <th class="dtheader text-end">Amount (Less VAT)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Mira Reyes</td>
            <td>SLI240229000055</td>
            <td>Electrical</td>
            <td>Residential</td>
            <td>Apr 01, 2024</td>
            <td class="text-end">240,000.00</td>
            <td class="text-end">2,000,000.00</td>
          </tr>
          <tr>
            <td>Ricky Dela Cruz</td>
            <td>SLI240229000057</td>
            <td>Electrical</td>
            <td>Industrial</td>
            <td>Apr 16, 2024</td>
            <td class="text-end">240,000.00</td>
            <td class="text-end">2,000,000.00</td>
          </tr>
          <tr>
            <td>Cyrix Joshua Corpuz</td>
            <td>SLI240229000065</td>
            <td>Electrical</td>
            <td>Commercial</td>
            <td>Apr 16, 2024</td>
            <td class="text-end">240,000.00</td>
            <td class="text-end">4,000,000.00</td>
          </tr>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="1" class="ar-total fw-bold">400,000.00</td>
            <td colspan="1" class="ar-total fw-bold">8,000,000.00</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div> --}}

  <!-- Schedule 2: Actual Other Inflows -->
<div id="sched-2">
  <h3 class="fw-normal">Schedule 2: Actual Other Inflows</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table id="tbl-exp-otherInf" class="table card-table vcenter">
        <thead>
          <tr>
            <th class="dtheader">Customer</th>
            <th class="dtheader">Particulars</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Received Date</th>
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
            <td class="text-end">{{ numReport($inflow->total_expected_amt) }}</td>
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
            <td colspan="2" class="ar-total fw-bold ms-auto">{{ numReport($preloadOtherInflows->sum('total_expected_amt')) }}</td>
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
            <th class="dtheader">Payee</th>
            <th class="dtheader">PRF#</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Payment Date</th>
            <th class="dtheader text-end">Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse($paymentRequests as $prf)
          <tr>
            <td>{{ $prf->payee?->entry }}</td>
            <td>{{ $prf->code }}</td>
            <td>{{ $prf->paymentRequests->first()->purpose }}</td>
            <td>{{ date('M d, Y', strtotime($prf->approved_date)) }}</td>
            <td class="text-end">{{ numReport($prf->total_amt) }}</td>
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
            <td colspan="2" class="ar-total fw-bold ms-auto">{{ numReport($paymentRequests->sum('total_amt')) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
