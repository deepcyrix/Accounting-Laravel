@extends('_layouts.'.userside())

@section('title', $organization->name. ' Aging Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
@endsection

@push('styles')
<style>
  .aging-report-header-actions .task-select-wrapper { min-width: 280px; max-width: 340px; width: 100%; }
  .aging-report-header-actions .daterange-input { min-width: 220px; }
  .aging-report-header-actions .ts-trigger { min-height: 42px; }
  .aging-report-header-actions .form-control { height: calc(2.25rem + 2px); }
</style>
@endpush

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  <div class="ps-2 d-flex align-items-center aging-report-header-actions">
    <form action="{{ route(userside(). '.aging-reports.statement') }}" method="GET">
      <div class="row gx-2 gy-2 align-items-center m-0">
        <div class="col-auto w-auto">
          <div class="task-select-wrapper">
            @livewire('task-select', [
              'name'        => 'customer',
              'placeholder' => '--Select Customer--',
              'required'    => true,
              'searchable'  => true,
              'clearable'   => false,
              'options'     => $customers,
              'preselected' => request()->get('customer'),
            ])
          </div>
        </div>
        <div class="col-auto w-auto">
          <input type="text" name="datesx" class="form-control daterange-input" value="" />
        </div>
        <div class="col-auto px-0 m-0 pt-2">
          <button type="submit" class="btn btn-outline-info">
            <i class="ti ti-report icon"></i> Generate
          </button>
        </div>
        <div class="col-auto">
          @if (isset($person))
          <button type="button" onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
            <i class="ti ti-file-analytics icon"></i> Export
          </button>
          @endif
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
<div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  @include('_partials.error-alert')
  @include('_partials.warning-alert')
  @include('_partials.danger-alert')
  @include('_partials.info-alert')
</div>
  <div class="aging-report-tabs">
    <ul class="nav nav-tabs-primary tabs-line mb-3">
      <li class="nav-item ">
        <a href="{{ route(userside(). '.aging-reports.detailedReport') }}" class="nav-link nav-link-title">
          Detailed
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route(userside(). '.aging-reports.perCustomer') }}" class="nav-link nav-link-title">
          Per Customer
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route(userside(). '.aging-reports.statement') }}" class="nav-link nav-link-title active">
          Statement of Account
        </a>
      </li>
    </ul>
  </div>

  <h3 class="fw-normal mb-2">Statement of Account Aging Report</h3>
  @if(!request()->customer)
  <div class="default-state">
    <div class="empty">
      <div class="mb-4">
        <img src="{{ asset('doi/assets/illustrations/No data-amico.svg') }}" height="128" alt="">
      </div>
      <p class="empty-title text-muted fs-3">Search Customer..</p>
      <p class="empty-subtitle text-muted">
        Select a customer to generate report
      </p>
    </div>
  </div>
  @endif
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      @if (isset($person))
        <div id="salesinvoice-doc" class="doc-preview card border-1 mb-3">
          <div id="form-printable" class="card-body">
            @include('_partials.displays.org-info', ['organization' => $organization])

            <section id="invoice-header">
              <div class="d-flex justify-content-between">
                <div class="invoice-to px-4">
                  {{-- <p class="fw-bold fs-3 mb-1 subtitle">Customer:</p> --}}
                  <p id="customer-name" class="fw-bold fs-3 mb-1">{{ $person?->entry }}</p>
                  @if($person->activeAddress())
                  <div class="mb-1">
                    <span class="me-1">Address:</span>
                    <span id="customer-address1"  class="fw-semibold">
                      {{-- @if($person->activeAddress()) --}}
                        {!! $person->activeAddress()->entry !!}
                      {{-- @endif --}}
                    </span>
                    {{-- <div id="customer-address2" class="fw-semibold" style="">Small Heath, B10 0HF, UK</div> --}}
                  </div>
                  @endif
                  @if($person->tin)
                  <div class="mb-1">
                     <span class="me-1">TIN:</span>
                     <span id="customer-tin">{{ $person->tin }}</span>
                  </div>
                  @endif
                  @if($person->email)
                  <div class="mb-1">
                     <span class="me-1">Email:</span>
                     <span id="customer-email">{{ $person->email }}</span>
                  </div>
                  @endif
                  @if($person->contact_num)
                  <div class="mb-1">
                     <span class="me-1">Contact:</span>
                     <span id="customer-contact">{{ $person->contact_num }}</span>
                  </div>
                  @endif
                </div>
                <div class="invoice-info px-4" style="margin-top:-6px;">                  <p id="form-control-no" class="subtitle fw-bold mb-2">{{ $statement?->code }}</p>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">
                      {{ \Carbon\Carbon::now()->format('M d, Y') }}
                    </span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Billing Period:</span>
                    <span class="fw-semibold">
                      {{ $startdate->format('M d, Y') }} - {{ $enddate->format('M d, Y') }}
                    </span>
                  </div>
                </div>
              </div>
            </section>

            <section id="doc-items">
              <h1 class="text-center fw-bold mt-3 mb-0">STATEMENT OF ACCOUNT</h1>
              <hr class="mt-1" />
              <div class="table-responsive px-2">
                <table id="doc-items-list" class="table border-top">
                  <thead>
                    <tr>
                      <th class="dtheader">INV ID</th>
                      <th class="dtheader">Invoice Date</th>
                      <th class="dtheader">Due Date</th>
                      <th class="dtheader text-end">CWT Receivable(2307)</th>
                      <th class="dtheader text-end">Invoice Amount</th>
                      <th class="dtheader text-end">Payment Received</th>
                      <th class="dtheader text-end">Outstanding</th>
                      <th class="dtheader text-center">Days Overdue</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($person->invoices as $invoice)
                      <tr>
                        <!-- INV ID --> 
                        <td>
                          <a href="{{ $invoice->route_link }}" target="_blank">
                            <strong>
                              {{ $invoice->code }}
                            </strong>
                          </a>
                          <br>

                          @if ($invoice->project)
                            <small>
                              Project: {{ $invoice->project?->name }}
                            </small>
                          @endif

                          {{-- @if($invoice->journal_description)
                            <br>
                            <small>
                              {{ $invoice->journal_description }}
                            </small>
                          @endif --}}
                      </td>
                        <!-- Invoice Date -->
                        <td>{{ date('M d, Y', strtotime($invoice->inv_date)) }}</td>
                        <!-- Due Date -->
                        <td>{{ date('M d, Y', strtotime($invoice->due_date)) }}</td>
                        <!-- CWT Receivable (2307) -->
                        <td class="text-end">
                          {{ numReport($invoice->ewt) }}
                        </td>
                        <!-- Invoice Amount -->
                        <td class="text-end">
                          {{-- {{ numerify($item->qty) }} {{ $invoice->category == 'progress-billing' ? '%':'Qty' }} --}}
                          {{ numReport($invoice->adjusted_total) }}
                        </td>
                        <!-- Payment Received -->
                        <td class="text-end">{{ numReport($invoice->collected) }}</td>
                        <!-- Outstanding -->
                        <td class="text-end">{{ numReport($invoice->outstanding) }}</td>
                        <!-- Days Overdue -->
                        <td class="text-center">
                          {{ isPastDue($invoice->due_date, request()->reportDate?? date('Y-m-d')) ? daysPastDue($invoice->due_date, request()->reportDate?? date('Y-m-d')) : 0 }}
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                  <tfoot class="ar-totals-footer">
                    <tr class="fw-bold fs-4">
                      <td class="text-end py-2" colspan="3">TOTAL</td>
                      <td class="ar-total text-end py-2">
                        {{ numReport($taxCred) }}
                      </td>
                      <td class="ar-total text-end py-2">
                        {{-- {{ getCurrencySymbol() }} 2,400,000 --}}
                        {{ numReport($gross_amount) }}
                      </td>
                      <td class="ar-total text-end py-2">
                        {{ numReport($collected_amount) }}
                      </td>
                      <td class="ar-total text-end py-2">
                        {{ numReport($unpaid_amount) }}
                      </td>
                      <td></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </section>

            <section id="payment-info" class="pt-4">
              <div class="row py-sm-3 px-3">
                <div class="col-md-7 col-print-7 mb-md-0 mb-1">
                  <div class="mb-3 pe-4">
                    {{-- <p>
                      <strong>Payment Options:</strong>
                      <p>*Cash : deposit to Asian United Bank (AUB): SolarNRG Philippines Inc. - 059-01-000063-1 <br>
                      **Check : please make checks payable to SOLARNRG PHILIPPINES INC.</p>
                    </p> --}}
                  </div>
                </div>
                <div class="col-md-5 col-print-5 d-flex justify-content-end">
                  <table id="breakdowns" class="table text-end ps-5 mb-5">
                    <tbody>
                      <tr class="bg-muted-lt"><td class="text-center subheader fs-5" colspan="2">Billing Summary:</td></tr>
                      <tr>
                        <td>Invoice Amount:</td>
                        <td>{{ numReport($gross_amount) }}</td>
                      </tr>
                      <tr>
                        <td>CWT Receivable(2307)</td>
                        <td>{{ numReport($taxCred) }}</td>
                      </tr>
                      <tr>
                        <td>Payment Received:</td>
                        <td>{{ numReport($collected_amount) }}</td>
                      </tr>
                      <tr id="total-1">
                        <td>Outstanding:</td>
                        <td>{{ numReport($unpaid_amount) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
          </div>
        </div>
      @endif
    </div>
    <div class="col-md-12 col-lg-3">
      @if (isset($person))
        @include('_particles.print-doc')
      @endif
    </div>
  </div>
</div>
@endsection

@section('modals')
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<script type="text/javascript" src="{{ asset('doi/js/scripts/forms/date-range-picker.js') }}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  momentStart = moment('{{ $startdate }}').format('MM/DD/YYYY hh:mm:ss');
  momentEnd = moment('{{ $enddate }}').format('MM/DD/YYYY hh:mm:ss');
  $('input[name="datesx"]').daterangepicker({
    startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
    endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
  });
</script>

<script>
  function isParentHidden(element) {
    if (!element.parentElement) return false;
    if (element.parentElement.classList.contains('d-none')) return true;
    return isParentHidden(element.parentElement);
  }

  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();
    let sheetIndex = 1;

    tables.forEach((table) => {
      if (!isParentHidden(table)) {
        const ws = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(wb, ws, 'Table ' + sheetIndex);
        sheetIndex++;
      }
    });

    XLSX.writeFile(wb, 'quick_export_statement_of_account.xlsx');
  }
</script>
@endsection

