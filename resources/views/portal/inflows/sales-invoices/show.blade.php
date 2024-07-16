@extends('_layouts.portal')

@section('title', 'View Sales Invoice')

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
      <div id="salesinvoice-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_partials.displays.org-info', ['organization' => $organization])
          <section id="doc-header">
            <div class="d-flex justify-content-between">
              @include('_partials.displays.customer-info', ['customer' => $invoice->customer])
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title">SALES INVOICE</span>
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

                @if($invoice->project)
                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold">{{ $invoice->project?->name }}</span>
                </div>
                @endif

              </div>
            </div>
          </section>

          <section id="doc-items" class="pt-4">
            <div class="table-responsive px-2">
              <table id="doc-items-list" class="table border-top">
                <thead>
                  <tr>
                    <th>Item</th>
                    <th>Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Amount</th>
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
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td class="text-center">
                          <div class="main-item">{{ remDec($invi->qty) }}</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                      @else
                        <td class="text-center">{{ remDec($invi->qty) }}</td>
                      @endif
                      <td class="text-end">{{ monefy($invi->unit_cost, getDocSymbol($invi)) }}</td>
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
                      <td>{{ monefy( $invoice->subtotal - $invoice->discount, getDocSymbol($invoice)) }}</td>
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
                      <td>{{ monefy($invoice->subtotal_sales, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>VAT:</td>
                      <td>{{ monefy($invoice->vat, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr id="total-1">
                      <td>Total Amount Due for Non withholding <br />Tax Agent:</td>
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
                    <tr>
                        <td>Paid to Date:</td>
                      <td>{{ monefy($invoice->ptd ?? 0, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>Balance:</td>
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
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <form action="" method="POST">
                {{-- @csrf --}}
                <div class="d-grid gap-2">
                  <a href="#" class="btn" data-bs-toggle="modal" data-bs-target="#modal-large">
                   Send to Client
                  </a>
                  <a href="#" class="btn" data-bs-toggle="modal" data-bs-target="#modal-large">
                   Resend Email
                  </a>
                  <a href="#history-add" data-ptd="" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#history-add">
                    <i class="ti ti-file-plus icon"></i>
                    Add Collection History
                  </a>

                </div>
              </form>
            </div>
          </div>
          @php
            $ptd_new = $invoice->histories->sum('pivot.amount');
          @endphp
          @switch($invoice->currentStatus()->name)
            @case('Draft')
              @include('_particles.inflows-cta.sales-draft', [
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
                        <!-- <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                          href="#" class="btn btn-primary store-record"
                          data-ptd="{{ $ptd_new }}">
                            <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a> -->
                        <a href="#history-add" data-ptd="{{ $ptd_new }}" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#history-add">
                          <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a>
                      </div>
                    </form>
                  </div>
                </div>
              @else
                @include('_partials.forms.file-upload', [
                  'url' => route('portal.sales-invoices.upload', $cipher),
                  'entity' => 'Sales Invoice'
                ])
              @endif
              @break
            @case('Partially collected')
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <form action="{{ route('portal.collection-histories.store', $cipher) }}" method="POST">
                    @csrf
                    <div class="d-grid gap-2">
                      <!-- <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                        href="#" class="btn btn-primary store-record"
                        data-ptd="{{ $ptd_new }}">
                          <i class="ti ti-file-plus icon"></i>
                        Add Collection History
                      </a> -->
                      <a href="#history-add" data-ptd="{{ $ptd_new }}" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#history-add">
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

        {{-- add cta that will send to customer's email, add email to customer primecc structure --}}
        @if($invoice->sales_order_id)
        <div class="col-md-6 col-lg-12">
          @include('_particles.related-order', [
            'url' => route('portal.sales-orders.show', encrypt($invoice->salesOrder->code)),
            'order' => $invoice->salesOrder
          ])
        </div>
        @endif

        <div class="col-md-6 col-lg-12">
        @include('_partials.multiple-uploads', [
          'folder' => 'Inflows',
          'model' => $invoice
        ])

        @can('print sales-invoices')
          @include('_particles.print-doc')
        @endcan
        @include('_partials.displays.collection-log', ['histories' => $invoice->histories])
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Sales Invoice'])
      </div>
    </div>
  </div>
  </div>
</div>
@endsection

@section('offcanvas')
@include('_partials.offcanvas.collection-form', [
  'module' => 'sales-invoices'
])
@endsection

@section('modals')
 <div class="modal modal-blur fade" id="modal-large" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Send to Client</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="form-group mb-3 row">
              <label class="form-label col-1 col-form-label required">To:</label>
              <div class="col">
                <input type="email" class="form-control" aria-describedby="emailHelp" placeholder="Recipient email">
                {{-- <small class="form-hint">We'll never share your email with anyone else.</small> --}}
              </div>
            </div>
            <div class="form-group mb-3 row">
              <label class="form-label col-1 col-form-label">Cc:</label>
              <div class="col">
                <input type="email" class="form-control" placeholder="Enter email">
              </div>
            </div>
            <div class="form-group mb-3 row">
              <label class="form-label col-1 col-form-label">Bcc:</label>
              <div class="col">
                <input type="email" class="form-control" placeholder="Enter email">
              </div>
            </div>
            <div class="form-group mb-4 row">
              <label class="form-label col-1 col-form-label">Subject:</label>
              <div class="col">
                <input type="text" class="form-control" aria-describedby="recipient" placeholder="Email Subject">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Added Content <span class="form-label-description">56/100</span></label>
              <textarea class="form-control" name="example-textarea-input" rows="6" placeholder="Content..">Oh! Come and see the violence inherent in the system! Help, help, I'm being repressed! We shall say 'Ni' again to you, if you do not appease us. I'm not a witch. I'm not a witch. Camelot!</textarea>
            </div>
            {{-- <div class="form-group row">
              <label class="form-label col-3 col-form-label pt-0">Checkboxes</label>
              <div class="col">
                <label class="form-check">
                  <input class="form-check-input" type="checkbox" checked="">
                  <span class="form-check-label">Option 1</span>
                </label>
                <label class="form-check">
                  <input class="form-check-input" type="checkbox">
                  <span class="form-check-label">Option 2</span>
                </label>
                <label class="form-check">
                  <input class="form-check-input" type="checkbox" disabled="">
                  <span class="form-check-label">Option 3</span>
                </label>
              </div>
            </div> --}}
            {{-- <div class="form-footer">
              <button type="submit" class="btn btn-primary">Submit</button>
            </div> --}}
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn me-auto" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Send to Email</button>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.amount-masking-js')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.collection-histories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('POST');``

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
@include('_partials.validation-js')

@endsection
