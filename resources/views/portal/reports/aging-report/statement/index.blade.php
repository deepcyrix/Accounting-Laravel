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
{{-- <div class="container-fluid">
  My  {{ auser()->organization->name }} permissions:<br><br>
  @foreach(auser()->getAllPermissions() as $perm)
    <li>{{ $perm->name }}</li>
  @endforeach
</div> --}}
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
  {{-- <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.reports._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4">Statement of Account</h2> --}}
          {{-- <div class="row mb-3">
            <form action="{{ route('portal.aging-reports.statement') }}" method="GET">
              @csrf
              <div class="col-8">
                <div class="row mb-3">
                  <select name="customer" id="" class="form-select calfselect">
                    <option selected disabled>-- Select Customer --</option>
                    @foreach ($customers as $customer)
                      <option value="{{ $customer->id }}" {{ session()->get('customer') == $customer->id ? 'selected' : '' }}>{{ $customer->entry }}</option>
                    @endforeach
                  </select>
                </div>
                <button class="btn btn-primary">
                  Generate
                </button>
              </div>
            </form>
          </div> --}}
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

  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      @if (isset($person))
        <div id="salesinvoice-doc" class="doc-preview card border-1 mb-3">
          <div id="form-printable" class="card-body">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-header">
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
                    {{-- <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span> --}}
                  </div>

              {{-- Added Project field in Sales Order --}}
                  <div class="mb-2">
                    <span class="me-1">Re:</span>
                    Statement of Account
                  </div>
                  {{-- <div class="mb-2">
                    <span class="me-1">Re:</span>
                    Statement of Account
                  </div> --}}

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
                      <th class="text-center">Quantity</th>
                      <th class="text-center">Unit Price</th>
                      <th class="text-center">Amount</th>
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
                          <td class="text-center">{{ numerify($item->qty) }}</td>
                          <td class="text-center">{{ monefy($item->unit_cost) }}</td>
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
        {{-- </div>
      </div>
    </div>
  </div> --}}
</div>
@endsection

@section('modals')
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
@endsection
