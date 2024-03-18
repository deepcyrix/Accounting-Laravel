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
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $order])
          </div>
        </div>
        <!-- /statuses -->
        <div id="salesorder-doc" class="doc-preview card border-0 mb-3">
          <div id="form-printable" class="card-body">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-header">
              <div class="d-flex justify-content-between">
                @include('_partials.displays.customer-info', ['customer' => $order->customer])
                <div class="invoice-info px-4" style="margin-top:-6px;">
                  <span class="fw-bold form-title">SALES ORDER</span>
                  <div class="mb-2">
                    <span class="me-1">ID:</span>
                    <span id="form-control-no"><strong>{{ $order->code }}</strong></span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">{{ date('M d, Y', strtotime($order->date)) }}</span>
                  </div>

                  <div class="mb-2">
                    <span class="me-1">Project:</span>
                    <span class="fw-semibold">{{ $order->project?->name }}</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Status:</span>
                    <span class="fw-semibold">{{ $order->currentStatus()->name }}</span>
                  </div>
                </div>
              </div>
            </section>

            @if($order->salesOrderItems()->count() > 0)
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
                    @foreach($order->salesOrderItems as $soi)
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
                          <div class="main-item fw-bold">{{ decToWhole($soi->qty) }} {{ $soi->unit_type }}</div>
                          @foreach($soi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                        <td class="text-center">{{ monefy($soi->unit_cost, getDocSymbol($soi)) }}</td>
                        <td class="text-end">{{ monefy($soi->amount, getDocSymbol($soi)) }}</td>
                      </tr>
                      @else
                        <tr>
                          <td class="fw-bold">{{ $soi->item }}</td>
                          <td>{{ $soi->description ?? '-' }}</td>
                          <td class="text-center">{{ decToWhole($soi->qty) }} {{ $soi->unit_type }}</td>
                          <td class="text-center">{{ monefy($soi->unit_cost, getDocSymbol($soi)) }}</td>
                          <td class="text-end">{{ monefy($soi->amount, getDocSymbol($soi)) }}</td>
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
                        <td>{{ monefy($order->amount, $order->moneyable?->symbol) }}</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
            <div class="row d-flex justify-content-center text-center">
              @include('_partials.signatories.show-page', ['entry' => $order])
            </div>
          </div>
        </div>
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
            @switch($order->currentStatus()->name)
              @case('Draft')
                @include('_particles.inflows-cta.so-draft', [
                  'order' => $order,
                  'cipher' => $cipher,
                ])
                @break
              @case('Sent to client')
                @if($order->hasFormFile())
                  <div class="card border-0 mb-3">
                    <div class="card-body row m-1">
                      <form action="{{ route(userside(). '.sales-orders.approve', $cipher) }}" method="POST">
                        @csrf
                        <div class="d-grid gap-2">
                          <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved by Client</button>
                        </div>
                      </form>
                    </div>
                  </div>
                @else
                  @include('_partials.forms.file-upload', [
                    'url' => route(userside(). '.sales-orders.upload', $cipher),
                    'entity' => 'Sales Order',
                    'approveUrl' => route(userside(). '.sales-orders.approve', $cipher),
                  ])
                @endif
                @break
              @case('Approved by client')
                @include('_partials.forms.invoice-create', [
                  'url' => route(userside(). '.sales-invoices.create'),
                  'entity' => 'Sales Invoice',
                  'cipher' => $cipher
                ])
                @break
              @case('With sales invoice')
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <form action="{{ route(userside(). '.sales-orders.fulfill', $cipher) }}" method="POST">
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

          @if($order->invoice)
          <div class="col-md-6 col-lg-12">
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="col-12">
                  <div class="fs-3">Related Sales Invoice No.:</div>
                  <div class="fs-3"><a id="related-inv-link" href="{{ route(userside(). '.sales-invoices.show', encrypt($order->invoice->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $order->invoice->code }}</a><br>
                    < {{ $order->invoice?->customer?->entry ?? '-' }} >: {{ monefy($order->invoice->balance, getDocSymbol($order->invoice)) }}
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif

          <div class="col-md-6 col-lg-12">
            @if($order->currentStatus()->name == 'done')
              <x-cardBorder.done url="{{ route(userside(). '.sales-orders.submit', encrypt($order->code)) }}"
                message="Attach File">
              </x-cardBorder.done>
            @endif

            @include('_partials.multiple-uploads', [
              'folder' => 'Inflows',
              'model' => $order
            ])

            @can('print sales-orders')
              @include('_particles.print-doc')
            @endcan
            @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Sales Order'])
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
  @include('_partials.modals.delete-js')
  @include('_partials.validation-js')
  <script>
    $('#form-submit-btn').click(function() {
      document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
    });
  </script>
@endsection
