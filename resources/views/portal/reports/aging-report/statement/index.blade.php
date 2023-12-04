@extends('_layouts.portal')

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
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
 {{--  <div>@include('_partials.forms.search')</div> --}}
  <div class="ps-2 d-flex align-items-center">
    <form action="{{ route('portal.aging-reports.statement') }}" method="GET">
      <div class="row p-0">
        <div class="col">
         <select name="customer" id="" class="form-select calfselect">
            <option selected disabled>-- Select Customer --</option>
            @foreach ($customers as $customer)
              <option value="{{ $customer->id }}" {{ session()->get('customer') == $customer->id ? 'selected' : '' }}>{{ $customer->entry }}</option>
            @endforeach
          </select>
        </div>
        {{-- <div class="col">
          <input type="text" name="datefilterx" class="form-control pull-right" value="" />
        </div> --}}
        <div class="col-auto px-0 m-0">
          <button type="submit" class="btn btn-outline-info">
            <i class="ti ti-report icon"></i> Generate
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="aging-report-tabs">
    <ul class="nav nav-tabs-primary tabs-line mb-3">
      <li class="nav-item ">
        <a href="{{ route('portal.aging-reports.detailedReport') }}" class="nav-link nav-link-title">
          Detailed
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('portal.aging-reports.perCustomer') }}" class="nav-link nav-link-title">
          Per Customer
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('portal.aging-reports.statement') }}" class="nav-link nav-link-title active">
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
                  <p class="fw-bold fs-3 mb-1 subtitle">Customer:</p>
                  <p id="customer-name" class="fw-bold mb-1">{{ $person->entry }}</p>
                  <div class="mb-1">
                    <span class="me-1">Address:</span>
                    <span id="customer-address1"  class="fw-semibold">
                      @if($person->activeAddress())
                        {!! $person->activeAddress()->entry !!}
                      @endif
                    </span>
                    {{-- <div id="customer-address2" class="fw-semibold" style="">Small Heath, B10 0HF, UK</div> --}}
                  </div>
                  <div class="mb-1">
                     <span class="me-1">TIN:</span>
                     <span id="customer-tin">{{ $person->tin }}</span>
                  </div>
                  <div class="mb-1">
                     <span class="me-1">Email:</span>
                     <span id="customer-email">{{ $person->email }}</span>
                  </div>
                  <div class="mb-1">
                     <span class="me-1">Contact:</span>
                     <span id="customer-contact">{{ $person->contact_num }}</span>
                  </div>
                </div>
                <div class="invoice-info px-4" style="margin-top:-6px;">                  <p id="form-control-no" class="subtitle mb-2">SOA#221005000001</p>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">
                      {{-- Aug 25, 2021 --}}
                      {{ \Carbon\Carbon::now()->format('M d, Y') }}
                    </span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Billing Period:</span>
                    <span class="fw-semibold">Jul 01, 2021 - Aug 30, 2021</span>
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
                      <th>INV ID</th>
                      <th>Invoice Date</th>
                      <th>Due Date</th>
                      <th class="text-end">Invoice Amount</th>
                      <th class="text-end">Payment Received</th>
                      <th class="text-end">Outstanding</th>
                      <th class="text-center">Days Overdue</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($person->invoices as $invoice)
                      @foreach ($invoice->invoiceItems as $item)
                      <tr>
                        <td>{{ $invoice->code }}</td>
                        <td>{{ date('M d, Y', strtotime($invoice->inv_date)) }}</td>
                        <td>{{ date('M d, Y', strtotime($invoice->due_date)) }}</td>
                        <td class="text-end">
                          {{-- {{ numerify($item->qty) }} {{ $invoice->category == 'progress-billing' ? '%':'Qty' }} --}}
                          {{ numReport($invoice->total) }}
                        </td>
                        <td class="text-end">{{ numReport($invoice->ptd) }}</td>
                        <td class="text-end">{{ numReport($invoice->balance) }}</td>
                        <td class="text-center">
                          {{ isPastDue($invoice->due_date, request()->reportDate?? date('Y-m-d')) ? daysPastDue($invoice->due_date, request()->reportDate?? date('Y-m-d')) : 0 }}
                        </td>
                      </tr>
                      @endforeach
                    @endforeach
                  </tbody>
                  <tfooter>
                    <tr id="total-1">
                      <td class="text-end py-2" colspan="3">TOTAL</td>
                      <td class="text-end py-2">
                        {{-- ₱ 2,400,000 --}}
                        {{ numReport($person->invoices->sum('total')) }}
                      </td>
                      <td class="text-end py-2">
                        {{ numReport($person->invoices->sum('ptd')) }}
                      </td>
                      <td class="text-end py-2">
                        {{ numReport($person->invoices->sum('balance')) }}
                      </td>
                      <td></td>
                    </tr>
                  </tfooter>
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
                        <td>{{ numReport($person->invoices->sum('total')) }}</td>
                      </tr>
                      <tr>
                        <td>Payment Received:</td>
                        <td>{{ numReport($person->invoices->sum('ptd')) }}</td>
                      </tr>
                      <tr id="total-1">
                        <td>Outstanding:</td>
                        <td>{{ numReport($person->invoices->sum('balance')) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>

            {{-- <section id="doc-header">
              <div class="d-flex justify-content-between">
                <div class="invoice-info px-4" style="margin-top:-6px;">
                  <span class="fw-bold form-title">STATEMENT OF ACCOUNT</span>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">{{ date('M d, Y') }}</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">To:</span>
                    <span class="fw-semibold">{{ $person->entry }}</span>
                  </div>

                  <div class="mb-2">
                    <span class="me-1">Re:</span>
                    Statement of Account
                  </div>

                </div>
              </div>
            </section>
            <section id="doc-items" class="pt-4">
              <div class="table-responsive px-2">
                <table id="doc-items-list" class="table border-top">
                  <thead>
                    <tr>
                      <th>Code</th>
                      <th>Date Issued</th>
                      <th>Description</th>
                      <th class="text-end">Unit(Qty/%)</th>
                      <th class="text-end">Unit Price</th>
                      <th class="text-end">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($person->invoices as $invoice)
                      <td colspan="14" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;" class="dtfc-fixed-left">
                        <div class="d-flex fw-bolder">
                          <div>
                            {{ $invoice->code }}
                          </div>
                          <div class="ms-auto">
                            {{ monefy($invoice->total) }}
                          </div>
                        </div>
                      </td>
                      @foreach ($invoice->invoiceItems as $item)
                        <tr>
                          <td>{{ $invoice->code }}</td>
                          <td>{{ date('M d, Y', strtotime($invoice->inv_date)) }}</td>
                          <td>{{ $item->description }}</td>
                          <td class="text-end">{{ numerify($item->qty) }} {{ $invoice->category == 'progress-billing' ? '%':'Qty' }}</td>
                          <td class="text-end">{{ monefy($item->unit_cost) }}</td>
                          <td class="text-end">{{ monefy($item->subtotal) }}</td>
                        </tr>
                      @endforeach
                    @endforeach
                    <td colspan="14" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;" class="dtfc-fixed-left">
                      <div class="d-flex fw-bolder">
                        <div>
                          Grand Total:
                        </div>
                        <div class="ms-auto">
                          {{ monefy($person->invoices->sum('total')) }}
                        </div>
                      </div>
                    </td>
                  </tbody>
                </table>
              </div>
            </section> --}}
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
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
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
  $('input[name="datefilterx"]').daterangepicker({
    autoUpdateInput: false,
    locale: {
        cancelLabel: 'Clear'
    }
  });
  $('input[name="datefilterx"]').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
  });

  $('input[name="datefilterx"]').on('cancel.daterangepicker', function(ev, picker) {
      $(this).val('');
  });
</script>
@endsection
