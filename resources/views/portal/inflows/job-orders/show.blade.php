@extends('_layouts.portal')

@section('title', 'Job Order Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/sales-order.css')}}">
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
  <div class="container-xl">
    <div class="row">
      <div class="col-lg-9">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $so])
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg" id="form-printable">
          <div class="show-print card-body">
            <div class="row">
              <div class="col-md-10 col-print-12">
                <div class="row">
                  <div class="col-md-12 col-lg-5 col-print-4 my-2">
                    <img class="print-logo" id="client_logo" src="{{ getPrimeFile($org->logo) }}">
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
          <div class="card-body p-3">
            <div class="row mb-3">
              <div id="invoice-header">
                <div class="invoice-to px-4" style="float:left">
                  <p class="fw-bold fs-3 mb-1">Customer:</p>
                  <p class="mb-1">{{ $so->customer ? ucwords($so->customer->entry) : '-' }}</p>
                </div>
                <div class="invoice-info px-4" style="float:right">
                  <span class="fw-bold" style="font-size: 2rem">JOB ORDER</span>
                  <div class="mb-2">
                    <span class="me-1">SO#{{ $so->code }}</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Date:</span>
                    <span class="fw-semibold"> {{ $so->date }}</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Status:</span>
                    <span class="fw-semibold">{{ $so->currentStatus()->name }}</span>
                  </div>
                </div>
              </div>
              {{-- <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table  class="table">
                    <tbody>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Customer:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <span class="ms-1">
                            {{ $so->customer->entry }}
                          </span>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Date:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <span class="ms-1">
                            {{ $so->date }}
                          </span>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Status:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <span class="ms-1">
                            {{ ucfirst($so->currentStatus()->name) }}
                          </span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div> --}}
              <div class="col-1"></div>
            </div>
            @if($so->salesOrderItems()->count() > 0)
            <div id="liquidation-formx">
              <div class="row mt-3">
                <div class="col-3">
                </div>
                <div class="col-6 text-center">
                  <h2 style="fw-bold">JOB ORDER ITEMS</h2>
                </div>
                <div class="col-3">
                </div>
              </div>
              <div class="row mb-3">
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
                <div id="job-orders-total" class="d-flex">
                  <div id="job-orders-total" class=" border-top ms-auto px-2 py-1" style="background:rgba(32, 107, 196, 0.05); font-size:0.9rem">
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
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="col-lg-3">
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

        @if($so->invoice)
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
        @endif

        @if($so->currentStatus()->name != 'Draft')
          @include('_particles.print-doc')
        @endif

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

        <!--Start of Activity Log -->
        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Job Order'])
          </div>
        </div>
        <!--End of Activity Log -->
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
      title: '{{ 'Job Order'.$org->code .' '.$org->name }}',
    });
  }
</script>
@endsection