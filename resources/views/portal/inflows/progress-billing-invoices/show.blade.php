@extends('_layouts.portal')

@section('title', 'View Progress Billing Invoice')

@section('vendor-styles')
@endsection 

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    {{-- <div class="col-md-12 col-lg-9 mb-3">
      @include('portal.inflows._partials.inv-steps', ['invoice' => $invoice])
    </div> --}}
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
          <section id="company-header">
            <div class="row mb-0">
              <div id="company-identity" class="col-xs-6 d-flex align-items-center my-2 pe-5">

                {{-- !! Note !! If there is logo set up in Invoice Settings, show this --}}
                <img id="print-logo" class="client-logo" src="{{ getPrimeFile($organization->logo) }}">

                {{-- If there is no image set up in Invoice Settings, set this as default: --}}
                {{-- <span id="company-name">DeepOffice, Inc.</span> --}}


              </div>
              <div id="company-info" class="col-xs-6 my-2">
                <div>TIN: <strong>{{ $organization->profile? $organization->profile->tin:'' }}</strong></div>
                <div>{{ $organization->profile? $organization->profile->website:'' }}</div>
                <div>{{ $organization->profile? $organization->profile->email:'' }}</div>
                <div>{{ $organization->profile? $organization->profile->telephone:'' }}</div>
              </div>
              <div id="company-address" class="col-xs-6 my-2">
                <div>7th Flr 8 Rockwell, Hidalgo Drive, Rockwell Center</div>
                <div>Makati, Metro Manila 1210</div>
                <div>Philippines</div>
              </div>
            </div>
          </section>

          <hr class="mt-2">

          <section id="doc-header">
            <div class="d-flex justify-content-between">
              <div class="invoice-to px-4">
                <p class="fw-bold fs-3 mb-1 subtitle">Invoice To:</p>

                {{-- Kindly take note and apply Customer Details grouping: customer address, customer TIN, customer email, customer contact# thank you so much!! :DD --}}
                <p id="customer-name" class="fw-bold mb-1">Thomas Shelby</p>
                <div class="mb-1">
                  <span class="me-1">Address:</span>
                  <span id="customer-address1"  class="fw-semibold">Shelby Company Limited</span>
                  <div id="customer-address2" class="fw-semibold" style="">Small Heath, B10 0HF, UK</div>
                </div>
                <div class="mb-1">
                   <span class="me-1">TIN:</span>
                   <span id="customer-tin">718-986-606</span>
                </div>
                <div class="mb-1">
                   <span class="me-1">Email:</span>
                   <span id="customer-email">peakyFBlinders@gmail.com</span>
                </div>
                <div class="mb-1">
                   <span class="me-1">Contact:</span>
                   <span id="customer-contact">0929-123-3456</span>
                </div>
              </div>
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title-pbi">PROGRESS BILLING <br> INVOICE</span>
                <p id="form-control-no" class="subtitle mb-2"><strong>PBI#{{ $invoice->code }}</strong></p>
                <div class="mb-1">
                  <span class="me-1">Date Issued:</span>
                  <span class="fw-semibold">{{ date('Y/m/d', strtotime($invoice->inv_date)) }}</span>
                </div>
                <div class="mb-1">
                  <span class="me-1">Date Due:</span>
                  <span class="fw-semibold">{{ date('Y/m/d', strtotime($invoice->due_date)) }}</span>
                </div>
                <div class="mb-1">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold">{{ $invoice->project->name }}</span>
                </div>
                {{-- <div class="mb-2">
                  <span class="me-1">Status:</span>
                  <span class="fw-semibold">{{ $so->currentStatus()->name }}</span>
                </div> --}}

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
                    <th class="text-center">Unit Price</th>
                    <th class="text-center">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($invoice->invoiceItems as $invi)
                    <tr>
                      <td>{{ $invi->item }}</td>
                      <td>{{ $invi->description }}</td>
                      <td class="text-center">{{ numerify($invi->qty) }}</td>
                      <td class="text-center">{{ monefy($invi->unit_cost) }}</td>
                      <td class="text-end">{{ monefy($invi->subtotal) }}</td>
                      {{-- <td class="text-end">{{ $invi->vat_type }}</td> --}}
                    </tr>
                    {{-- {{ dd($invi->itemBreakdowns) }} --}}
                    @if($invi->itemBreakdowns()->count() > 0)
                      @foreach($invi->itemBreakdowns as $bd)
                      <tr>
                        <td></td>
                        <td class="pt-1 pb-0"><i>{{ $bd->description }}</i></td>
                        <td class="pt-1 pb-0 text-center"><i>{{ numerify($bd->qty) }}<i></td>
                        <td></td>
                        <td></td>
                      </tr>
                      @endforeach
                    @endif
                  @endforeach
                </tbody>
              </table>
            </div>
          </section>

          <section id="payment-info">
            <div class="d-flex justify-content-between">
              {{-- <div id="invoice-notes" class="mt-5 ps-3 pe-4">
                <p>
                  <strong>Payment Options:</strong>
                  <p>*Cash : deposit to Asian United Bank (AUB): SolarNRG Philippines Inc. - 059-01-000063-1 <br>
                  **Check : please make checks payable to SOLARNRG PHILIPPINES INC.</p>
                </p>
              </div> --}}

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
                      <td>Paid to Date:</td>
                      <td>{{ monefy($invoice->ptd ?? 0) }}</td>
                    </tr>
                    <tr>
                      <td>Balance:</td>
                      <td>{{ monefy($invoice->balance ?? 0) }}</td>
                    </tr>
                    <tr>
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
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>

          <section id="doc-footer" class="p-4">
            <span class="fw-semibold">Note:</span>
            <span>{{ $invoice->public_notes ?? '' }}
          </section>

        </div>
      </div>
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
                          href="#" class="btn btn-outline-primary store-record">
                            <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a>
                      </div>
                    </form>
                  </div>
                </div>
              @else
                @include('_particles.upload-file', [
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
                        href="#" class="btn btn-outline-primary store-record">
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
                @include('_particles.upload-file', [
                    'url' => route('deep.sales-invoices.uploadCert', $cipher),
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
        <div class="col-md-6 col-lg-12">
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="d-grid gap-2">
                <div class="mt-1">
                  <div class="form-label">List of Files</div>
                </div>
                <span class="text-center">
                    @if($invoice->hasFormFile())
                      <a href="{{ route('portal.media-files.retrieve', $invoice->uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
                    @endif
                    @if($invoice->hasEwtFile())
                      <br/>
                      <a href="{{ route('portal.media-files.retrieve', $invoice->ewt_uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded EWT File</a>
                    @endif
                  <hr>
                  <div class="form-label">Supporting Files</div>
                  @foreach($invoice->attachments as $file)
                    @if(strpos($file->remarks, 'Tax certificate') !== false)
                      @continue
                    @endif
                  @if($file->type == 'sf')
                    <a href="{{ route('portal.media-files.retrieve', $file->uuid) }}"
                      target="_blank"><i class="ti ti-external-link icon me-1"></i>View {{$file->name}}</a>
                      <br>
                  @endif
                  @endforeach
                  </span>
              </div>
            </div>
          </div>
        </div>

        @if($invoice->currentStatus()->name != 'Draft')
        <div class="col-md-6 col-lg-12">
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <div class="mt-1">
                    <div class="form-label">Multiple Upload</div>
                  </div>
                  <a href="{{ route('core.media-files.index', ['folder'=>'Inflows','model'=> class_basename($invoice),'id' => vaultin($invoice->code)]) }}"
                  class="btn btn-primary">Upload</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endif

        <div class="col-md-6 col-lg-12">
          @include('_particles.print-doc')
        </div>

        <div class="col-md-6 col-lg-12">
          <h3>Collection History</h3>
          <div class="card mb-3">
            <div class="card-body">
              @include('_partials.collection-log', ['histories' => $invoice->histories])
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <!--Start of Activity Log -->
          <h3>Document Activity</h3>
          <div class="card" style="max-height: 35rem">
            <div class="card-body card-body-scrollable card-body-scrollable-shadow">
              @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Progress Billing Invoice'])
            </div>
          </div>
          <!--End of Activity Log -->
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
          @include('_particles.validation', [
            'invalid' => 'enter start date'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Amount</label>
          <input type="number" step="0.1" id="amount" class="form-control" name="amount" placeholder="Amount" required>
          @include('_particles.validation', [
            'invalid' => 'enter amount'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Reference ID</label>
          <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
          @include('_particles.validation', [
            'invalid' => 'enter reference'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Remarks</label>
           <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
           @include('_particles.validation', [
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
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.collection-histories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');``

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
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
      title: '{{ 'Progress Billing Invoice '.$organization->code .' '.$organization->name }}',
    });
  }
</script>
@endsection
