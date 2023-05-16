@extends('_layouts.portal')

@section('title', 'View Progress Billing Invoice')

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
      {{-- @include('portal.inflows._partials.inv-steps', ['invoice' => $invoice]) --}}
    </div>
    <div class="col-9">
      <!-- statuses -->
      <div class="row m-0 p-0">
        <div class="col-12 text-center">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $invoice])
        </div>
      </div>
      <!-- /statuses -->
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
                    <div>https://portalofficegroup.com</div>
                    <div>p.esquivel@portalofficegroup.com</div>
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
              <span class="fw-bold" style="font-size: 2.2rem">PROGRESS BILLING INVOICE</span>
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
                <th class="text-end">Amount</th>
                <th class="text-end">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($invoice->invoiceItems as $invi)
                <tr>
                  <td>{{ $invi->item }}</td>
                  <td>{{ $invi->description }}</td>
                  <td class="text-center">{{ numerify($invi->qty) }}</td>
                  <td class="text-end">{{ monefy($invi->unit_cost) }}</td>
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
        <div id="invoice-breakdown" class="d-flex pt-4 px-4">
          <div class="align-items-stretch pt-4 ps-4 me-auto">
            {{-- <p class="mb-2">
              <span class="me-1 fw-semibold">Salesperson:</span>
              <span>Alfie Solomons</span>
            </p>
            <span>Thanks for your business</span> --}}
          </div>
          <div class="pe-5 text-end" style="font-weight:500">
            <p class="mb-2">Total Amount</p>
            <p class="mb-2">VAT Sales</p>
            <p class="mb-2">VAT Zero Rated</p>
            <p class="mb-2">VAT Exempt</p>
            <p class="mb-2">Subtotal Sales</p>
            <p class="mb-2">VAT</p>
          </div>
          <div class="px-2 text-end">
            <p class="fw-semibold mb-2">{{ monefy($invoice->total) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vatable) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vatz) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vatx) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->subtotal_sales) }}</p>
            <p class="fw-semibold mb-2">{{ monefy($invoice->vat) }}</p>
          </div>
        </div>
        <div id="invoice-total" class="d-flex px-4">
          <div id="invoice-total" class="ms-auto px-2 py-1 fw-bold" style="background:rgba(32, 107, 196, 0.05) !important;font-size:0.9rem">
            <div class="d-flex">
              <div class="ps-2 pe-2 text-end">                 
                <p class="mb-0">Total Amount Due for Non withholding Tax Agent:</p>
              </div>
              <div class="text-end">
                <p class="fw-semibold mb-0"><span>{{ monefy($invoice->total) }}</span></p>
              </div>
            </div>
          </div>
        </div>
        <div id="invoice-breakdown" class="d-flex pt-2 px-4">
          <div class="align-items-stretch pt-4 ps-4 me-auto">
          </div>
          @if($invoice->tax_code_id)
          <div class="pe-5 text-end" style="font-weight:500">
            <p class="mb-2">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $invoice->taxCode->atc_entry }}</strong>)</p>
          </div>
          @endif
          @if($invoice->tax_code_id)
          <div class="px-2 text-end">
            <p class="fw-semibold mb-2">{{ monefy($invoice->ewt) }}</p>
          </div>
          @endif
        </div>
        @if($invoice->tax_code_id)
        <div id="invoice-total" class="d-flex px-4">
          <div id="invoice-total" class="border-top ms-auto px-2 py-1 fw-bold" style="background:rgba(32, 107, 196, 0.05) !important;font-size:0.9rem">
            <div class="d-flex">
              <div class="ps-2 pe-2 text-end">                 
                <p class="mb-0">Total Amount Due For Withholding Tax Agent:</p>
              </div>
              <div class="text-end">
                <p class="fw-semibold mb-0"><span>{{ monefy($invoice->total_lewt) }}</span></p>
              </div>
            </div>
          </div>
        </div>
        @endif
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
        <div id="invoice-balance" class="d-flex pt-2 px-4">
          <div class="border-top ms-auto pe-5 text-end" style="font-weight:500">
            @if($invoice->downpayments->count() > 0)
              @foreach($invoice->downpayments as $dp)
                <p class="mb-2">{{ $dp->description.': '.$dp->amt_percentage }}%</p>
              @endforeach
            @endif
          </div>
          <div class="border-top px-2 text-end">
            @if($invoice->downpayments->count() > 0)
              @foreach($invoice->downpayments as $dp)
                <p class="fw-semibold mb-2">{{ monefy($dp->amount ?? 0) }}</p>
              @endforeach
            @endif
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
          @include('_particles.upload-file', [
              'url' => route('portal.progress-billing-invoices.uploadCert', $cipher),
              'entity' => 'Tax Certificate'
            ])
          @break
        @default
          @break
      @endswitch

      {{-- add cta that will send to customer's email, add email to customer primecc structure --}}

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
              <div class="form-label">Supporting Files Files</div>
              @foreach($invoice->attachments as $file)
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
      

      @if($invoice->currentStatus()->name != 'Draft')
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
      @endif

      @include('_particles.print-doc')

      <h3>Collection History</h3>
      <div class="card">
        <div class="card-body">
          @include('_partials.collection-log', ['histories' => $invoice->histories])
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