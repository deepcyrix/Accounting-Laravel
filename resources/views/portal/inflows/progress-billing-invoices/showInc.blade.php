@extends('_layouts.portal')

@section('title', 'View Progress Billing Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/prime-invoice.css')}}">
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-9 text-center no-print">
    </div>
    <div class="col-9">
      <div class="card border-0 invoice-preview-card" id="form-printable">
        <div class="card-body">
          <div class="row">
            <div class="hide-print d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column p-sm-3 p-0">
              <div class="col-print-4 mb-xl-0">
                <div class="d-flex svg-illustration gap-2">
                  <img class="print-logo" id="client_logo" src="{{ getPrimeFile($org->logo) }}">
                </div>
              </div>
              <div class="client-info">
                <div class="row">
                  <div class="col-auto">
                    <p class="mb-1">TIN: <strong>{{ $org->profile? $org->profile->tin:'' }}</strong></p>
                    <p class="mb-1">{{ $org->profile? $org->profile->website:'' }}</p>
                    <p class="mb-1">{{ $org->profile? $org->profile->email:'' }}</p>
                    <p class="mb-0">{{ $org->profile? $org->profile->telephone:'' }}</p>
                  </div>
                  <div class="col">
                    <p class="ps-3">{!! $org->primary_address !!}
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div id="hide-for-print" class="show-print col-md-10 col-print-12 mb-2">
              <div class="row">
                <div class="col-md-12 col-lg-5 col-print-4 my-2">
                  <img class="print-logo" id="client_logo" src="https://www.portalofficehub.com/storage/{{ $org->icon_logo }}">
                </div>
                <div class="col col-print-4 my-2">
                  <div>{{ $org->profile? $org->profile->tin:'' }}</div>
                  <div>{{ $org->profile? $org->profile->website:'' }}</div>
                  <div>{{ $org->profile? $org->profile->email:'' }}</div>
                  <div>{{ $org->profile? $org->profile->telephone:'' }}</div>
                </div>
                <div class="col col-print-4 my-2">
                  <div>{{ $org->line }},</div>
                  <div>{{ $org->city }}, {{ $org->region }} {{ $org->zip }}</div>
                  <div>{{ $org->country }}</div>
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
              <span class="fw-bold" style="font-size: 2.2rem">PROGRESS BILLING INVOICE</span>
              <h4>Invoice# {{ $invoice->code }}</h4>
              <div class="mb-2">
                <span class="me-1">Date Issued:</span>
                <span class="fw-semibold">25/08/2021</span>
              </div>
              <div class="mb-2">
                <span class="me-1">Date Due:</span>
                <span class="fw-semibold">29/08/2021</span>
              </div>
            </div>
          </div>
        </div>
        <div class="table-responsive px-4">
          <table id="invoice-items-list" class="table border-top">
            <thead style="background:#f2f3f4;">
              <tr>
                <th>Item</th>
                <th>Description</th>
                <th class="text-center">Quantity</th>
                <th class="text-end">Incl VAT Amount</th>
                <th class="text-end">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($invoice->invoiceItems as $invi)
                <tr>
                  <td>{{ $invi->serviceItem->name }}</td>
                  <td>{{ $invi->serviceItem->description }}</td>
                  <td class="text-center">{{ $invi->qty }}</td>
                  <td class="text-end">{{ monefy($invi->serviceItem->amount) }}</td>
                  <td class="text-end">{{ monefy($invi->subtotal) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div id="invoice-breakdown" class="d-flex pt-4 px-4">
          <div class="align-items-stretch pt-4 ps-4 me-auto">
            {{-- <p class="mb-2">
              <span class="me-1 fw-semibold">Progress Billingperson:</span>
              <span>Alfie Solomons</span>
            </p>
            <span>Thanks for your business</span> --}}
          </div>
          <div class="pe-5 text-end" style="font-weight:500">
            <p class="mb-2">Subtotal:</p>
            <p class="mb-2">VATable:</p>
            <p class="mb-2">VAT Exempt:</p>
            <p class="mb-2">VAT Zero-Rated:</p>
            <p class="mb-2">VAT:</p>  
          </div>
          <div class="px-2 text-end">
            <p class="fw-semibold mb-2">{{ monefy($invoice->subtotal) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vatable) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vatx) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vatz) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vat) }}</p>
            {{-- <hr class="mt-0 mb-0"> --}}
          </div>
        </div>
        <div id="invoice-total" class="d-flex px-4">
          <div id="invoice-total" class="border-top ms-auto px-2 py-1 fw-bold" style="background:#f2f3f4;font-size:0.9rem">
            <div class="d-flex">
              <div class="ps-2 pe-5 text-end">                 
                <p class="mb-0">Total:</p>
              </div>
              <div class="text-end">
                <p class="fw-semibold mb-0"><span>{{ monefy($invoice->total) }}</span></p>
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
              <a href="{{route('portal.progress-billing-invoices.editInc',vaultin($invoice->code))}}" class="btn btn-outline-primary mb-1">
                <i class="ti ti-send icon"></i> Edit Invoice</a>
            </div>
          </div>
        </div>
      </div> --}}
      @if($invoice->status == 'draft')
        <x-cardBorder.draft url="{{ route('portal.progress-billing-invoices.editInc', vaultin($invoice->code)) }}"
          submit="{{ route('portal.progress-billing-invoices.submit', vaultin($invoice->code)) }}">
        </x-cardBorder.draft>
      @endif
      @if($invoice->status == 'submitted')
        <x-cardBorder.sent url="{{ route('portal.progress-billing-invoices.upload', vaultin($invoice->code)) }}"
          message="Invoice">
        </x-cardBorder.sent>
      @endif
      @if($invoice->status == 'approved')
        <x-cardBorder.done url="{{ route('portal.progress-billing-invoices.submit', vaultin($invoice->code)) }}"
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

      @include('_particles.attach-tags')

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
          @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Progress Billing Invoice'])
        </div>
      </div>
    <!--End of Activity Log -->
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/forms/dropdown-tree.js') }}"></script>
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
    var SampleJSONData = @json_encode($perspectives);
    jQuery(document).ready(function($) {
      $('#category-droptree').comboTree({
        source : SampleJSONData,
        isMultiple: true,
        cascadeSelect: true,
        collapse: false
      });
  });
</script>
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
      title: '{{ 'CA'.$org->code .' '.$org->name }}',
    });
  }
</script>
@endsection