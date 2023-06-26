@extends('_layouts.portal')

@section('title', 'Sales Order Details')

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
      <div class="col-md-12 col-xl-9 mb-3">
        <!-- statuses -->
        <div class="row">
          <div class="col-12 text-center px-2">
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $so])
          </div>
        </div>
        <!-- /statuses -->
        <div id="salesorder-preview" class="card border-0 mb-3">
          <div class="card-body" id="form-printable">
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

            <section id="invoice-header">
              <div class="d-flex justify-content-between">
                <div class="invoice-to px-4">
                  <p class="fw-bold fs-3 mb-1 subtitle">Customer:</p>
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
                  <span class="fw-bold form-title">SALES ORDER</span>
                  <p id="form-control-no" class="subtitle mb-2"><strong>SO#{{ $so->code }}</strong></p>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">{{ date('Y-m-d', strtotime($so->date)) }}</span>
                  </div>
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
          </div>
          <div class="card-body p-3">
            {{-- <div class="row mb-3">
              <div id="invoice-header">
                <div class="invoice-to px-4" style="float:left">
                  <p class="fw-bold fs-3 mb-1">Customer:</p>
                  <p class="mb-1">{{ $so->customer ? ucwords($so->customer->entry) : '-' }}</p>
                </div>
                <div class="invoice-info px-4" style="float:right">
                  <span class="fw-bold" style="font-size: 2rem">SALES ORDER</span>
                  <div class="mb-2">
                    <span class="me-1">SO#{{ $so->code }}</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Date:</span>
                    <span class="fw-semibold"> {{ date('Y-m-d', strtotime($so->date)) }}</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Status:</span>
                    <span class="fw-semibold">{{ $so->currentStatus()->name }}</span>
                  </div>
                </div>
              </div>
              <div class="col-1"></div>
            </div> --}}
            @if($so->salesOrderItems()->count() > 0)
            <div id="liquidation-formx">
             {{--  <div class="row mt-3">
                <div class="col-3">
                </div>
                <div class="col-6 text-center">
                  <h2 style="fw-bold">SALES ORDER ITEMS</h2>
                </div>
                <div class="col-3">
                </div>
              </div> --}}
              <section id="invoice-items" class="pt-4">
                <div class="table-responsive px-2">
                  <table id="invoice-items-list" class="table border-top">
                    <thead{{--  class="bg-primary-lt" --}}>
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
                      {{-- <tr>
                        <td class="fw-bold">12960</td>
                        <td>
                          <div class="main-item fw-bold">12.96kWp Solar Grid-tied System</div>
                          <div class="sub-item">Jinko Solar 530-540Wp</div>
                          <div class="sub-item">Growatt 5000X</div>
                          <div class="sub-item">Mounting System Clenergy</div>
                          <div class="sub-item">Online Monitoring</div>
                          <div class="sub-item">DC & AC Components</div>
                          <div class="sub-item">Design, Engineering, Installation</div>
                          <div class="sub-item">Rapid Shutdown Components</div>
                        </td>
                        <td class="text-center">
                          <div class="main-item">1</div>
                          <div class="sub-item">24</div>
                          <div class="sub-item">2</div>
                          <div class="sub-item">LOT</div>
                          <div class="sub-item">LOT</div>
                          <div class="sub-item">LOT</div>
                          <div class="sub-item">LOT</div>
                          <div class="sub-item">LOT</div>
                        </td>
                        <td class="text-center">₱600,000</td>
                        <td class="text-end">₱600,000</td>
                      </tr> --}}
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
                    <table id="breakdowns" class="ms-auto text-end ps-5 mb-5"{{--  style="table-layout: auto; width: auto;" --}}>
                      <tbody>
                        
                        <tr id="total-1">
                          <td>Total Amount:</td> 
                          <td>{{ monefy($so->amount) }}</td>
                        </tr>
                        
                      </tbody>
                    </table>
                  </div>
                </div>
              </section>
              <!--div class="row mb-3">
                <div class="col-12">
                  <div class="card-table table-responsive">
                    <table id="sales-order-items-list" class="table table-bordered table-vcenter">
                      <thead class="bg-primary-lt">
                        <tr>
                          {{-- <th>ID</th> --}}
                          <th>Item</th>
                          <th>Description</th>
                          <th>Quantity</th>
                          <th>Unit Cost</th>
                          <th class="text-end">Amount</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($so->salesOrderItems as $soi)
                        <tr>
                          <td>{{ $soi->item }}</td>
                          <td>{{ $soi->description ?? '-' }}</td>
                          <td>{{ $soi->qty }} {{ $soi->unit_type }}</td>
                          <td class="text-end">{{ monefy($soi->unit_cost) }}</td>
                          <td class="text-end">{{ monefy($soi->amount) }}</td>
                        </tr>
                        @endforeach
                      </tbody>
                      {{-- <tfoot>
                        <tr>
                          <td colspan="4" class="text-end">Total Amount:</td>
                          <td class="text-end"><span style="border-bottom-style: double;">{{ monefy($so->amount) }}</span></td>
                        </tr>
                      </tfoot> --}}
                    </table>
                    
                  </div>
                  
                </div>
                <div id="sales-orders-total" class="d-flex">
                  <div id="sales-orders-total" class=" border-top ms-auto px-2 py-1" style="background:rgba(32, 107, 196, 0.05); font-size:0.9rem">
                    <div class="d-flex">
                      <div class="ps-2 pe-2 text-end">                 
                        <p class="mb-0">Total Amount:</p>
                      </div>
                      <div class="text-end">
                        <p class="fw-semibold mb-0 underline"><span>{{ monefy($so->amount) }}</span></p>
                      </div>
                    </div>
                  </div>
                </div>
              </div-->
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="col-md-5 col-lg-3">
        @switch($so->currentStatus()->name)
          @case('Draft')
            @include('_particles.inflows-cta.so-draft', [
              'so' => $so,
              'cipher' => $cipher,
            ])
            @break
          @case('Sent to client')
            @if($so->hasFormFile())
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <form action="{{ route('portal.sales-orders.approve', $cipher) }}" method="POST">
                    @csrf
                    <div class="d-grid gap-2">
                      <button type="submit" id="approve-entry-btn" class="btn btn-outline-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved by Client</button>
                    </div>
                  </form>
                </div>
              </div>
            @else
              @include('_particles.upload-file', [
                'url' => route('portal.sales-orders.upload', $cipher),
                'entity' => 'Sales Order'
              ])
            @endif
            @break
          @case('Approved by client')
            @include('_particles.create-invoice', [
              'url' => route('portal.sales-invoices.create'),
              'entity' => 'Sales Invoice',
              'cipher' => $cipher
            ])
            @break
          @case('With sales invoice')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <form action="{{ route('portal.sales-orders.fulfill', $cipher) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" id="fulfill-entry-btn" class="btn btn-outline-success mb-1"><i class="ti ti-file-like icon"></i>Mark as fulfilled</button>
                  </div>
                </form>
              </div>
            </div>
            @break
          @default
            @break
        @endswitch

        @if($so->invoice)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="fs-3">Related Sales Invoice No.:</div>
                <div class="fs-3"><a id="related-inv-link" href="{{ route(userSide(). '.sales-invoices.show', vaultin($so->invoice->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $so->invoice->code }}</a><br>
                  < {{ $so->invoice->customer ? $so->invoice->customer->entry : '-' }} >: {{ monefy($so->invoice->balance) }}
                </div>
              </div>
            </div>
          </div>
        @endif

        @if($so->currentStatus()->name != 'Draft')
          @include('_particles.print-doc')
        @endif

        @if($so->currentStatus()->name == 'done')
          <x-cardBorder.done url="{{ route('portal.sales-orders.submit', vaultin($so->code)) }}"
            message="Attach File">
          </x-cardBorder.done>
        @endif
        <div class="card border-0 mb-3">
          <div class="card-body row">
            <div class="col">
              <div class="form-label">Multiple Upload</div>
              <a href="{{ route('core.media-files.index', ['folder'=>'Inflows','model'=> class_basename($so),'id' => vaultin($so->code)]) }}" 
                class="btn btn-primary">Upload</a>
            </div>
          </div>
        </div>

        <!--Start of Activity Log -->
        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Sales Order'])
          </div>
        </div>
        <!--End of Activity Log -->
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
@endsection

