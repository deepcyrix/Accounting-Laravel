@extends('_layouts.portal')

@section('title', 'View Sales Invoice')

@section('header-actions')
  @php
    $alterableStatuses = ['Draft', 'For Review', 'For Approval', 'Approved', 'Sent to client', 'Partially collected', 'Fully collected', 'Tax certificate on-hand', 'Tax certificate receivable', 'Tax certificate on-hand'];
  @endphp
  @if (auth()->user()->type === 'backoffice' && in_array($invoice->currentStatus()?->name, $alterableStatuses, true))
    <div class="col-auto ms-auto">
      <a href="{{ route('portal.backoffice.sales-invoices.alter', $cipher) }}" class="btn btn-warning">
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
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('modals')
  @livewire('core.document-trail.document-trail-form', [
      'reviewableType' => get_class($invoice),
      'reviewableId' => $invoice->code,
      'organizationId' => $invoice->organization_id,
      'permissionModule' => 'sales-invoices',
  ])

  @livewire('core.document-trail.approver-modal-select', [
    'reviewableType' => get_class($invoice),
    'reviewableId' => $invoice->code,
    'organizationId' => $invoice->organization_id,
    'permissionModule' => 'sales-invoices',
  ])

  @livewire('core.document-trail.reviewer-modal-select', [
    'reviewableType' => get_class($invoice),
    'reviewableId' => $invoice->code,
    'organizationId' => $invoice->organization_id,
    'permissionModule' => 'sales-invoices',
  ])
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        @if (
          hasReachedStatus('Approved', $invoice, $statuses)
        )
          <div class="col-12 mb-3">
            @include('_partials.journal-entry-button',[
              'url' => route('portal.journal-entries.documentIndex', [
                'model' => encrypt(\App\Models\Inflows\Invoice::class),
                'id' => encrypt($invoice->code),
              ])
            ])
          </div>
        @endif
        <div class="col-12 text-center px-2">
          @include('_partials.steps', [
            'statuses' => $statuses,
            'model' => $invoice,
            'currentStatus' => $invoice->userFacingStatus()?->name,
          ])
        </div>
      </div>
      <!-- /statuses -->
      @include('portal.inflows.sales-invoices.document')
      @include('_partials.displays.private-notes')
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
          'model' => $invoice,
        ])
      </div>
      <div class="row">
        <div class="col-md-6 col-lg-12">
          @switch($invoice->userFacingStatus()?->name)
            @case('Draft')
            @case('For Review')
            @case('For Approval')
              @include('_particles.inflows-cta.sales-draft', [
                'invoice' => $invoice,
                'cipher' => $cipher,
                'status' => $invoice->userFacingStatus()?->name,
                'for_approval_url'=> route('portal.sales-invoices.for-approval',$cipher),
                'approval_url' => route('portal.sales-invoices.approve',$cipher),
              ])
              @break
            @case('Approved')
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <div class="d-grid gap-2">
                    <button class="btn btn-success mt-1 mb-2" data-bs-toggle="modal" data-bs-target="#modal-sendemail"><i class="ti ti-send icon"></i> <span>Send to Client</span></button>
                  </div>
                  <form action="{{ route(userside() .'.sales-invoices.submit', $cipher) }}" method="POST">
                    @csrf
                    <div class="d-grid gap-2">
                      <button type="submit" class="btn btn-azure"><i class="ti ti-mail-check icon"></i> <span>Mark as Sent to Client</span></button>
                    </div>
                  </form>
                </div>
              </div>
              @break
            @case('Sent to client')
              @if($invoice->hasFormFile())
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <form action="{{ route('portal.collection-histories.store', $cipher) }}" method="POST">
                      @csrf
                      <div class="d-grid gap-2">
                        <!-- <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                          href="#" class="btn btn-primary store-record"
                          data-ptd="">
                            <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a> -->
                        <a href="#history-add" data-ptd="{{ $invoice->total_paid ?? 0 }}" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#history-add">
                          <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a>
                      </div>
                    </form>
                  </div>
                </div>
              @else
                @include('_partials.forms.file-upload', [
                  'url' => route('portal.sales-invoices.upload', $cipher),
                  'entity' => 'Sales Invoice'
                ])
              @endif
              @break
            @case('Partially collected')
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <form action="{{ route('portal.collection-histories.store', $cipher) }}" method="POST">
                    @csrf
                    <div class="d-grid gap-2">
                      <!-- <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                        href="#" class="btn btn-primary store-record"
                        data-ptd="">
                          <i class="ti ti-file-plus icon"></i>
                        Add Collection History
                      </a> -->
                      <a href="#history-add" data-ptd="{{ $invoice->total_paid ?? 0 }}" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#history-add">
                        <i class="ti ti-file-plus icon"></i>
                        Add Collection History
                      </a>
                    </div>
                  </form>
                </div>
              </div>
              @if($invoice->ewt > 0 && !$invoice->hasEwtFile())
                @include('_partials.forms.file-upload', [
                    'url' => route('portal.sales-invoices.uploadCert', $cipher),
                    'entity' => 'Tax Certificate',
                    'hasDate' => true
                  ])
              @elseif ($invoice->hasEwtFile())
                <div class="alert alert-success d-flex align-items-start mb-3" role="status">
                  <i class="ti ti-circle-check icon fs-2 me-2" aria-hidden="true"></i>
                  <div class="me-2">
                    <strong class="d-block">EWT certificate uploaded</strong>
                    <i class="text-muted">{{ date('M d Y', strtotime($invoice->latestStatus->date)) }}</i> <br>
                    <span>The certificate is already on file. Once this invoice is marked as fully collected, its tax certificate status will automatically be set to On-hand.</span>
                  </div>
                </div>
              @endif
              @break
            @case('Fully collected')
              @if($invoice->ewt > 0 && !$invoice->hasEwtFile())
                @include('_partials.forms.file-upload', [
                    'url' => route('portal.sales-invoices.uploadCert', $cipher),
                    'entity' => 'Tax Certificate',
                    'hasDate' => true
                  ])
              @else
              @endif
              @break
            @default
            @break
          @endswitch
        </div>

        @if ($invoice->latestStatus->name !== 'Draft' && $invoice->isApprovalPolicyEnabled())
          <!-- Approver List -->
          @livewire('core.document-trail.document-trail-list', [
            'reviewableType' => get_class($invoice),
            'reviewableId' => $invoice->id,
            'organizationId' => $invoice->organization_id,
            'enableCreate' => $invoice->allowsApprovalActions(['For Review', 'For Approval']),
            'enableRequest' => $invoice->allowsApprovalActions(['For Review', 'For Approval']),
            'permissionModule' => 'sales-invoices'
          ])
        @endif

        {{-- add cta that will send to customer's email, add email to customer primecc structure --}}
        @if($invoice->sales_order_id && $invoice->salesOrder)
          <div class="col-md-6 col-lg-12">
            @include('_particles.related-order', [
              'url' => route('portal.sales-orders.show', encrypt($invoice->salesOrder->code)),
              'order' => $invoice->salesOrder
            ])
          </div>
        @endif

        <div class="col-md-6 col-lg-12">
        @include('_partials.multiple-uploads', [
          'folder' => 'Inflows',
          'model' => $invoice
        ])

        <!-- !! This is the debit note feature component !! !-->
        @include('_partials.components.debit-note-button', [
          'module' => $invoice
        ])

        <!-- Attach Category -->
        @livewire('core.category.attach-card', ['module' => $invoice])

        @can('print sales-invoices')
              @include('_particles.print-doc', ['routePrefix' => 'sales-invoices', 'cipher' => $cipher, 'documentType' => 'sales-invoices'])
        @endcan

        {{-- !! This is the email-invoice feature component !! --}}
        @include('_partials.components.email-invoice',
          [
            'invoice' => $invoice,
            'organization' => $organization
          ])
        @if($invoice->hasFormFile())
          @include('_partials.displays.collection-log', [
            'histories' => $invoice->histories->sortBy('date'),
            'entity' => $invoice,
            'module' => 'sales-invoices',
            'total_paid' => $invoice->total_paid ?? 0
          ])
        @endif

        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Sales Invoice'])
      </div>
    </div>
  </div>
  </div>
</div>
@endsection


@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.amount-masking-js')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>

@include('_partials.validation-js')

@endsection
