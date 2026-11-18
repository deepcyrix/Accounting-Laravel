@extends('_layouts.portal')

@section('title', 'Sales Order Details')

@section('header-actions')
  @php
    $alterableStatuses = ['Draft', 'Sent to client', 'Approved by client', 'With invoice', 'Fulfilled'];
  @endphp
  @if (auth()->user()->type === 'backoffice' && in_array($order->currentStatus()?->name, $alterableStatuses, true))
    <div class="col-auto ms-auto">
      <a href="{{ route('portal.backoffice.sales-orders.alter', $cipher) }}" class="btn btn-warning">
        <i class="ti ti-edit icon"></i> <span>Alter Document</span>
      </a>
    </div>
  @endif
@endsection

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
        @include('portal.inflows.sales-orders.document')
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
              @case('With invoice')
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
                    < {{ $order->invoice?->customer?->entry ?? '-' }} >: {{ monefy($order->invoice->total, getDocSymbol($order->invoice)) }}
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

            <!-- Attach Category -->
            @livewire('core.category.attach-card', ['module' => $order])

            @can('print sales-orders')
              @include('_particles.print-doc', ['routePrefix' => 'sales-orders', 'cipher' => $cipher, 'optionsEnable' => false])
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
