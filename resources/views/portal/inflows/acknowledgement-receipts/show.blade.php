@extends('_layouts.portal')

@section('title', 'Acknowledgement Receipt Details')

@section('header-actions')
  @php
    $alterableStatuses = ['Draft', 'Pending', 'Received'];
  @endphp
  @if (auth()->user()->type === 'backoffice' && in_array($receipt->currentStatus()?->name, $alterableStatuses, true))
    <div class="col-auto ms-auto">
      <a href="{{ route('portal.backoffice.acknowledgement-receipts.alter', $cipher) }}" class="btn btn-warning">
        <i class="ti ti-edit icon"></i> <span>Alter Document</span>
      </a>
    </div>
  @endif
@endsection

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
      @if (
        $receipt->latestStatus->name !== 'Draft'
      )
      <!-- Journal Entry Manage -->
      <div class="row">
        <div class="col-12 mb-3">
          @include('_partials.journal-entry-button',[
            'url' => route('portal.journal-entries.documentIndex', [
              'model' => encrypt(\App\Models\Inflows\AcknowledgementReceipt::class), 
              'id' => encrypt($receipt->code), 
            ])
          ])
        </div>
      </div>
      @endif

      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $receipt])
        </div>
      </div>
      <!-- /statuses -->

      @include('portal.inflows.acknowledgement-receipts.document')
    </div>
    <div class="col-md-12 col-lg-3">
      <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>

      <div class="col-md-6 col-lg-12">
        @livewire('banking.bank-recon.recon-list-card',[
          'model' => $receipt,
        ])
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

        @can('approver acknowledgment-receipts')
          @livewire('inflows.acknowledgement-receipt.mark-as-received-form', [
            'receipt' => $receipt
          ])
        @endcan

        @cannot('approver acknowledgment-receipts')
          <div class="card mb-3">
            <div class="card-body text-center">
              <div class="fs-3 text-primary mt-2">
                Please wait for this document to be received.
              </div>
            </div>
          </div>
        @endcannot

        {{-- @include('_partials.forms.file-upload', [
          'url' => route('portal.acknowledgement-receipts.upload', encrypt($receipt->code)),
          'entity' => 'Acknowledgement Receipt'
        ]) --}}
      @endif

      @if ($receipt->latestStatus->name == 'Received')
        @if ($receipt->approvers->count() == 0)
          @livewire('inflows.acknowledgement-receipt.correction-form', [
            'receipt' => $receipt
          ])
        @endif
      @endif
      


      @include('_partials.multiple-uploads', [
        'folder' => 'Inflows',
        'model' => $receipt
      ])

      @if ($receipt->histories->count() > 0)
        @livewire('inflows.acknowledgement-receipt.related-invoice', [
          'receipt' => $receipt
        ])
      @endif

      <!-- Attach Category -->
      @livewire('core.category.attach-card', ['module' => $receipt])

      @can('print acknowledgment-receipts')
        @include('_particles.print-doc', ['routePrefix' => 'acknowledgement-receipts', 'cipher' => $cipher, 'documentType' => 'acknowledgment-receipts', 'optionsEnable' => true])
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
