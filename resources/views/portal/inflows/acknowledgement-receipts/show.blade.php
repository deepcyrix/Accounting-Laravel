@extends('_layouts.portal')

@section('title', 'Acknowledgement Receipt Details')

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
<style type="text/css">
#ack-report-preview h1.doc-title {
  font-weight: 800;
}
#ack-code {
  font-size: 1.2em;
  font-weight: 500;
}
#ack-rep-body {
  padding: 0 4em;
}
#ack-footer {
  border-top: 2px dotted grey;
  color: grey;
}
.alert-container .alert{
      width: 100%;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9">
      <div id="ack-report-preview" class="card border-0 mb-3" >
        <div class="card-body" id="form-printable">
          @include('_partials.displays.org-info', ['organization' => $organization])
          <section id="doc-header" class="text-center pb-3">
            <h1 class="doc-title">ACKNOWLEDGEMENT RECEIPT</h1>
            <div id="ack-code"><strong>AR No. <u>{{ $receipt->code }}</u></strong></div>
          </section>
          <div id="ack-rep-body">
            <section id="ar-content" class="mt-3">
              <p>Received from <strong>{{ $receipt->received_from }}</strong> the total amount of <strong>{{ wordify($receipt->amount) }} ({{ monefy($receipt->amount, getDocSymbol($receipt)) }})</strong> Philippine Currency ({{ $receipt->bank->alias ?? '' }} {{ $receipt->branch ?? '' }} #{{ $receipt->reference }}) received on {{ date('M d, Y', strtotime($receipt->received_date)) }} <strong><u>{{ $receipt->terms ? 'representing the payment of '. $receipt->terms : '' }}</u></strong> <u>{{ $receipt->purpose ? ' for '.$receipt->purpose . '.': '' }}</u></p>
            </section>

            <section id="ar-receiver" class="pt-3">
              <p>Received by:</p>
              <div class="d-flex">
                <div class="me-auto text-center">
                  <div class="name mt-4 px-4 border-top border-secondary fw-bold">{{ $receipt->receiver }}</div>
                  <div class="position">{{ $receipt->receiver_position ?? '' }}</div>
                </div>
              </div>
            </section>

            <section id="ack-date-received" class="mt-4 mb-5">
              Date Received: <span id="ack-date-received" class="fw-bold">{{ date('M d, Y', strtotime($receipt->received_date)) }}</span>
            </section>
          </div>
          <section id="ack-footer">
            <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
          </section>
          <div class="row d-flex justify-content-center text-center px-1">
            @include('_partials.signatories.show-page', ['entry' => $receipt])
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
      @if($receipt->currentStatus()->name == 'Draft')
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <a href="{{ route('portal.acknowledgement-receipts.edit', encrypt($receipt->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Receipt</span></a>
            </div>
          </div>
        </div>
      </div>
      @endif
      @if(!$receipt->hasFormFile() && $receipt->currentStatus()->name == 'Pending')
        @include('_partials.forms.file-upload', [
          'url' => route('portal.acknowledgement-receipts.upload', encrypt($receipt->code)),
          'entity' => 'Acknowledgement Receipt'
        ])
      @endif


      @include('_partials.multiple-uploads', [
        'folder' => 'Inflows',
        'model' => $receipt
      ])

      @can('print acknowledgment-receipts')
        @include('_particles.print-doc')
      @endcan
      @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Acknowledgement Receipt'])
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
@endsection
