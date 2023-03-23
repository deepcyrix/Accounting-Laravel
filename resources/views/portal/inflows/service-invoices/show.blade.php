@extends('_layouts.portal')

@section('title', 'View Sales Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/prime-invoice.css')}}">
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-9 text-center no-print">
      {{-- @include('deep.inflows._partials.inv-steps', ['invoice' => $invoice]) --}}
    </div>
    <div class="col-9">
      <!-- statuses -->
      <div class="card border-0 invoice-preview-card" id="form-printable">
        <div class="card-body">
          <div class="row">
            <div class="hide-print d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column p-sm-3 p-0">
              <div class="col-print-4 mb-xl-0">
                <div class="d-flex svg-illustration gap-2">
                  <img class="print-logo" id="client_logo" src="{{ getPrimeFile($organization->logo) }}">
                </div>
              </div>
              <div class="client-info">
                <div class="row">
                  <div class="col-auto">
                    <p class="mb-1">TIN: <strong>{{ $organization->profile? $organization->profile->tin:'' }}</strong></p>
                    <p class="mb-1">{{ $organization->profile? $organization->profile->website:'' }}</p>
                    <p class="mb-1">{{ $organization->profile? $organization->profile->email:'' }}</p>
                    <p class="mb-0">{{ $organization->profile? $organization->profile->telephone:'' }}</p>
                  </div>
                  <div class="col">
                    <p class="ps-3">{!! $organization->primary_address !!}
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div id="hide-for-print" class="show-print col-md-10 col-print-12 mb-2">
              <div class="row">
                <div class="col-md-12 col-lg-5 col-print-4 my-2">
                  <img class="print-logo" id="client_logo" src="{{ getPrimeFile($organization->logo) }}">
                </div>
                <div class="col col-print-4 my-2">
                    <div>TIN 010-088-875</div>
                    <div>https://deepofficegroup.com</div>
                    <div>p.esquivel@deepofficegroup.com</div>
                    <div>+632 683 7565</div>
                </div>
                <div class="col col-print-4 my-2">
                    <div>7th Flr 8 Rockwell, Hidalgo Drive,</div>
                    <div>Rockwell Center</div>
                    <div>Makati, Metro Manila 1210</div>
                    <div>Philippines</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body py-4">
          <div id="invoice-header">
            <div class="invoice-to px-4" style="float:left">
              <p class="fw-bold fs-3 mb-1">Bill To:</p>
              <p class="mb-1">Thomas shelby</p>
              <p class="mb-1">Shelby Company Limited</p>
              <p class="mb-1">Small Heath, B10 0HF, UK</p>
              <p class="mb-1">718-986-6062</p>
              <p class="mb-0">peakyFBlinders@gmail.com</p>
            </div>
            <div class="invoice-info px-4" style="float:right">
              <span class="fw-bold" style="font-size: 2.2rem">SERVICE INVOICE</span>
              <h4>Invoice# {{ $invoice->code }}</h4>
              <div class="mb-2">
                <span class="me-1">Date Issued:</span>
                <span class="fw-semibold">{{ date('Y/m/d', strtotime($invoice->inv_date)) }}</span>
              </div>
              <div class="mb-2">
                <span class="me-1">Date Due:</span>
                <span class="fw-semibold">{{ date('Y/m/d', strtotime($invoice->due_date)) }}</span>
              </div>
              <div class="mb-2">
                <span class="me-1">Project:</span>
                <span class="fw-semibold">{{ $invoice->project->name }}</span>
              </div>
            </div>
          </div>
        </div>
        <div class="table-responsive px-4">
          <table id="invoice-items-list" class="table border-top">
            <thead class="bg-primary-lt">
              <tr>
                <th>Item</th>
                <th>Description</th>
                <th class="text-center">Quantity</th>
                <th class="text-end">ExVAT Amount</th>
                <th class="text-end">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($invoice->invoiceItems as $invi)
                <tr>
                  <td>{{ $invi->item }}</td>
                  <td>{{ $invi->description }}</td>
                  <td class="text-center">{{ $invi->qty }}</td>
                  <td class="text-end">{{ monefy($invi->unit_cost) }}</td>
                  <td class="text-end">{{ monefy($invi->subtotal) }}</td>
                </tr>
                {{-- {{ dd($invi->itemBreakdowns) }} --}}
                @if($invi->itemBreakdowns()->count() > 0)
                  @foreach($invi->itemBreakdowns as $bd)
                  <tr>
                    <td></td>
                    <td class="pt-1 pb-0">{{ $bd->description }}</td>
                    <td class="pt-1 pb-0 text-center">{{ $bd->qty }}</td>
                    <td></td>
                    <td></td>
                  </tr>
                  @endforeach
                @endif
              @endforeach
            </tbody>
          </table>
        </div>
        <div id="invoice-breakdown" class="d-flex pt-4 px-4">
          <div class="align-items-stretch pt-4 ps-4 me-auto">
            {{-- <p class="mb-2">
              <span class="me-1 fw-semibold">Salesperson:</span>
              <span>Alfie Solomons</span>
            </p>
            <span>Thanks for your business</span> --}}
          </div>
          <div class="pe-5 text-end" style="font-weight:500">
            <p class="mb-2">Amount Ex.VAT:</p>
            <p class="mb-2">VAT:</p>
            {{-- <p class="mb-2">Total Amount Incl.VAT:</p> --}}
          </div>
          <div class="px-2 text-end">
            <p class="fw-semibold mb-2">{{ monefy($invoice->subtotal) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vat) }}</p>
            {{-- <p class="fw-semibold mb-2">{{ monefy($invoice->total) }}</p> --}}
            <hr class="mt-0 mb-0">
          </div>
        </div>
        <div id="invoice-total" class="d-flex px-4">
          <div id="invoice-total" class="border-top ms-auto px-2 py-1 fw-bold" style="background:rgba(32, 107, 196, 0.05) !important;font-size:0.9rem">
            <div class="d-flex">
              <div class="ps-2 pe-2 text-end">                 
                <p class="mb-0">Total Amount Incl.VAT:</p>
              </div>
              <div class="text-end">
                <p class="fw-semibold mb-0"><span>{{ monefy($invoice->total) }}</span></p>
              </div>
            </div>
          </div>
        </div>
        <div id="invoice-total" class="d-flex px-4">
          <div id="invoice-total" class="border-top ms-auto px-2 py-1 fw-bold">
            <div class="d-flex">
              <div class="text-end">
                <p class="fw-semibold mb-0">
                  <span>{{ monefy($invoice->total) }}</span>
                </p>
              </div>
            </div>
          </div>
        </div>
        <div id="invoice-balance" class="d-flex pt-2 px-4">
          <div class="ms-auto pe-5 text-end" style="font-weight:500">
            <p class="mb-2">Paid to Date:</p>
            <p class="mb-2">Balance:</p>
          </div>
          <div class="px-2 text-end">
            <p class="fw-semibold mb-2">{{ monefy($invoice->ptd ?? 0) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->balance ?? 0) }}</p>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div id="invoice-footer" class="col-12 mt-5 px-4">
              <span class="fw-semibold">Note:</span>
              <span>{{ $invoice->public_notes ?? '' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-3">
      {{-- <div class="card border-0 mb-3 ms-2">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <a href="{{route('deep.sales-invoices.editEx',vaultin($invoice->code))}}" class="btn btn-outline-primary mb-1">
                <i class="ti ti-send icon"></i> Edit Invoice</a>
            </div>
          </div>
        </div>
      </div> --}}
      @if($invoice->status == 'draft')
        <x-cardBorder.draft url="{{ route('portal.sales-invoices.editEx', vaultin($invoice->code)) }}"
          submit="{{ route('portal.sales-invoices.submit', vaultin($invoice->code)) }}">
        </x-cardBorder.draft>
      @endif
      @if($invoice->status == 'submitted')
        <x-cardBorder.sent url="{{ route('portal.sales-invoices.upload', vaultin($invoice->code)) }}"
          message="Invoice">
        </x-cardBorder.sent>
      @endif
      @if($invoice->status == 'approved')
        <x-cardBorder.done url="{{ route('portal.sales-invoices.submit', vaultin($invoice->code)) }}"
          message="Attach File">
        </x-cardBorder.done>
      @endif
      <div class="card border-0 mb-3">
        <div class="card-body row">
          <div class="col">
            <div class="form-label">Multiple Upload</div>
            <a href="{{ route('core.media-files.index', ['folder'=>'Inflows','model'=> class_basename($invoice),'id' => vaultin($invoice->code)]) }}" 
              class="btn btn-primary">Upload</a>
          </div>
        </div>
      </div>
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <div class="mt-1">
                <div class="form-label">Print Options</div>
              </div>
              <button onclick="docprint();" class="btn btn-primary"><i class="ti ti-printer icon"></i> <span>Print Document</span></button>
            </div>
          </div>
        </div>
      </div>
      <!--Start of Activity Log -->
        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Sales Invoice'])
          </div>
        </div>
      <!--End of Activity Log -->
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  function docprint(){
    $("#form-printable").print({
      addGlobalStyles : true,
      stylesheet : null,
      rejectWindow : true,
      noPrintSelector : ".no-print",
      iframe : true,
      append : null,
      prepend : null,
      title: '{{ 'Sales Invoice '.$organization->code .' '.$organization->name }}',
    });
  }
</script>
@endsection