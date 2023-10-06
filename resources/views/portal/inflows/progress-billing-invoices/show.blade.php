@extends('_layouts.portal')

@section('title', 'View Progress Billing Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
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
                <p id="form-control-no" class="subtitle mb-2"><strong>PBI#{{ $invoice->code }}</strong></p>
                <div class="mb-2">
                  <span class="me-1">Date Issued:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->inv_date)) }}</span>
                </div>
                <div class="mb-2">
                  <span class="me-1">Date Due:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                </div>

            {{-- Added Project field in Sales Order --}}
                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold">{{ $invoice->project->name }}</span>
                </div>
                {{-- <div class="mb-2">
                  <span class="me-1">Status:</span>
                  <span class="fw-semibold">{{ $order->currentStatus()->name }}</span>
                </div> --}}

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
                    <th class="dtheader text-end">PROJECT CONTRACT AMOUNT</th>
                    <th class="text-center dtheader">Percentage</th>
                    {{-- <th class="text-center">Unit Price</th> --}}
                    <th class="text-end dtheader">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($invoice->invoiceItems as $invi)
                    <tr>
                      <td>{{ $invi->item }}</td>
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
                      <td class="text-end">
                        {{ monefy($invoice->project->amount) }}
                      </td>
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td class="text-center">
                          <div class="main-item">{{ $invi->qty }} {{ $invi->unit_type }}</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                      @else
                        <td class="text-center">{{ $invi->qty }}%</td>
                      @endif
                      {{-- <td class="text-center">{{ monefy($invi->unit_cost) }}</td> --}}
                      <td class="text-end">{{ monefy($invi->subtotal) }}</td>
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
              </div>

              <div id="total-breakdown" class="ms-auto pt-4 px-2">
                <table id="breakdowns" class="table text-end ps-5 mb-5">
                  <tbody>
                    <tr>
                      <td>Total Amount:</td>
                      <td>{{ monefy($invoice->total) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Sales:</td>
                      <td>{{ monefy($invoice->vatable) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Zero-Rated:</td>
                      <td>{{ monefy($invoice->vatz) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Exempt:</td>
                      <td>{{ monefy($invoice->vatx) }}</td>
                    </tr>
                    <tr>
                      <td>Subtotal Sales:</td>
                      <td>{{ monefy($invoice->subtotal_sales) }}</td>
                    </tr>
                    <tr>
                      <td>VAT:</td>
                      <td>{{ monefy($invoice->vat) }}</td>
                    </tr>
                    <tr id="total-1">
                      <td>Total Amount Due for Non withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total) }}</td>
                    </tr>
                    <tr>
                      @if($invoice->tax_code_id)
                      <td id="less-withholding-title">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $invoice->taxCode->atc_entry }}):</td>
                      @endif
                      <td>@if($invoice->tax_code_id){{ monefy($invoice->ewt) }}@endif</td>
                    </tr>
                    @if($invoice->tax_code_id)
                    <tr id="total-2">
                      <td>Total Amount Due For Withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total_lewt) }}</td>
                    </tr>
                    @endif
                    <tr><td class="pt-5"></td></tr>
                    <tr>
                      <td>Total Project Amount</td>
                      <td>{{ monefy($invoice->project->amount) }}</td>
                    </tr>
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
                    <tr>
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
                    </tr>

                    <hr>
                    <tr>
                      <td>Paid to Date:</td>
                      <td>{{ monefy($invoice->ptd ?? 0) }}</td>
                    </tr>
                    <tr>
                      <td>To Be Paid:</td>
                      <td>{{ monefy($invoice->balance ?? 0) }}</td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
          </section>
          @include('_partials.signatories.show-page', ['entry' => $invoice])
        </div>
      </div>
      @include('_partials.displays.private-notes')
    </div>

    <div class="col-md-12 col-lg-3">
      <div class="row">
        <div class="col-md-6 col-lg-12">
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
                        <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                          href="#" class="btn btn-primary store-record">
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
                      <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                        href="#" class="btn btn-primary store-record">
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
                    'url' => route('portal.sales-invoices.uploadCert', $cipher),
                    'entity' => 'Tax Certificate'
                  ])
              @else
              @endif
              @break
            @default
            @break
          @endswitch
        </div>

        @foreach ($project->invoices as $invoice)
          @foreach ($invoice->invoiceItems as $item)
            @php
              $sum = $item->sum('qty');
            @endphp
          @endforeach
        @endforeach
        @if($sum != 100)
          @if($invoice->currentStatus()->name != 'Draft')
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

          {{-- @if($invoice->currentStatus()->name != 'Draft') --}}
            @include('_particles.print-doc')
          {{-- @endif --}}

          @include('_partials.displays.collection-log', ['histories' => $invoice->histories])
          @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Progress Billing Invoice'])
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="history-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-file-plus me-1"></i><span id="form-title">Add Collection History</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <input type="hidden" name="cipher" value="{{ $cipher }}">
        <input type="hidden" name="inv_type" value="progress-billing-invoices">
        <div class="mb-3">
          <label for="form-label required">Date</label>
          <input type="date" class="form-control
            @error('date') is-invalid @enderror" name="date" value="{{ date("m/d/Y") }}" required>
          @include('_partials.validation', [
            'invalid' => 'enter start date'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Amount</label>
          <input type="number" step="0.01" id="amount" class="form-control" name="amount" placeholder="Amount" required>
          @include('_partials.validation', [
            'invalid' => 'enter amount'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Reference ID</label>
          <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
          @include('_partials.validation', [
            'invalid' => 'enter reference'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Remarks</label>
           <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
           @include('_partials.validation', [
            'invalid' => 'write remarks..'
          ])
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
<script>
  $(document).on('change','#termSelect', function(){
    var term = $(this).val();
    var project_amount = {{ $invoice->project->amount }};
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
    offcanvas.find('input[name=_method]').val('POST');``

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
@endsection
