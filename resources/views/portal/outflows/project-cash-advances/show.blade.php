@extends('_layouts.portal')

@section('title', 'Project Cash Advance Details')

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
  @include('_partials.modals.replacepd', ['entity' => 'Media File'])
  @include('_partials.modals.rename')
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
        <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
            @include('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $advanceEntry])
        </div>
        </div>
        <!-- /statuses -->
        @include('portal.outflows.project-cash-advances.document')
        <div class="col-md-12 col-lg-3">
          <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
            @include('_partials.error-alert')
            @include('_partials.warning-alert')
            @include('_partials.danger-alert')
            @include('_partials.info-alert')
          </div>
        <div class="col-md-6 col-lg-12">
          @if($advanceEntry->status == 'draft')
            @include('_particles.outflows-cta.pca-draft', ['side' => 'portal'])
          @endif

        @if($advanceEntry->liquidations()->whereNotNull('actual_amt')->count() > 0)
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <label class="form-label">For CALF Closing Requirements</label>
                @include('_partials.displays.span-check', ['log' => 'Payment Request exists'])
                @if($advanceEntry->reimbursement || $advanceEntry->cashReturn || $advanceEntry->variance_value == 0)
                  @include('_partials.displays.span-check', ['log' => 'Cash Return/Reimbursement exists'])
                @else
                  @include('_partials.displays.span-x', ['log' => 'Cash Return/Reimbursement does not exist'])
                @endif
              </div>
            </div>
          @endif

          @if($advanceEntry->status == 'liquidated' && $advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed' && $advanceEntry->liquidations->whereNotNull('actual_amt')->count() > 0)
            @if($advanceEntry->reimbursement || $advanceEntry->cashReturn || $advanceEntry->variance_value == 0)
              @include('_partials.forms.approve-entry', [
              'url' => route('portal.project-cash-advances.close', $cipher)
                ])
              @endif
            @else
              @if($advanceEntry->status == 'uploaded')
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <label class="form-label">For Liquidation Requirements</label>
                    @if($advanceEntry->paymentRequest)
                      @include('_partials.displays.span-check', ['log' => 'Payment Request exists'])
                      @if($advanceEntry->paymentRequest->status != 'Closed')
                        @include('_partials.displays.span-x', ['log' => 'Payment Request is not yet closed'])
                        @include('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Payment Request is closed'])
                        @include('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Payment Request does not exist'])
                    @endif
                  </div>
                </div>
              @endif
            @endif

            @if($advanceEntry->payment_request_id)
              @include('_particles.related-prf', [
                'side' => 'portal',
                'prs' => collect([$advanceEntry->paymentRequest])
              ])
            @else
              @if($advanceEntry->status == 'uploaded')
                @include('_partials.forms.prf-create', [
                  'side' => 'portal',
                  'entry' => $advanceEntry,
                  'model_type' => encrypt("ProjectCashAdvance")
                ])
              @endif
            @endif

            @if($advanceEntry->status == 'submitted')
              @can('approver project-cash-advances')
                @include('_partials.forms.file-upload', [
                  // 'url' => route('portal.project-cash-advances.upload', $cipher),
                  'entity' => 'Project Cash Advance',
                  'approveUrl' => route('portal.project-cash-advances.approve', $cipher),
                ])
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

            @if($advanceEntry->liquidations()->whereNotNull('actual_amt')->count() > 0)
              @include('_partials.forms.cash-end', ['ca' => $advanceEntry, 'type' => 'pca' , 'side' => 'portal'])
            @endif

            {{-- @if($advanceEntry->status == 'uploaded') --}}
                @if($advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed')
                @if($advanceEntry->status == 'uploaded' || $advanceEntry->status == 'liquidated')
                @if(empty($advanceEntry->reimbursement) && empty($advanceEntry->cashReturn))
                  <div class="card border-0 mb-3">
                    <div class="card-body row m-1">
                      <div class="d-grid gap-2">
                        @php
                          $liquidation_url = route('portal.project-cash-advances.liquidize', $cipher);
                          if ($advanceEntry->status == 'liquidated') {
                            $liquidation_url = route('portal.project-liquidations.edit', $cipher);
                          }
                        @endphp
                        <a id="attach-liquidation-link" href="{{ $liquidation_url }}" class="btn btn-outline-primary mb-1">
                          <i class="ti ti-layout-grid-add icon"></i> 
                          <span>
                            {{ $advanceEntry->status == 'liquidated'? 'Edit':'Attach' }} Liquidation
                          </span>
                        </a>
                      </div>
                    </div>
                  </div>
                @endif
                @endif
                @endif
            {{-- @endif --}}

            @include('_partials.multiple-uploads', [
              'folder' => 'Outflows',
              'model' => $advanceEntry
            ])

        @can('print project-cash-advances')
          @include('_particles.print-doc', ['tgi' => $hasImage ?? false, 'routePrefix' => 'project-cash-advances', 'cipher' => $cipher])
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Project Cash Advance'])
        </div>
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
    $(document).ready(function() {
      $('#entity-replacepd').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          uuid = link.data('uuid'),
          modal = $(this);

          $('#replacepd-btn').on('click', function () {
            $('#file-inputpd-' + uuid).click();
          });

          $('#file-inputpd-' + uuid).on('change', function () {
              $('#replacementpd-form-' + uuid).submit();
          });
      });
    });
  </script>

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
