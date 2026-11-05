@extends('_layouts.portal')

@section('header-actions')
  @php
    $alterableStatuses = ['Draft', 'For Review', 'For Approval', 'Approved', 'Closed'];
  @endphp
  @if (auth()->user()->type === 'backoffice' && in_array($currentStatus->name, $alterableStatuses, true))
    <div class="col-auto ms-auto">
      <a href="{{ route('portal.backoffice.payment-requests.alter', $cipher) }}" class="btn btn-warning">
        <i class="ti ti-edit icon"></i> <span>Alter Document</span>
      </a>
    </div>
  @endif
@endsection

@section('title', 'Payment Request Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('modals')
  @include('_partials.modals.rename')

  @livewire('core.document-trail.document-trail-form', [
      'reviewableType' => get_class($pr),
      'reviewableId' => $pr->code,
      'organizationId' => $pr->organization_id,
      'permissionModule' => 'payment-requests',
  ])

  @livewire('core.document-trail.approver-modal-select', [
    'reviewableType' => get_class($pr),
    'reviewableId' => $pr->code,
    'organizationId' => $pr->organization_id
  ])

  @livewire('core.document-trail.reviewer-modal-select', [
    'reviewableType' => get_class($pr),
    'reviewableId' => $pr->code,
    'organizationId' => $pr->organization_id
  ])
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      <!-- Journal Entry Manage -->
      @if (
          hasReachedStatus('Approved', $pr, $statuses)
          // $period->latestStatus->name !== 'Draft'
        )
      <div class="row">
        <div class="col-12 mb-3">
          @include('_partials.journal-entry-button',[
            'url' => route('portal.journal-entries.documentIndex', [
              'model' => encrypt(\App\Models\Outflows\PaymentRequest::class), 
              'id' => encrypt($pr->code), 
            ])
          ])
        </div>
      </div>
      @endif
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $pr, 'usingStatusFlags' => true])
        </div>
      </div>
      <!-- /statuses -->
      @include('portal.outflows.payment-requests.document')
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
          'model' => $pr,
        ])
      </div>
      <div class="col-md-6 col-lg-12">
        @if($currentStatus->name == 'Closed')
          @if ($pr->review_notes === "Closed Variance" && $currentStatus->remarks === "Closed Variance")
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  {{ $pr->review_notes }}
                </div>
                <span class="text-warning">
                  <i class="ti ti-alert-triangle me-1"></i>
                  Variance on the Total Amount Requested and the Voucher's Total Amount
                </span>
              </div>
            </div>
          @endif
        @endif
        @if(
          $currentStatus->name == 'Draft' || 
          $currentStatus->name == 'For Review' ||
          $currentStatus->name == 'For Approval')
          @include('_particles.cta-draft', [
            'edit_url' => route('portal.payment-requests.edit', $cipher),
            'submit_url' => route('portal.payment-requests.submit', $cipher),
            'entity' => 'Payment Request',
            'entry' => $pr,
            'currentStatus' => $currentStatus->name,
            'button_label' => $pr->isApprovalPolicyEnabled() ? 'Set For Review' : ' Set For Approval'
          ])
        @endif
        @if($currentStatus->name == 'Approved')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For PRF Closing Requirements</label>
                @switch($pr->mop)
                  @case('cav')
                    @if(!empty($pr->cashVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->cashVouchers->contains(fn($cashVoucher) => $cashVoucher->latestStatus->name != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher does not exist'])
                    @endif
                    @break
                  @case('chv')
                    @if(!empty($pr->checkVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Check Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->checkVouchers->contains(fn($checkVoucher) => $checkVoucher->latestStatus->name != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Check Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Check Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Check Voucher does not exist'])
                    @endif
                    @break
                  @case('pcv')
                    @if(!empty($pr->pettyCashVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->pettyCashVouchers->contains(fn($pettyCashVoucher) => $pettyCashVoucher->latestStatus->name != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher does not exist'])
                    @endif
                    @break
                  @case('txv')
                    @if(!empty($pr->telexVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Telex Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->telexVouchers->contains(fn($telexVoucher) => $telexVoucher->latestStatus->name != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Telex Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related TelexVoucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Telex Voucher does not exist'])
                    @endif
                    @break
                  @case('wt')
                    {{-- @if($pr->hasWtFile())
                      @include('_partials.displays.span-check', ['log' => 'Bank/Wire Transfer file exists'])
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Bank/Wire Transfer file not found'])
                    @endif
                    @break --}}
                    @if(!empty($pr->disbursementVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Voucher exists'])
                      {{-- Check if every related voucher has a status of 'closed' --}}
                      @if($pr->disbursementVouchers->contains(fn($disbursementVoucher) => $disbursementVoucher->latestStatus->name != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Voucher does not exist'])
                    @endif
                    @break
                @endswitch
                @if (($pr->type == 'ca' && !$pr->cashAdvance) || ($pr->type == 'pca' && !$pr->projectCashAdvance))
                  <span class="text-danger">
                    <i class="ti ti-x me-1"></i>Missing Cash Advance Entry Link a new entry.
                  </span>
                @endif
                @if (!empty($pr->relatedVoucher()->count()))
                  @if (round($pr->relatedVoucher()->sum('pivot.amount'), 2) != round($pr->total_amt,2))
                    <span class="text-warning">
                      <i class="ti ti-alert-triangle me-1"></i>
                      Variance on the Total Amount Requested and the Voucher's Total Amount
                    </span>
                  @endif
                @endif
            </div>
          </div>
        @endif
        @if($currentStatus->name == 'Approved' && $pr->hasApprovedVoucherFile())
          @if (!empty($pr->relatedVoucher()))
            @if (
              ($pr->type == 'ca' && !empty($pr->cashAdvance)) || 
              ($pr->type == 'pca' && !empty($pr->projectCashAdvance)) ||
              !in_array($pr->type, ['ca', 'pca'])
            )
              @include('_partials.forms.approve-entry', [
                'url' => route('portal.payment-requests.close', $cipher)
              ])
            @endif
          @endif
        @endif
        @if($pr->type == 'ca')
          @if($pr->cashAdvance)
            @include('_particles.related-ca', [
              'side' => 'portal',
              'ca' => $pr->cashAdvance
            ])
          @else
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="col-12">
                  <div class="fs-3">Related PCA No.:</div>
                  <div class="fs-3">
                    <span>Entry Missing sample</span>
                  </div>
                </div>
              </div>
            </div>
          @endif
        @endif
        @if($pr->type == 'pca')
          @if($pr->projectCashAdvance)
            @include('_particles.related-pca', [
              'side' => 'portal',
              'pca' => $pr->projectCashAdvance
            ])
          @else
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="col-12">
                  <div class="fs-3">Related PCA No.:</div>
                  <div class="fs-3">
                    <span>Entry Missing sample</span>
                  </div>
                </div>
              </div>
            </div>
          @endif
        @endif
        <!-- Related Vouchers -->
        @switch($pr->mop)
          @case('cav')
            @if(!empty($pr->cashVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Cash Voucher',
                // 'url' => route('portal.cash-vouchers.show', encrypt($pr->cashVoucher->code)),
                'vouchers' => $pr->cashVouchers
              ])
              @if (round($pr->cashVouchers->sum('pivot.amount'), 2) !== round($pr->total_amt,2))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Cash Voucher',
                    'url' => route('portal.cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($pr->projectCashAdvance && $pr->type == 'pca' || $pr->cashAdvance && $pr->type == 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Cash Voucher',
                    'url' => route('portal.cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @elseif($pr->type !== 'pca' || $pr->type !== 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Cash Voucher',
                    'url' => route('portal.cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @endif
            @break
          @case('chv')
            @if(!empty($pr->checkVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Check Voucher',
                // 'url' => route('portal.check-vouchers.show', encrypt($pr->checkVoucher->code)),
                'vouchers' => $pr->checkVouchers
              ])
              @if (round($pr->checkVouchers->sum('pivot.amount'), 2) !== round($pr->total_amt,2))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Check Voucher',
                    'url' => route('portal.check-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($pr->projectCashAdvance && $pr->type == 'pca' || $pr->cashAdvance && $pr->type == 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Check Voucher',
                    'url' => route('portal.check-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @elseif($pr->type !== 'pca' || $pr->type !== 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Check Voucher',
                    'url' => route('portal.check-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @endif
            @break
          @case('pcv')
            @if(!empty($pr->pettyCashVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Petty Cash Voucher',
                // 'url' => route('portal.petty-cash-vouchers.show', encrypt($pr->pettyCashVoucher?->code)),
                'vouchers' => $pr->pettyCashVouchers
              ])
              @if (round($pr->pettyCashVouchers->sum('pivot.amount'), 2) !== round($pr->total_amt,2))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Petty Cash Voucher',
                    'url' => route('portal.petty-cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($pr->projectCashAdvance && $pr->type == 'pca' || $pr->cashAdvance && $pr->type == 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Petty Cash Voucher',
                    'url' => route('portal.petty-cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @elseif($pr->type !== 'pca' || $pr->type !== 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Petty Cash Voucher',
                    'url' => route('portal.petty-cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @endif
            @break
          @case('txv')
            @if(!empty($pr->telexVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Telex Voucher',
                // 'url' => route('portal.telex-vouchers.show', encrypt($pr->telexVoucher?->code)),
                'vouchers' => $pr->telexVouchers
              ])
              @if (round($pr->telexVouchers->sum('pivot.amount'), 2) != round($pr->total_amt,2))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Telex Voucher',
                    'url' => route('portal.telex-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($pr->projectCashAdvance && $pr->type == 'pca' || $pr->cashAdvance && $pr->type == 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Telex Voucher',
                    'url' => route('portal.telex-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @elseif($pr->type !== 'pca' || $pr->type !== 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Telex Voucher',
                    'url' => route('portal.telex-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @endif
            @break
          @case('wt')
            {{-- @if($currentStatus->name == 'WT File Uploaded' && $pr->hasWtFile())
              @include('_partials.forms.approve-entry', ['url' => route('portal.payment-requests.close', $cipher)])
            @endif
            @break --}}
            @if(!empty($pr->disbursementVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Disbursement Voucher',
                // 'url' => route('portal.vouchers.show', encrypt($pr->disbursementVoucher?->code)),
                'vouchers' => $pr->disbursementVouchers
              ])
              @if (round($pr->disbursementVouchers->sum('pivot.amount'), 2) != round($pr->total_amt,2))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Disbursement Voucher',
                    'url' => route('portal.vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($pr->projectCashAdvance && $pr->type == 'pca' || $pr->cashAdvance && $pr->type == 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Disbursement Voucher',
                    'url' => route('portal.vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @elseif($pr->type !== 'pca' || $pr->type !== 'ca')
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Disbursement Voucher',
                    'url' => route('portal.vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @endif
            @break
        @endswitch

        @if(!empty($pr->budgetAllocations->count()))
          @include('_particles.related-budget-allocations', [
            'model' => 'Payment Request',
            // 'url' => route('portal.cash-vouchers.show', encrypt($pr->cashVoucher->code)),
            'allocations' => $pr->budgetAllocations
          ])
        @endif

        @if($currentStatus->name == 'For Approval')
          @can('approver payment-requests')
            @if ($pr->isApprovalPolicyEnabled())
              @if ($pr->isAssignedApprover(auser()))
                @if ($pr->hasAlreadyActed(auser(), 'approver'))
                  <div class="card border-0 mb-3 border-success border-2">
                    <div class="card-body row m-1">
                      <div class="fs-5 text-success">
                        <i class="ti ti-check-circle"></i> You have already approved this document.
                      </div>
                    </div>
                  </div>
                @else
                  @include('_partials.forms.file-upload', [
                    // 'url' => route('portal.payment-requests.upload', $cipher),
                    'entity' => 'Payment Request',
                    'approveUrl' => route('portal.payment-requests.approve', $cipher),
                    'canProceed' => $pr->allApprovedReviewer(),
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
              @if ($pr->hasAlreadyActed(auser(), 'approver'))
                <div class="card border-0 mb-3 border-success border-2">
                  <div class="card-body row m-1">
                    <div class="fs-5 text-success">
                      <i class="ti ti-check-circle"></i> You have already approved this document.
                    </div>
                  </div>
                </div>
              @else
                @include('_partials.forms.file-upload', [
                  'entity' => 'Payment Request',
                  'approveUrl' => route('portal.payment-requests.approve', $cipher),
                ])
              @endif
            @endif
            
          @endcan

          @cannot('approver payment-requests')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif

        @if ($currentStatus->name !== 'Draft' && $pr->isApprovalPolicyEnabled())
          <!-- Approver List -->
          @livewire('core.document-trail.document-trail-list', [
            'reviewableType' => get_class($pr),
            'reviewableId' => $pr->id,
            'organizationId' => $pr->organization_id,
            'enableCreate' => $pr->allowsApprovalActions(['For Review', 'For Approval']),
            'enableRequest' => $pr->allowsApprovalActions(['For Review', 'For Approval']),
          ])
        @endif


        @if($currentStatus->name == 'Document Reviewed' && $pr->tax_code_id && $pr->paymentBreakdown?->ewt_status == 'pending')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <span><strong>Tax Code:</strong> {{ $pr->taxCode?->atc_entry }}</span>
              <span><strong>EWT Amount:</strong> {{ monefy($pr->paymentBreakdown?->ewt_amt, getCurrencySymbol()) }}</span>
              <form action="{{ route('portal.payment-requests.release', $cipher) }}" method="POST" enctype="multipart/form-data" id="entityUploadForm">
                @csrf
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label required">Tax Certificate File</div>
                    <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" required />
                    <span>Please upload file less than 5MB.</span>
                  </div>
                </div>
                <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">UPLOAD</button>
              </form>
            </div>
          </div>
        @endif

        @if($currentStatus->name == 'Closed' && auser()->type == 'deepend')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For Doc Review Requirements</label>
              @if($pr->paymentBreakdown)
                @include('_partials.displays.span-check', ['log' => 'PRF VAT Breakdown exists'])
                @if($pr->paymentBreakdown?->ewt_status == 'pending')
                  @include('_partials.displays.span-check', ['log' => 'PRF Tax Certificate is on-hand'])
                @else
                  @include('_partials.displays.span-x', ['log' => 'PRF Tax Certificate is pending..'])
                @endif
              @else
                @include('_partials.displays.span-x', ['log' => 'PRF VAT Breakdown does not exists'])
              @endif
            </div>
          </div>
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $pr
        ])

        <!-- Attach Category -->
        @livewire('core.category.attach-card', ['module' => $pr])

        @can('print payment-requests')
          @include('_particles.print-doc', ['tgi' => $hasImage ?? false, 'routePrefix' => 'payment-requests', 'cipher' => $cipher, 'documentType' => 'payment-requests'])
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Payment Request'])
      </div>
    </div>
  </div>
  @if($currentStatus->name == 'Closed')
    {{-- @include('portal.outflows.payment-requests.review') --}}
  @endif
  @if($currentStatus->name == 'Document Reviewed')
    @include('portal.outflows.payment-requests.review-details')
  @endif
  @if($currentStatus->name == 'EWT File Uploaded')
  @endif
</div>
@endsection

@section('vendor-scripts')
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
@endsection
