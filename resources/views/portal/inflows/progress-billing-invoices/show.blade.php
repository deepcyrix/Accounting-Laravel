@extends('_layouts.portal')

@section('title', 'View Progress Billing Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $invoice])
        </div>
      </div>
      <!-- /statuses -->
      <div id="serviceInvoice-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_partials.displays.org-info', ['organization' => $organization])
          <section id="doc-header">
            <div class="d-flex justify-content-between">
              @include('_partials.displays.customer-info', ['customer' => $invoice->customer])
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title-pbi">PROGRESS BILLING <br> INVOICE</span>
                <div class="mb-2">
                  <span class="me-1">ID:</span>
                  <span id="form-control-no"><strong>{{ $invoice->code }}</strong></span>
                </div>
                <div class="mb-2">
                  <span class="me-1">Date Issued:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->inv_date)) }}</span>
                </div>
                <div class="mb-2">
                  <span class="me-1">Date Due:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                </div>

                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold">{{ $invoice->project?->name }}</span>
                  {{-- <span class="fw-semibold">{{ $invoice->project?->name }}</span> --}}
                </div>

              </div>
            </div>
          </section>

          <section id="doc-items" class="pt-4">
            <div class="table-responsive px-2">
              <table id="doc-items-list" class="table border-top">
                <thead>
                  <tr>
                    <th class="dtheader">Item</th>
                    <th class="dtheader">Description</th>
                    <th class="dtheader text-end">Qty</th>
                    <th class="dtheader text-end">PROJECT CONTRACT AMOUNT</th>
                    <th class="text-center dtheader">Contract Payment Terms</th>
                    {{-- <th class="text-center">Unit Price</th> --}}
                    <th class="text-end dtheader">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($invoice->invoiceItems as $invi)
                    <tr>
                      <td>
                        {{ $invi->serviceItem?->name ?? $invi->item }}
                        {{-- @if($invi->vat_type == 'NVS')
                          <br>(<i>{{ $invi->vat_type}}</i>)
                        @endif --}}
                      </td>
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td>
                          <div class="main-item fw-bold">{{ $invi->description }}</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->description }}</div>
                          @endforeach
                        </td>
                      @else
                        <td>{{ $invi->description }}</td>
                      @endif
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td class="text-end">
                          <div class="main-item">1</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                      @else
                      <td class="text-end">1</td>
                      @endif
                      <td class="text-end">
                        {{ monefy($invoice->project?->amount, getDocSymbol($invoice->project)) }}
                      </td>
                      <td class="text-center">{{ $contractTerm?->term }} {{ $invi->qty }}%</td>
                      <td class="text-end">{{ monefy($invi->subtotal, getDocSymbol($invi)) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </section>

          <section id="payment-info">
            <div class="d-flex justify-content-between">
              <div id="doc-notes" class="mt-5 ps-3 pe-4">
                <p>
                  @include('_partials.forms.fields.sanitized-tags', ['content' => $invoice->public_notes])
                </p>
              </div>

              <div id="total-breakdown" class="ms-auto pt-4 px-2">
                <table id="breakdowns" class="table text-end ps-5 mb-5">
                  <tbody>
                    <tr>
                      <td>Subtotal Amount:</td>
                      <td>{{ monefy($invoice->subtotal, getDocSymbol($invoice)) }}</td>
                    </tr>
                    @if($invoice->firstDiscount)
                    <tr>
                      <td>Discount{{ $invoice->firstDiscount->type == 'percent'? '('. numReport($invoice->firstDiscount->amount) .'%):':':' }}</td>
                      <td class="text-red">-{{ monefy($invoice->discount, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td><span class="w-px-100">Discounted Subtotal Amount:</span></td>
                      <td>{{ monefy($invoice->subtotal - $invoice->discount, getDocSymbol($invoice)) }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td>VAT Sales:</td>
                      <td>{{ monefy($invoice->vatable, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Zero-Rated:</td>
                      <td>{{ monefy($invoice->vatz, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Exempt:</td>
                      <td>{{ monefy($invoice->vatx, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>Subtotal Sales:</td>
                      <td>
                        @if($invi->vat_type == 'NVS')
                        {{ monefy($invoice->total, getDocSymbol($invoice)) }}
                        @else
                        {{ monefy($invoice->subtotal_sales, getDocSymbol($invoice)) }}
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <td>VAT:</td>
                      <td>{{ monefy($invoice->vat, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr id="total-1">
                      <td>Total Amount Due for Non withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      @if($invoice->tax_code_id)
                      <td id="less-withholding-title">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $invoice->taxCode->atc_entry }}):</td>
                      @endif
                      <td>@if($invoice->tax_code_id){{ monefy($invoice->ewt, getDocSymbol($invoice)) }}@endif</td>
                    </tr>
                    @if($invoice->tax_code_id)
                    <tr id="total-2">
                      <td>Total Amount Due For Withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total_lewt, getDocSymbol($invoice)) }}</td>
                    </tr>
                    @endif
                    <tr><td class="pt-5"></td></tr>
                    {{-- <tr>
                      <td>Total Project Amount</td>
                      <td>{{ monefy($invoice->project->amount) }}</td>
                    </tr> --}}
                    {{-- <tr>
                      <td class="border-top">
                        @if($invoice->downpayments->count() > 0)
                          @foreach($invoice->downpayments as $dp)
                            <p class="mb-2">{{ $dp->description.': '.$dp->amt_percentage }}%</p>
                          @endforeach
                        @endif
                      </td>
                      <td class="border-top">
                        @if($invoice->downpayments->count() > 0)
                          @foreach($invoice->downpayments as $dp)
                            <p class="fw-semibold mb-2">{{ monefy($dp->amount ?? 0) }}</p>
                          @endforeach
                        @endif
                      </td>
                    </tr> --}}
                    {{-- <tr>
                      <td class="border-top">
                        @if($invoice->invoiceItems->count() > 0)
                          @foreach($invoice->invoiceItems as $dp)
                            <p class="mb-2">{{ $dp->item.': '.$dp->qty }}%</p>
                          @endforeach
                        @endif
                      </td>
                      <td class="border-top">
                        @if($invoice->invoiceItems->count() > 0)
                          @foreach($invoice->invoiceItems as $dp)
                            <p class="fw-semibold mb-2">{{ monefy($dp->subtotal ?? 0) }}</p>
                          @endforeach
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <td>Unbilled Balance</td>
                      @php
                        $total = $invoice->project->amount - $for_unbilled;
                        //$invoice->invoiceItems->sum('subtotal');
                      @endphp
                      <td>{{ monefy($total) }}</td>
                    </tr> --}}
                    <tr>
                      <td class="border-top">Paid to Date:</td>
                      <td>{{ monefy($invoice->ptd ?? 0, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>Outstanding Balance:</td>
                      <td>{{ monefy($invoice->balance ?? 0, getDocSymbol($invoice)) }}</td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
          </section>
          <div class="row d-flex justify-content-center text-center">
            @include('_partials.signatories.show-page', ['entry' => $invoice])
          </div>
        </div>
      </div>
      @include('_partials.displays.private-notes')
    </div>

    <div class="col-md-12 col-lg-3">
<div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
      <div class="row">
        <div class="col-md-6 col-lg-12">
          @php
            $ptd_new = $invoice->histories->sum('pivot.amount');
          @endphp
          @switch($invoice->currentStatus()->name)
            @case('Draft')
              @include('_particles.inflows-cta.progress-billing-draft', [
                'invoice' => $invoice,
                'cipher' => $cipher,
              ])
              @break
            @case('Sent to client')
              @if($invoice->hasFormFile())
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <form action="{{ route('portal.collection-histories.store', $cipher) }}" method="POST">
                      @csrf
                      <div class="d-grid gap-2">
                        <a data-bs-toggle="modal" data-bs-target="#history-add"
                          href="#" class="btn btn-primary store-record"
                          data-ptd="{{ $ptd_new }}">
                            <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a>
                      </div>
                    </form>
                  </div>
                </div>
              @else
                @include('_partials.forms.file-upload', [
                  'url' => route('portal.progress-billing-invoices.upload', $cipher),
                  'entity' => 'Progress Billing Invoice'
                ])
              @endif
              @break
            @case('Partially collected')
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <form action="{{ route('portal.collection-histories.store', $cipher) }}" method="POST">
                    @csrf
                    <div class="d-grid gap-2">
                      <a data-bs-toggle="modal" data-bs-target="#history-add"
                        href="#" class="btn btn-primary store-record"
                        data-ptd="{{ $ptd_new }}">
                          <i class="ti ti-file-plus icon"></i>
                        Add Collection History
                      </a>
                    </div>
                  </form>
                </div>
              </div>
              @break
            @case('Fully collected')
              @if($invoice->tax_code_id)
                @include('_partials.forms.file-upload', [
                    'url' => route('portal.progress-billing-invoices.uploadCert', $cipher),
                    'entity' => 'Tax Certificate'
                  ])
              @else
              @endif
              @break
            @default
            @break
          @endswitch
        </div>
        @if ($project)
          @foreach ($project?->invoices as $invoicex)
          @endforeach
          @php
            $totalPercent = $project->terms->filter(function($term) {
              return $term->invoice()->exists();
            })->sum('percentage');
          @endphp
        @endif
        @if(isset($totalPercent) && $totalPercent != 100)
          @if($invoicex->currentStatus()->name != 'Draft')
          <div class="col-md-6 col-lg-12">
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <a href="{{ route('portal.progress-billing-invoices.createDuplicate', $cipher) }}" class="btn btn-primary">
                  Create Progress billing
                </a>
                <p class="text-muted form-text">
                  Create here another invoice for the next phase of the progress billing
                </p>
              </div>
            </div>
          </div>
          @endif
        @endif

        <div class="col-md-6 col-lg-12">
          @include('_partials.multiple-uploads', [
            'folder' => 'Inflows',
            'model' => $invoice
          ])

          @can('print progress-billing-invoices')
            @include('_particles.print-doc')
          @endcan
          @include('_partials.displays.collection-log', ['histories' => $invoice->histories])
          @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Progress Billing Invoice'])
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('offcanvas')
@include('_partials.offcanvas.collection-form', [
  'module' => 'progress-billing-invoices'
])
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.amount-masking-js')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
<script>
  $(document).on('change','#termSelect', function(){
    var term = $(this).val();
    var project_amount = {{ $invoice->project?->amount }};
    var value = project_amount * term /100;

    $('#subtotal').val(value);
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.collection-histories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('POST');

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

@endsection
