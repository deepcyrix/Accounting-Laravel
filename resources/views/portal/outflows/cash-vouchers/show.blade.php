@extends('_layouts.portal')

@section('title', 'Cash Voucher Details')

@section('header-actions')
  @php
    $alterableStatuses = ['draft', 'review', 'submitted', 'uploaded', 'approved'];
  @endphp
  @if (auth()->user()->type === 'backoffice' && in_array($voucher->currentStatus()?->name, $alterableStatuses, true))
    <div class="col-auto ms-auto">
      <a href="{{ route('portal.backoffice.cash-vouchers.alter', $cipher) }}" class="btn btn-warning">
        <i class="ti ti-edit icon"></i> <span>Alter Document</span>
      </a>
    </div>
  @endif
@endsection

@section('vendor-styles')
@endsection

@section('page-styles') 
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<style>
  table td {
    padding: 0 !important;
    margin: 0 !important;
  }
  table td textarea {
    height: 100%;
    width: 100%;
    border: none;
  }
  table td input {
    height: 100%;
    width: 100%;
    border: none;
  }
  .table-hover>tbody>tr:hover>*{
    --tblr-table-accent-bg: none;
  }

</style>
@endsection

@section('modals')
  @include('_partials.modals.rename')

  @livewire('core.document-trail.document-trail-form', [
      'reviewableType' => get_class($voucher),
      'reviewableId' => $voucher->code,
      'organizationId' => $voucher->organization_id,
      'permissionModule' => 'cash-vouchers',
  ])

  @livewire('core.document-trail.approver-modal-select', [
    'reviewableType' => get_class($voucher),
    'reviewableId' => $voucher->code,
    'organizationId' => $voucher->organization_id
  ])

  @livewire('core.document-trail.reviewer-modal-select', [
    'reviewableType' => get_class($voucher),
    'reviewableId' => $voucher->code,
    'organizationId' => $voucher->organization_id
  ])
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- Journal Entry Manage -->
        @if (
          hasReachedStatus('uploaded', $voucher, $statuses)
          // $period->latestStatus->name !== 'Draft'
        )
        <div class="row">
          <div class="col-12 mb-3">
            @include('_partials.journal-entry-button',[
              'url' => route('portal.journal-entries.documentIndex', [
                'model' => encrypt(\App\Models\Outflows\CashVoucher::class), 
                'id' => encrypt($voucher->code), 
              ])
            ])
          </div>
        </div>
        @endif

        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center m-0 p-0">
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $voucher])
          </div>
        </div>
        <!-- /statuses -->
        @include('_partials.displays.vendor-bank-details')
        @include('portal.outflows.cash-vouchers.document')
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        <div class="col-md-6 col-lg-12">
          @livewire('banking.bank-recon.recon-list-card',[
            'model' => $voucher,
          ])
        </div>
        @if(
          $voucher->latestStatus->name == 'draft' || 
          $voucher->latestStatus->name == 'review' ||
          $voucher->latestStatus->name == 'submitted'
          )
          @include('_particles.outflows-cta.pr-draft',[
            'entry' => $voucher,
            'edit_url' => route('portal.cash-vouchers.edit',$cipher),
            'submit_url'=> route('portal.cash-vouchers.submit',$cipher),
            'currentStatus' => $voucher->latestStatus->name,
          ])
        @endif

        <!-- 'submitted' status is considered as For Approval -->
        @if($voucher->latestStatus->name == 'submitted') 
          @can('approver cash-vouchers')
            @if ($voucher->isApprovalPolicyEnabled())

              @if ($voucher->isAssignedApprover(auser()))
                @if ($voucher->hasAlreadyActed(auser(), 'approver'))
                  <div class="card border-0 mb-3 border-success border-2">
                    <div class="card-body row m-1">
                      <div class="fs-5 text-success">
                        <i class="ti ti-check-circle"></i> You have already approved this document.
                      </div>
                    </div>
                  </div>
                @else
                  @include('_partials.forms.file-upload', [
                    'entity' => 'Cash Voucher',
                    'approveUrl' => route('portal.cash-vouchers.approve', $cipher),
                    'canProceed' => $voucher->allApprovedReviewer(),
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
              @if ($voucher->hasAlreadyActed(auser(), 'approver'))
                <div class="card border-0 mb-3 border-success border-2">
                  <div class="card-body row m-1">
                    <div class="fs-5 text-success">
                      <i class="ti ti-check-circle"></i> You have already approved this document.
                    </div>
                  </div>
                </div>
              @else
                @include('_partials.forms.file-upload', [
                  'entity' => 'Cash Voucher',
                  'approveUrl' => route('portal.cash-vouchers.approve', $cipher),
                ])
              @endif
            @endif

          @endcan

          @cannot('approver cash-vouchers')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif

        @if ($voucher->latestStatus->name !== 'draft' && $voucher->isApprovalPolicyEnabled())
          <!-- Approver List -->
          @livewire('core.document-trail.document-trail-list', [
            'reviewableType' => get_class($voucher),
            'reviewableId' => $voucher->id,
            'organizationId' => $voucher->organization_id,
            'enableCreate' => $voucher->allowsApprovalActions(['review', 'submitted']),
            'enableRequest' => $voucher->allowsApprovalActions(['review', 'submitted']),
          ])
        @endif

        {{-- @if($voucher->payment_request_id) --}}
        @if ($voucher->paymentRequests->count() > 0)
          @if($voucher->paymentRequest?->type == 'ca')
            @include('_particles.related-ca', [
              'side' => 'portal',
              'ca' => $voucher->paymentRequest?->cashAdvance
            ])
          @endif

          @if($voucher->paymentRequest?->type == 'pca')
            @include('_particles.related-pca', [
              'side' => 'portal',
              'pca' => $voucher->paymentRequest?->projectCashAdvance
            ])
          @endif
          @include('_particles.related-prf', [
            'side' => 'portal',
            'prs' => $voucher->paymentRequests
          ])
        @else
        @endif
        
        @if(
          $voucher->latestStatus->name == 'uploaded' || 
          $voucher->latestStatus->name == 'approved' 
        )
            {{-- @include('_partials.forms.prf-create', [
              'side' => 'portal',
              'entry' => $voucher,
              'model_type' => encrypt("CashVoucher")
            ]) --}}
            @if (floatval($voucher->paymentRequests->sum('pivot.amount')) < floatval($voucher->total_amt))
              @include('_partials.forms.prf-attach', [
                'side' => 'portal',
                'entry' => $voucher,
                'mop' => 'Cash Payment',
                'model_type' => encrypt("CashVoucher"),
                'paymentRequests' => $paymentRequests,
                'isCustomAmount' => true,
                // 'isManyToMany' => true,
              ])
            @endif
            
        @endif

        @if(
            $voucher->latestStatus->name == 'uploaded' && 
            floatval($voucher->paymentRequests->sum('pivot.amount')) == floatval($voucher->total_amt)
          )
            @include('_partials.forms.approve-entry', [
              'url' => route('portal.cash-vouchers.close', $cipher)
            ])
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ])

        <!-- Attach Category -->
        @livewire('core.category.attach-card', ['module' => $voucher])

        @can('print cash-vouchers')
          @include('_particles.print-doc', ['routePrefix' => 'cash-vouchers', 'cipher' => $cipher, 'documentType' => 'cash-vouchers', 'showBir2307' => ($voucher->ewt ?? 0) > 0])
        @endcan
        @include('_partials.displays.activity-log', [
          'activities' => $activities, 'entity' => 'Cash Voucher'
        ])
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
@include('_partials.amount-masking-js')
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
  @include('_partials.validation-js')
  <script>
    $('#form-submit-btn').click(function() {
      document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
    });
  </script>
@endsection
