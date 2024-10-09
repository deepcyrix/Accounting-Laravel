@extends('_layouts.portal')

@section('title', 'Telex Voucher Details')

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
          <div class="card-body scroll  p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row d-flex justify-content-end">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                <h1>TELEX VOUCHER</h1>
              </div>
            </div>
            <div class="row d-flex justify-content-between mb-3">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4 d-flex flex-row">
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">Paid to:</label>
                    <label class="form-label">Address:</label>
                  </div>
                  <div class="d-flex flex-column ms-2">
                    <label class="form-label"><strong>{{ strtoupper($voucher->payee?->entry) }}</strong></label>
                    <label for="" class="form-label"><strong>{{ $voucher->address }}</strong></label>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">No.</label>
                    <label class="form-label">Date: </label>
                  </div>
                  <div class="d-flex flex-column ms-2">
                    <label class="form-label"><strong>{{ $voucher->code }}</strong></label>
                    <label class="form-label"><strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong></label>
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
                @foreach($voucher->telexItems as $telexItem)
                <tr>
                  <td class="p-2">{{ $telexItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($telexItem->amt, getDocSymbol($telexItem)) }}</span></td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong></span></td>
                </tr>
              </tfoot>
            </table>

            <div class="row">
              <div class="col-5">
                {{-- <div class="mb-3">
                  <input type="text" class="form-control form-control-sm">
                  <label class="form-label text-center">Approver</label>
                </div> --}}
              </div>
              <div class="col-7">
                <p>
                    RECEIVED from
                    <strong>{{ strtoupper($organization->name) }}</strong>
                    the amount of
                    <strong>{{ strtoupper(wordify($voucher->total_amt)) }} ONLY</strong>
                    (<strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong>)
                    in full payment of amount describe above.
                    <br>
                    By: <strong>{{ $voucher->receiver }}</strong>
                </p>
              </div>
            </div>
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
            'edit_url' => route('portal.telex-vouchers.edit',$cipher),
            'submit_url'=> route('portal.telex-vouchers.submit',$cipher)
          ])
        @endif

        @if($voucher->status == 'submitted')
          @can('approver telex-vouchers')
            @include('_partials.forms.file-upload', [
              // 'url' => (! $voucher->hasFormFile()) ? route(userside(). '.telex-vouchers.upload', $cipher) : null,
              'entity' => 'Telex Voucher',
              'approveUrl' => route(userSide().'.telex-vouchers.approve', $cipher),
            ])
          @endcan
          @cannot('approver telex-vouchers')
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
              'ca' => $voucher->paymentRequest?->projectCashAdvance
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
              'mop' => 'Telex Voucher',
              'model_type' => encrypt("TelexVoucher"),
              'paymentRequests' => $paymentRequests,
            ])
          @endif
        @endif

        @if($voucher->status == 'uploaded' && $voucher->paymentRequests->count() > 0)
            @include('_partials.forms.approve-entry', [
              'url' => route('portal.telex-vouchers.close', $cipher)
            ])
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ])

        @can('print telex-vouchers')
          @include('_particles.print-doc')
        @endcan
        @include('_partials.displays.activity-log', [
          'activities' => $activities, 'entity' => 'Telex Voucher'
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
