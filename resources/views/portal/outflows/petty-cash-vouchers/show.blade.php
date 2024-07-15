@extends('_layouts.portal')

@section('title', 'Petty Cash Voucher Details')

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
  @media only screen and (max-device-width: 600px),
	        only screen and (max-width: 600px) {
  .block{
					display: block !important;
					margin-bottom: 20px;
				}
      }

</style>
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
            @include('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $voucher])
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row d-flex justify-content-between">
              @include('_partials.displays.org-info', ['organization' => $organization])
              <div class="col-lg-6 col-md-4 col order-2 my-auto">
                <div class="d-flex">
                  <label class="form-label ms-2 me-3">To:</label>
                  <div class="col">
                    <strong>{{ strtoupper($voucher->payee?->entry) }}</strong>
                    <label class="form-label">
                      {{ $voucher->payee?->primaryAddress()?->entry_display }}
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col order-last my-auto">
                <h1 class="text-center">PETTY CASH VOUCHER</h1>
                <div class="form-group row">
                  <label class="form-label col-2 ms-2">No.</label>
                  <div class="col">
                    <b>PCV{{ $voucher->code }}</b>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-2 ms-2">Date: </label>
                  <div class="col">
                    <strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong>
                  </div>
                </div>
              </div>
            </div>
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-8">Particulars:</th>
                  <th class="col-md-4 text-end">Amount:</th>
                </tr>
              </thead>
                @foreach($voucher->pettyCashItems as $cashItem)
                <tr>
                  <td class="p-2">{{ $cashItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($cashItem->amt, getDocSymbol($cashItem)) }}</span></td>
                </tr>
                @endforeach
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong></span></td>
                </tr>
            </table>

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Approved For Payment By:</label>
                        <strong>
                          {{ $voucher->approvedPaymentBy?->name ?? $voucher->payment_approver }}
                        </strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Released Payment By: </label>
                        <strong>{{ $voucher->releasedPaymentBy?->name ?? $voucher->payment_releaser }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td class="text-end">
                        <label class="form-label">Received Payment By: </label>
                        <strong>{{ $voucher->receivedPaymentBy?->full_name ?? $voucher->payment_receiver }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            <div class="row d-flex justify-content-center">
              @include('_partials.signatories.show-page', ['entry' => $voucher])
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        @if($voucher->status == 'draft')
          @include('_particles.outflows-cta.pr-draft',[
            'entry' => $voucher,
            'edit_url' => route('portal.petty-cash-vouchers.edit',$cipher),
            'submit_url'=> route('portal.petty-cash-vouchers.submit',$cipher)
          ])
        @endif

        @if($voucher->status == 'submitted')
          @include('_partials.forms.file-upload', [
            'url' => (! $voucher->hasFormFile()) ? route(userside(). '.petty-cash-vouchers.upload', $cipher) : null,
            'entity' => 'Petty Cash Voucher',
            'approveUrl' => route(userSide().'.petty-cash-vouchers.upload', $cipher),
          ])
        @endif

        @if($voucher->payment_request_id)
          @if($voucher->paymentRequest?->type == 'ca')
            @include('_particles.related-ca', [
              'side' => 'portal',
              'ca' => $voucher->paymentRequest?->cashAdvance
            ])
          @endif

          @if($voucher->paymentRequest?->type == 'pca')
            @include('_particles.related-pca', [
              'side' => 'portal',
              'ca' => $voucher->paymentRequest?->projectCashAdvance
            ])
          @endif
          @include('_particles.related-prf', [
            'side' => 'portal',
            'pr' => $voucher->paymentRequest
          ])
        @else
          @if($voucher->status == 'uploaded' || $voucher->status == 'approved')
            @include('_partials.forms.prf-create', [
              'side' => 'portal',
              'entry' => $voucher,
              'model_type' => encrypt("PettyCashVoucher")
            ])
          @endif
        @endif

        @if($voucher->status == 'uploaded' && $voucher->paymentRequest)
            @include('_partials.forms.approve-entry', ['url' => route('portal.petty-cash-vouchers.approve', $cipher)])
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ])

        @can('print petty-cash-vouchers')
          @include('_particles.print-doc')
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Petty Cash Voucher'])
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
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