@section('page-scripts')
<script>
/* Ensures all the styles && scripts are loaded before enabling print */
  $(document).ready(function() {
    var printButton = $('#btn-print');
    var spinner = $('#spinner');

    printButton.on('click', function() {

      spinner.show();

      printButton.prop('disabled', true);

      setTimeout(function() {
        $("#form-printable").print({
          addGlobalStyles : true,
          stylesheet : null,
          rejectWindow : true,
          noPrintSelector : ".no-print",
          iframe : true,
          append : null,
          prepend : null,
        });

        spinner.hide();

        printButton.prop('disabled', false);
      }, 500); 
    });
  });
</script>

<script>
  /* For resizing company name if it overflows the given max-height */
  $(document).ready(function() {
    var fontSizeScreen = 25; 
    var fontSizePrint = 17; 

    adjustFontSize();

    function adjustFontSize() {
      var divHeight = $('#company-identity').height();
      var textHeight = $('#company-name').height();
      var currentFontSize = parseInt($('#company-name').css('font-size'));

      // Check if the text exceeds the div height
      if (textHeight > divHeight) {
        while (textHeight > divHeight && currentFontSize > fontSizePrint) {
          currentFontSize -= 0.5; // Reduce font size by 0.5 pixels at a time
          $('#company-name').css('font-size', currentFontSize + 'px');
          textHeight = $('#company-name').height();
        }
      } else if (currentFontSize < fontSizeScreen) {
        while (textHeight <= divHeight && currentFontSize < fontSizeScreen) {
          currentFontSize += 0.5; // Increase font size by 0.5 pixels at a time
          $('#company-name').css('font-size', currentFontSize + 'px');
          textHeight = $('#company-name').height();
        }
      } else if (textHeight <= divHeight && currentFontSize > fontSizeScreen) {
        $('#company-name').css('font-size', fontSizeScreen + 'px');
      }
    }
  });
</script>
@endsection