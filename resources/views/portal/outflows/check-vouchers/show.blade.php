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
                     <label class="form-label my-auto text-uppercase me-3">Payee: </label>
                      <strong>{{ strtoupper($voucher->payee?->entry) }}</strong>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <h2 class="text-center text-uppercase">Check Voucher</h2>
                <div class="form-group row">
                  <label class="form-label col-2">No.:</label>
                  <div class="col">
                    <strong>{{ $voucher->code }}</strong>
                  </div>
                </div>
                <div class="form-group row">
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
                    <td class="p-2 text-end"><span style="float:right;">{{ monefy($checkItem->amt) }}</span></td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2 text-end fw-bold"><span style="float:right;">{{ monefy($voucher->total_amt) }}</span></td>
                </tr>
              </tfoot>
            </table>
            {{-- <div class="form-label mb-2">Distrubution of  Amount:</div> --}}

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">

                        {{-- <table class="table table-bordered table-hover">
                          <thead>
                            <tr>
                              <th class="col">Account Title</th>
                              <th class="col">Debit</th>
                              <th class="col">Credit</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($voucher->checkDistributions as $cd)
                            <tr>
                              <td>{{ $cd->acct_title }}</td>
                              <td class="text-end">{{ $cd->debit > 0? monefy($cd->debit):'' }}</td>
                              <td class="text-end">{{ $cd->credit > 0? monefy($cd->credit):'' }}</td>
                            </tr>
                            @endforeach
                          </tbody>
                          <tfoot>
                            <tr>
                              <td class="text-end">Total</td>
                              <td class="text-end">{{ monefy($voucher->total_debit) ?? '' }}</td>
                              <td class="text-end">{{ monefy($voucher->total_credit) ?? '' }}</td>
                            </tr>
                          </tfoot>
                        </table> --}}

                </td>

                  <!-- <div class="form-group row">
                    <label class="form-label col-auto">PESOS:</label>
                    <div class="col">
                      <strong>{{ strtoupper(wordify($voucher->total_amt)) }}</strong>
                    </div>
                  </div>
                  <div class="d-flex">

                  </div>
                  <div class="form-group row">
                    <label class="form-label col-auto">Bank:</label>
                    <div class="col" >
                      <strong>{{ $voucher->bank->name }}</strong>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="form-label col-auto">Check No.:</label>
                    <div class="col">
                      <strong>{{ $voucher->check_num }}</strong>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label col-auto">Received Payment By:</label>
                    <strong>{{ strtoupper($voucher->receiver) }}</strong>
                  </div> -->
                  <div class="d-flex">
                    <div class="d-flex flex-column">
                      <label class="form-label">PESOS:</label>
                      <label class="form-label">Bank:</label>
                      <label class="form-label">Check No.:</label>
                      <label class="form-label me-3">Received Payment By:</label>
                    </div>
                    <div class="d-flex flex-column">
                      <strong class="text-start mb-2">{{ strtoupper(wordify($voucher->total_amt)) }}</strong>
                      <strong class="text-start mb-2">{{ $voucher->bank->name }}</strong>
                      <strong class="text-start mb-2">{{ $voucher->check_num }}</strong>
                      <strong class="text-start mb-2">{{ strtoupper($voucher->receiver) }}</strong>
                    </div>
                  </div>


              </tr>
            </table>

            {{-- <div class="row">
              <div class="col-lg-6 col-sm-12">
                @if($voucher->checkDistributions()->count() > 0)
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th class="col-md-8">Account Title:</th>
                      <th class="col">Debit</th>
                      <th class="col">Credit</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($voucher->checkDistributions as $cd)
                    <tr>
                      <td>{{ $cd->acct_title }}</td>
                      <td class="text-end">{{ $cd->debit > 0? monefy($cd->debit):'' }}</td>
                      <td class="text-end">{{ $cd->credit > 0? monefy($cd->credit):'' }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <td class="text-end">Total</td>
                      <td class="text-end">{{ monefy($voucher->total_debit) ?? '' }}</td>
                      <td class="text-end">{{ monefy($voucher->total_credit) ?? '' }}</td>
                    </tr>
                  </tfoot>
                </table>
                @endif
              </div>
              <div class="col-lg-6 col-sm-12 ps-3">
                <div class="form-group row">
                  <label class="form-label col-3">PESOS</label>
                  <div class="col-lg-9 col-sm-12">
                    <strong>{{ strtoupper(wordify($voucher->total_amt)) }}</strong>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-3">Bank</label>
                  <div class="col-lg-9 col-sm-12" >
                    <strong>{{ $voucher->bank->name }}</strong>
                  </div>

                  <label class="form-label col-3">Check No.</label>
                  <div class="col-lg-9 col-sm-12">
                    <strong>{{ $voucher->check_num }}</strong>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Received Payment By:</label>
                  <strong>{{ strtoupper($voucher->receiver) }}</strong>
                </div>
              </div>
            </div> --}}

            {{-- <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Prepared By:</label>
                        <strong>{{ $voucher->creator->full_name }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Certified Correct By: </label>
                        @if($voucher->reviewed_date)
                        <strong>{{ $voucher->reviewer->full_name }}</strong>
                        @endif
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>

                    <tr>
                      <td>
                        <label class="form-label">Approved By: </label>
                        @if($voucher->approved_date)
                        <strong>{{ $voucher->approved_by }}</strong>
                        @endif
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table> --}}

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
          @include('_partials.forms.file-upload', [
            'entity' => 'Check Voucher',
            'url' => route('portal.check-vouchers.upload', $cipher)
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
              'model_type' => encrypt("CheckVoucher")
            ])
          @endif
        @endif

        @if($voucher->status == 'uploaded' && $voucher->paymentRequest)
          @if($voucher->creator_id == auser()->id)
            @include('_partials.forms.approve-entry',[
              'url' => route('portal.check-vouchers.approve', $cipher)
            ])
          @endif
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
