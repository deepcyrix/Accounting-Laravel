@php
  $symbol = getCurrencySymbol();
@endphp
<div class="col-lg-4 mb-3">
  <a href="#" class="card card-sm border-0 p-0">
    <div class="card-body p-2">
      <div class="row align-items-center">
        <div class="col-auto ps-3">
          <span class="avatar avatar-sm bg-azure-lt fs-3"><i class="ti ti-cash icon"></i></span>
        </div>
        <div class="col">
          <div class="subheader">Total Invoiced Amount</div>
          <div class="fw-bold fs-3">{!! monefy($gross_amount, $symbol) !!}</div>
          <div class="text-muted fs-5">{{ $countAllInvoices }} entries</div>
        </div>
      </div>
    </div>
  </a>
</div>
<div class="col-lg-4 mb-3">
  <a href="#" class="card card-sm border-0 p-0">
    <div class="card-body p-2">
      <div class="row align-items-center">
        <div class="col-auto ps-3">
          <span class="avatar avatar-sm bg-lime-lt fs-3"><i class="ti ti-checkbox icon"></i></span>
        </div>
        <div class="col">
          <div class="subheader">Total Collected Amount</div>
          <div class="fw-bold fs-3">{!! monefy($total_collected_receivable, $symbol) !!}</div>
          <div class="text-muted fs-5">{{ $countPaidInvoices }} entries</div>
        </div>
      </div>
    </div>
  </a>
</div>
<div class="col-lg-4 mb-3">
  <a href="#" class="card card-sm border-0 p-0">
    <div class="card-body p-2">
      <div class="row align-items-center">
        <div class="col-auto ps-3">
          <span class="avatar avatar-sm bg-yellow-lt fs-3"><i class="ti ti-rotate-clockwise-2 icon"></i></span>
        </div>
        <div class="col">
          <div class="subheader">Total Outstanding Balance</div>
          <div class="fw-bold fs-3">{!! monefy($unpaid_amount, $symbol) !!}</div>
          <div class="text-muted fs-5">{{ $countInvoices }} entries</div>
        </div>
      </div>
    </div>
  </a>
</div>
<div class="col-lg-12 mb-3">
  <div class="card">
    <div class="card-header d-flex align-items-center p-2">
      <span class="form-label py-1 ps-1 mb-0">Total Receivables</span>
    <div class="ms-auto text-muted py-1 pe-1">
      <a href="{{ route('portal.aging-reports.detailedReport') }}" class="btn btn-sm-new-variation btn-outline-primary" type="button">
        <span class="btn-title">View Aging Report</span>
        <i class="ti ti-circle-chevron-right icon"></i>
      </a>
    </div>
    </div>
    <div class="table-responsive">
      <table id="ar-overview" class="table table-vcenter card-table">
        <thead>
          <tr>
            <th class="dtheader">Total Outstanding Balance</th>
            <th class="dtheader">Current</th>
            <th class="dtheader">1-30 DAYS</th>
            <th class="dtheader">31-60 DAYS</th>
            <th class="dtheader">61-90 DAYS</th>
            <th class="dtheader">OVER 90 DAYS</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <!-- Total Outstanding Balance -->
            <td>
              <div class="amount">{!! monefy($unpaid_amount, $symbol) !!}</div>
              <div class="fs-5">
                {{ $unpaid_amount > 0 ? number_format(($unpaid_amount / $unpaid_amount) * 100) : 0 }}%
              </div>
            </td>
            <!-- Current -->
            <td>
              <div class="amount">{!! monefy($current, $symbol) !!}</div>
              <div class="entries text-muted fs-5">
                {{ $unpaid_amount > 0 ? number_format(($current / $unpaid_amount) * 100,2) : 0 }}%
              </div>
            </td>
            <!-- 1-30 DAYS -->
            <td>
              <div class="amount">{!! monefy($less_thirty, $symbol) !!}</div>
              <div class="entries text-muted fs-5">
                {{ $unpaid_amount > 0 ? number_format(($less_thirty / $unpaid_amount) * 100,2) : 0 }}%
              </div>
            </td>
            <!-- 31-60 DAYS -->
            <td>
              <div class="amount">{!! monefy($thirty_sixty, $symbol) !!}</div>
              <div class="entries text-muted fs-5">
                {{ $unpaid_amount > 0 ? number_format(($thirty_sixty / $unpaid_amount) * 100,2) : 0 }}%
              </div>
            </td>
            <!-- 61-90 DAYS -->
            <td>
              <div class="amount">{!! monefy($sixty_ninety, $symbol) !!}</div>
              <div class="entries text-muted fs-5">
                {{ $unpaid_amount > 0 ? number_format(($sixty_ninety / $unpaid_amount) * 100,2) : 0 }}%
              </div>
            </td>
            <!-- OVER 90 DAYS -->
            <td>
              <div class="amount">{!! monefy($more_ninety, $symbol) !!}</div>
              <div class="entries text-muted fs-5">
                {{ $unpaid_amount > 0 ? number_format(($more_ninety / $unpaid_amount) * 100,2) : 0 }}%
              </div>
            </td>
          </tr>
          <!--tr>
            <td colspan="5"{{--  class="d-flex justify-content-center text-center" --}}>
              <button class="btn btn-sm-new-variation btn-primary" type="button">
                <span class="btn-title">View Aging Report</span>
                <i class="ti ti-circle-chevron-right icon"></i>
              </button>
            </td>
          </tr-->
        </tbody>
        {{-- <tfoot><td></td></tfoot> --}}
      </table>
    </div>
  </div>
</div>
