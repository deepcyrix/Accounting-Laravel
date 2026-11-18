@extends('_layouts.portal')

@section('title', 'Project Cash Advance Details')

@section('header-actions')
  @php
    $alterableStatuses = ['draft', 'review', 'submitted', 'uploaded', 'liquidated', 'approved'];
  @endphp
  @if (auth()->user()->type === 'backoffice' && in_array($advanceEntry->currentStatus()?->name, $alterableStatuses, true))
    <div class="col-auto ms-auto">
      <a href="{{ route('portal.backoffice.project-cash-advances.alter', $cipher) }}" class="btn btn-warning">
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
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('modals')
  @include('_partials.modals.rename')

  @livewire('core.document-trail.document-trail-form', [
      'reviewableType' => get_class($advanceEntry),
      'reviewableId' => $advanceEntry->code,
      'organizationId' => $advanceEntry->organization_id,
      'permissionModule' => 'project-cash-advances',
  ])

  @livewire('core.document-trail.approver-modal-select', [
    'reviewableType' => get_class($advanceEntry),
    'reviewableId' => $advanceEntry->code,
    'organizationId' => $advanceEntry->organization_id
  ])

  @livewire('core.document-trail.reviewer-modal-select', [
    'reviewableType' => get_class($advanceEntry),
    'reviewableId' => $advanceEntry->code,
    'organizationId' => $advanceEntry->organization_id
  ])
@endsection

@section('content')
@php
  $variance_value = 0;
