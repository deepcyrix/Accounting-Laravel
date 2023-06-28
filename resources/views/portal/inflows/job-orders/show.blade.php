@extends('_layouts.portal')

@section('title', 'Job Order Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/sales-order.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<style type="text/css">
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  /*input{}*/
  input {
    height:40px;
    /*padding: 0;*/
    margin-bottom: 2px;
    /*outline: 0;*/
    border-width: 1px;
    border-color: gray;
  }
  input:focus {
    border-color: #1ea1f1;
    border-width: 1px;
  }
  /*input {height:30px;border:0;outline:0;}
  input:focus {outline:none!important;}*/
  textarea {
    width: 314px;
    height: 100px;
  }
  .trlabel {
    text-align: left;
    font-weight: 800;
    font-size: 16px;
  }
  .trstrong {
    text-align: left;
    font-weight: 500;
    font-size: 15px;
  }
  .trline {
    text-align: left;
    font-weight: 500;
    font-size: 16px;
  }
  .trnorm {
    line-height: -10px;
    font-weight: 400;
  }
  .trhead {
    text-align: center;
    font-weight: 600;
    font-size: 16px;
  }
  .cb-custom{
    width: 18px !important;
    height: 18px !important;
    background-size: 18px !important;
    border-width: 4px !important;
    border-radius: 0px !important;
  }
  .no-bb{
    border-bottom-width:0px !important;;
  }
  thead{
    background-color:rgba(32, 107, 196, 0.05) !important;
  }
  .card-body + .card-body{
    border: none;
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
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $so])
          </div>
        </div>
        <!-- /statuses -->
        <div id="salesorder-doc" class="doc-preview card border-0 mb-3">
          <div id="form-printable" class="card-body">

            <section id="company-header">
              <div class="row mb-0">
                <div id="company-identity" class="col-xs-6 d-flex align-items-center my-2 pe-5">

                  {{-- !! Note !! If there is logo set up in Invoice Settings, show this --}}
                  <img id="print-logo" class="client-logo" src="{{ getPrimeFile($org->logo) }}">

                  {{-- If there is no image set up in Invoice Settings, set this as default: --}}
                  {{-- <span id="company-name">DeepOffice, Inc.</span> --}}


                </div>
                <div id="company-info" class="col-xs-6 my-2">
                  <div>TIN: <strong>010-088-875</strong></div>
                  <div>https://deepofficegroup.com</div>
                  <div>cfo@deepofficegroup.com</div>
                  <div>+632 683 7565</div>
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
                  <p class="fw-bold fs-3 mb-1 subtitle">Customer:</p>

                  {{-- Kindly take note and apply Customer Details grouping: customer address, customer TIN, customer email, customer contact# thank you so much!! :DD --}}
                  <p id="customer-name" class="fw-bold mb-1">{{ $so->customer ? ucwords($so->customer->entry) : '-' }}</p>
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
                  <span class="fw-bold form-title">JOB ORDER</span>
                  <p id="form-control-no" class="subtitle mb-2"><strong>JO#{{ $so->code }}</strong></p>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">{{ date('Y-m-d', strtotime($so->date)) }}</span>
                  </div>

              {{-- Added Project field in Sales Order --}}
                  <div class="mb-2">
                    <span class="me-1">Project:</span>
                    <span class="fw-semibold">New Era University</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Status:</span>
                    <span class="fw-semibold">{{ $so->currentStatus()->name }}</span>
                  </div>

                </div>
              </div>
            </section>

            @if($so->salesOrderItems()->count() > 0)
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
                    @foreach($so->salesOrderItems as $soi)
                    <tr>
                      <td>{{ $soi->item }}</td>
                      <td>{{ $soi->description ?? '-' }}</td>
                      <td class="text-center">{{ $soi->qty }} {{ $soi->unit_type }}</td>
                      <td class="text-center">{{ monefy($soi->unit_cost) }}</td>
                      <td class="text-end">{{ monefy($soi->amount) }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </section>
            @endif

            <section id="payment-info">
              <div class="d-flex justify-content-between">
                {{-- <div id="doc-notes" class="mt-5 ps-3 pe-4">
                  <p>
                   // Insert notes here is applicable
                  </p>
                </div> --}}
                <div id="total-breakdown" class="ms-auto pt-4 px-2">
                  <table id="breakdowns" class="ms-auto text-end ps-5 mb-5">
                    <tbody>
                      <tr id="total-1">
                        <td>Total Amount:</td> 
                        <td>{{ monefy($so->amount) }}</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
          </div>
        </div>
      </div>

      <div class="col-md-12 col-lg-3">
        <div class="row">
          <div class="col-md-6 col-lg-12">
            @switch($so->currentStatus()->name)
              @case('Draft')
                @include('_particles.inflows-cta.jo-draft', [
                  'so' => $so,
                  'side' => 'portal',
                  'cipher' => $cipher,
                ])
                @break
              @case('Sent to client')
                @if($so->hasFormFile())
                  <div class="card border-0 mb-3">
                    <div class="card-body row m-1">
                      <form id="approve-entry-form" action="{{ route('portal.job-orders.approve', $cipher) }}" method="POST">
                        @csrf
                        <div class="d-grid gap-2">
                          <button type="submit" id="approve-entry-btn" class="btn btn-outline-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved by Client</button>
                        </div>
                      </form>
                    </div>
                  </div>
                @else
                  @include('_particles.upload-file', [
                    'url' => route('portal.job-orders.upload', $cipher),
                    'entity' => 'Job Order'
                  ])
                @endif
                @break
              @case('Approved by client')
                @include('_particles.create-invoice', [
                  'url' => route('portal.service-invoices.create'),
                  'entity' => 'Service Invoice',
                  'cipher' => $cipher
                ])
                @break
              @case('With service invoice')
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <form id="fulfill-entry-form" action="{{ route('portal.job-orders.fulfill', $cipher) }}" method="POST">
                      @csrf
                      <div class="d-grid gap-2">
                        <button type="submit" id="fulfill-entry-btn" class="btn btn-outline-success mb-1"><i class="ti ti-file-like icon"></i>Mark as served</button>
                      </div>
                    </form>
                  </div>
                </div>
                @break
              @default
              @break
            @endswitch
          </div>
      
          @if($so->invoice)
          <div class="col-md-6 col-lg-12">
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="col-12">
                  <div class="fs-3">Related Service Invoice No.:</div>
                  <div class="fs-3"><a id="related-inv-link" href="{{ route(userSide(). '.sales-invoices.show', vaultin($so->invoice->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $so->invoice->code }}</a><br>
                    < {{ $so->invoice->customer ? $so->invoice->customer->entry : '-' }} >: {{ monefy($so->invoice->balance) }}
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif

          <div class="col-md-6 col-lg-12">
            @if($so->currentStatus()->name != 'Draft')
              @include('_particles.print-doc')
            @endif
          </div>

          <div class="col-md-6 col-lg-12">     
            @if($so->currentStatus()->name == 'done')
              <x-cardBorder.done url="{{ route('portal.job-orders.submit', vaultin($so->code)) }}"
                message="Attach File">
              </x-cardBorder.done>
            @endif
            
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="d-grid gap-2">
                  <div class="mt-1">
                    <div class="form-label">List of Files</div>
                  </div>
                  <span class="text-center">
                    @if($so->hasFormFile())
                      <a href="{{ route('portal.media-files.retrieve', $so->uuidx) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
                    @endif
                    <hr>
                    <div class="form-label">Supporting Files</div>
                    @foreach($so->attachments as $file)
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

            <div class="card border-0 mb-3">
              <div class="card-body row">
                <div class="col">
                  <div class="form-label">Multiple Upload</div>
                  <a href="{{ route('core.media-files.index', ['folder'=>'Inflows','model'=> class_basename($so),'id' => vaultin($so->code)]) }}" 
                    class="btn btn-primary">Upload</a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-12">
            <!--Start of Activity Log -->
            <h3>Document Activity</h3>
            <div class="card" style="max-height: 35rem">
              <div class="card-body card-body-scrollable card-body-scrollable-shadow">
                @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Job Order'])
              </div>
            </div>
            <!--End of Activity Log -->
          </div>

        </div> 
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection