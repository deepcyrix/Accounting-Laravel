@extends('_layouts.portal')

@section('title', 'Check Voucher Details')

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
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row">
              <div class="col-8 my-auto">
                <div class="form-group my-auto">
                  <div class="row mb-2">
                    <div class="d-flex">
                      <label class="form-label ms-2 me-3">Payee:</label>
                      <div class="col">
                        <strong>{{ strtoupper($voucher->payee?->entry) }}</strong>
                        <label class="form-label">
                          {{ $voucher->payee?->primaryAddress()?->entry_display }}
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <h2 class="text-uppercase">Check Voucher</h2>
                <div class="form-group row">
                  <label class="form-label col-2">No.:</label>
                  <div class="col">
                    <strong>{{ $voucher->code }}</strong>
                  </div>
                </div>
                <div class="form-group mb-3 row">
                  <label class="form-label col col-2">Date: </label>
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
              <tbody>
                @foreach($voucher->checkItems as $checkItem)
                  <tr>
                    <td class="p-2">{{ $checkItem->name }}</td>
                    <td class="p-2 text-end"><span style="float:right;">{{ monefy($checkItem->amt, getDocSymbol($checkItem)) }}</span></td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2 text-end fw-bold"><span style="float:right;">{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</span></td>
                </tr>
              </tfoot>
            </table>

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                </td>
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">PESOS:</label>
                    <label class="form-label">Bank:</label>
                    <label class="form-label">Check No.:</label>
                    <label class="form-label">Check Date:</label>
                    <label class="form-label me-3">Received Payment By:</label>
                  </div>
                  <div class="d-flex flex-column">
                    <strong class="text-start mb-2">{{ strtoupper(wordify($voucher->total_amt)) }}</strong>
                    <strong class="text-start mb-2">{{ $voucher->bank->name }}</strong>
                    <strong class="text-start mb-2">{{ $voucher->check_num }}</strong>
                    <strong class="text-start mb-2">{{ date('M d, Y', strtotime($voucher->check_date)) }}</strong>
                    <strong class="text-start mb-2">{{ strtoupper($voucher->receiver) }}</strong>
                  </div>
                </div>
              </tr>
            </table>
            <!--DOCUMENT STAMP COMPONENT -->
            @if($voucher->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $voucher
              ])
            @endif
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
            'edit_url' => route('portal.check-vouchers.edit',$cipher),
            'submit_url'=> route('portal.check-vouchers.submit',$cipher)
          ])
        @endif

        @if($voucher->status == 'submitted')
          @can('approver check-vouchers')
            @include('_partials.forms.file-upload', [
              // 'url' => (! $voucher->hasFormFile()) ? route(userside(). '.check-vouchers.upload', $cipher) : null,
              'entity' => 'Check Voucher',
              'approveUrl' => route(userSide().'.check-vouchers.approve', $cipher),
            ])
          @endcan
          @cannot('approver check-vouchers')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif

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
          @if($voucher->status == 'uploaded' || $voucher->status == 'approved')
            @include('_partials.forms.prf-attach', [
              'side' => 'portal',
              'entry' => $voucher,
              'mop' => 'Check Payment',
              'model_type' => encrypt("CheckVoucher"),
              'paymentRequests' => $paymentRequests,
            ])
          @endif
        @endif

        @if($voucher->status == 'uploaded' && $voucher->paymentRequests->count() > 0)
            @include('_partials.forms.approve-entry',[
              'url' => route('portal.check-vouchers.close', $cipher)
            ])
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ])

        @can('print check-vouchers')
          @include('_particles.print-doc')
        @endcan
        @include('_partials.displays.activity-log', [
          'activities' => $activities, 'entity' => 'Check Voucher'
        ])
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