@endphp
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">

      <!-- Journal Entry Manage -->
      @if (
          hasReachedStatus('uploaded', $advanceEntry, $statuses)
          // $period->latestStatus->name !== 'Draft'
        )
        <div class="row">
          <div class="col-12 mb-3">
            @include('_partials.journal-entry-button',[
              'url' => route('portal.journal-entries.documentIndex', [
                'model' => encrypt(\App\Models\Outflows\ProjectCashAdvance::class),
                'id' => encrypt($advanceEntry->code),
              ])
            ])
          </div>
        </div>
      @endif

      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $advanceEntry])
        </div>
      </div>
      <!-- /statuses -->
      @include('portal.outflows.project-cash-advances.document')
    </div>
    <div class="col-md-12 col-lg-3">
      <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>

      <div class="col-md-6 col-lg-12">
        @if(
          $advanceEntry->latestStatus->name == 'draft' ||
          $advanceEntry->latestStatus->name == 'review' ||
          $advanceEntry->latestStatus->name == 'submitted'
          )
          @include('_particles.outflows-cta.pca-draft', [
            'side' => 'portal',
            'entry' => $advanceEntry,
            'currentStatus' => $advanceEntry->latestStatus->name,
            'button_label' => $advanceEntry->isApprovalPolicyEnabled() ? 'Set For Review' : ' Set For Approval'
          ])
        @endif

        @if($advanceEntry->paymentRequest && $advanceEntry->paymentRequest->latestStatus->name == 'Closed')
          @if(
              $advanceEntry->latestStatus->name == 'uploaded' ||
              $advanceEntry->latestStatus->name == 'post-liquidated' ||
              $advanceEntry->latestStatus->name == 'liquidated'
            )
            {{-- @if(empty($advanceEntry->reimbursement) && empty($advanceEntry->cashReturn)) --}}
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <div class="d-grid gap-2">
                    @php
                      $liquidation_url = route('portal.project-cash-advances.liquidize', $cipher);
                    @endphp
                    <a id="attach-liquidation-link" href="{{ $liquidation_url }}" class="btn btn-outline-primary mb-1">
                      <i class="ti ti-layout-grid-add icon"></i>
                      <span>
                        Attach Liquidation
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            {{-- @endif --}}
          @endif
        @endif

        <div class="card border-0 mb-3
          @if ($advanceEntry->latestStatus->name == 'submitted' || $advanceEntry->latestStatus->name == 'draft') d-none @endif">
          <div class="card-body row m-1">
            @if($advanceEntry->latestStatus->name == 'liquidated')
              <label class="form-label">For CALF Closing Requirements</label>
            @elseif ($advanceEntry->latestStatus->name == 'uploaded')
              <label class="form-label">For Liquidation Requirements</label>
            @endif

            <!-- Payment Request Indicator Start -->
            @if($advanceEntry->paymentRequest)
              @include('_partials.displays.span-check', ['log' => 'Payment Request exists'])
              @if($advanceEntry->paymentRequest->latestStatus->name != 'Closed')
                @include('_partials.displays.span-x', ['log' => 'Payment Request is not yet closed'])
                @include('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry])
              @else
                @include('_partials.displays.span-check', ['log' => 'Payment Request is closed'])
                @include('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry])
              @endif
            @else
              @if (in_array($advanceEntry->latestStatus->name, ['uploaded', 'post-liquidated', 'liquidated', 'approved'], true))
                @include('_partials.displays.span-x', ['log' => 'Payment Request does not exist'])
              @endif
            @endif
            <!-- Payment Request Indicator End -->

            <!-- Refund Indicator Start -->
            @if($advanceEntry->latestStatus->name == 'liquidated' && ($advanceEntry->reimbursement || $advanceEntry->cashReturn || $advanceEntry->variance_value == 0))
              @php
                $variance_value = $advanceEntry?->cashReturn?->variance_value ?? ($advanceEntry?->reimbursement?->variance_value ?? 0);
              @endphp
              @include('_partials.displays.span-check', ['log' => 'Cash Return/Reimbursement exists'])
              @if ($variance_value != 0)
                <span class="text-warning">
                  <i class="ti ti-alert-triangle me-1"></i>
                  Variance on the CALF Validation detected
                </span>
              @endif
            @else
              @if($advanceEntry->latestStatus->name == 'liquidated')
                @include('_partials.displays.span-x', ['log' => 'Cash Return/Reimbursement does not exist'])
              @endif
            @endif
            <!-- Refund Indicator End -->

          </div>
        </div>

        @if($advanceEntry->latestStatus->name == 'liquidated' && $advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed' && $advanceEntry->liquidations->whereNotNull('actual_amt')->count() > 0)
          @if($advanceEntry->reimbursement || $advanceEntry->cashReturn)
            @include('_partials.forms.approve-entry', [
              'url' => route('portal.project-cash-advances.close', $cipher)
            ])
          @endif
        @endif

        @if($advanceEntry->payment_request_id)
          @include('_particles.related-prf', [
            'side' => 'portal',
            'prs' => collect([$advanceEntry->paymentRequest])
          ])
        @else
          @if($advanceEntry->latestStatus->name == 'uploaded')
            @include('_partials.forms.prf-create', [
              'side' => 'portal',
              'entry' => $advanceEntry,
              'model_type' => encrypt("ProjectCashAdvance")
            ])
          @endif
        @endif

        @if($advanceEntry->latestStatus->name == 'submitted')
          @can('approver project-cash-advances')
            @if ($advanceEntry->isApprovalPolicyEnabled())
              {{-- Approval Policy Enabled: Check assignment and include canProceed --}}
              @if ($advanceEntry->isAssignedApprover(auser()))
                @if ($advanceEntry->hasAlreadyActed(auser(), 'approver'))
                  <div class="card border-0 mb-3 border-success border-2">
                    <div class="card-body row m-1">
                      <div class="fs-5 text-success">
                        <i class="ti ti-check-circle"></i> You have already approved this document.
                      </div>
                    </div>
                  </div>
                @else
                  @include('_partials.forms.file-upload', [
                    // 'url' => route('portal.project-cash-advances.upload', $cipher),
                    'entity' => 'Project Cash Advance',
                    'approveUrl' => route('portal.project-cash-advances.approve', $cipher),
                    'canProceed' => $advanceEntry->allApprovedReviewer(),
                  ])
                @endif
              @else
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <div class="fs-3 text-primary">
                      You are not assigned as an approver for this document.
                    </div>
                  </div>
                </div>
              @endif
            @else
              {{-- Approval Policy NOT Enabled: Skip assignment check, no canProceed --}}
              @if ($advanceEntry->hasAlreadyActed(auser(), 'approver'))
                <div class="card border-0 mb-3 border-success border-2">
                  <div class="card-body row m-1">
                    <div class="fs-5 text-success">
                      <i class="ti ti-check-circle"></i> You have already approved this document.
                    </div>
                  </div>
                </div>
              @else
                @include('_partials.forms.file-upload', [
                  'entity' => 'Project Cash Advance',
                  'approveUrl' => route('portal.project-cash-advances.approve', $cipher),
                ])
              @endif
            @endif
          @endcan
          @cannot('approver project-cash-advances')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif

        @if ($advanceEntry->latestStatus->name !== 'draft' && $advanceEntry->isApprovalPolicyEnabled())
          <!-- Approver List -->
          @livewire('core.document-trail.document-trail-list', [
            'reviewableType' => get_class($advanceEntry),
            'reviewableId' => $advanceEntry->id,
            'organizationId' => $advanceEntry->organization_id,
            'enableCreate' => $advanceEntry->allowsApprovalActions(['review', 'submitted']),
          'enableRequest' => $advanceEntry->allowsApprovalActions(['review', 'submitted']),
          ])
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $advanceEntry
        ])

        <!-- Attach Category -->
        @livewire('core.category.attach-card', ['module' => $advanceEntry])

        @can('print project-cash-advances')
          @include('_particles.print-doc', ['tgi' => $hasImage ?? false, 'routePrefix' => 'project-cash-advances', 'cipher' => $cipher, 'documentType' => 'project-cash-advances'])
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Project Cash Advance'])
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
@include('_partials.amount-masking-js')
@include('_partials.validation-js')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>

  <script>
    $(document).ready(function() {
      $('#atmt-rename').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          url = link.data('url'),
          modal = $(this);

          $('#rename-file-field').val(link.data('filename'));
          $('#atmt-rename-form').attr('action', url);
      });
    });
  </script>

  <script>
    $('#form-submit-btn').click(function() {
      document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
    });
  </script>
@endsection
