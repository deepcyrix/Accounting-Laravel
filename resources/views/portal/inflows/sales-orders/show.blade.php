@extends('_layouts.portal')

@section('title', 'Sales Order Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/sales-order.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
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
            @include('_particles.org-info', ['organization' => $org])
            <section id="doc-header">
              <div class="d-flex justify-content-between">
                @include('_particles.customer-info', ['customer' => $so->customer])
                <div class="invoice-info px-4" style="margin-top:-6px;">
                  <span class="fw-bold form-title">SALES ORDER</span>
                  <p id="form-control-no" class="subtitle mb-2"><strong>SO#{{ $so->code }}</strong></p>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">{{ date('M d, Y', strtotime($so->date)) }}</span>
                  </div>

                  <div class="mb-2">
                    <span class="me-1">Project:</span>
                    <span class="fw-semibold">{{ $so->project->name }}</span>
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
                      @if($soi->itemBreakdowns()->count() > 0)
                      <tr>
                        <td class="fw-bold">{{ $soi->item }}</td>
                        <td>
                          <div class="main-item fw-bold">{{ $soi->description }}</div>
                          @foreach($soi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->description }}</div>
                          @endforeach
                        </td>
                        <td class="text-center">
                          <div class="main-item">{{ $soi->qty }} {{ $soi->unit_type }}</div>
                          @foreach($soi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                        <td class="text-center">{{ monefy($soi->unit_cost) }}</td>
                        <td class="text-end">{{ monefy($soi->amount) }}</td>
                      </tr>
                      @else
                        <tr>
                          <td class="fw-bold">{{ $soi->item }}</td>
                          <td>{{ $soi->description ?? '-' }}</td>
                          <td class="text-center">{{ $soi->qty }} {{ $soi->unit_type }}</td>
                          <td class="text-center">{{ monefy($soi->unit_cost) }}</td>
                          <td class="text-end">{{ monefy($soi->amount) }}</td>
                        </tr>
                      @endif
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

            @include('_partials.signatories', ['signatories' => $signatories])

            <form action="#" class="multiple-repeater">
              <div class="row d-flex" data-repeater-list="multiple">
                <div class="signatory-entry col-6 row p-1 m-0" data-repeater-item>
                  <div class="col p-0">
                    <div id="signatory-info" class="d-block">
                      <input id="signatory-role" type="text" aria-label="Signatory Role" class="form-control" placeholder="Signatory Role">
                      <input id="signatory-name" type="text" aria-label="Signatory Name" class="form-control mt-4" placeholder="Signatory Name">
                      <input id="signatory-info" type="text" aria-label="Signatory Position" class="form-control" placeholder="Signatory Position">
                    </div>  
                  </div>
                  <div class="col-auto p-0">
                    <button class="btn btn-icon btn-ghost-danger" type="button" data-repeater-delete>
                      <i class="ti ti-x icon"></i>                
                    </button>
                  </div>
                </div>
              </div>
              <div id class="col-auto mt-3">
                <button class="non-focus btn btn-outline-primary" type="button" data-repeater-create>Add New</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-12 col-lg-3">
        <div class="row">
          <div class="col-md-6 col-lg-12">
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
                          <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved by Client</button>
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
                        <button type="submit" id="fulfill-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as fulfilled</button>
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
                  <div class="fs-3">Related Sales Invoice No.:</div>
                  <div class="fs-3"><a id="related-inv-link" href="{{ route(userSide(). '.sales-invoices.show', vaultin($so->invoice->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $so->invoice->code }}</a><br>
                    < {{ $so->invoice->customer ? $so->invoice->customer->entry : '-' }} >: {{ monefy($so->invoice->balance) }}
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif

          <div class="col-md-6 col-lg-12">
            @if($so->currentStatus()->name == 'done')
              <x-cardBorder.done url="{{ route('portal.sales-orders.submit', vaultin($so->code)) }}"
                message="Attach File">
              </x-cardBorder.done>
            @endif

            @include('_particles.multiple-uploads', [
              'folder' => 'Inflows',
              'model' => $so
            ])

            @if($so->currentStatus()->name != 'Draft')
              @include('_particles.print-doc')
            @endif

            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Sales Order'])
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
  <script>
    $('.multiple-repeater').repeater({
      show: function () {
        $(this).slideDown();
      },
      hide: function (deleteElement) {
        if (confirm('Are you sure you want to delete this element?')) {
          $(this).slideUp(deleteElement);
        }
      }
    });
  </script>
@endsection
