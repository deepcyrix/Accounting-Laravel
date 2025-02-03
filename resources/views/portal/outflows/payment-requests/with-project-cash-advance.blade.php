@extends('_layouts.portal')

@section('title', 'New Payment Request From Project Cash Advance')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.solarform-style')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="prf-form" class="needs-validation" novalidate action="{{ route('portal.payment-requests.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="card-body p-3">
                @include('_partials.displays.org-info', ['organization' => $organization])
                <section id="doc-title">
                  <h1 class="text-center">PAYMENT REQUEST FORM</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>PRF No.
                      <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                    </strong>
                </div>
                </section>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table table-bordered table-vcenter" style="border-color:black;">
                        <tbody>
                          <tr>
                            <td class="col-4 trlabel ps-2">Related PCALF Entry:</td>
                            <td class="col-8 p-1">
                              <input type="hidden" name="project_cash_advance_id" value="{{ $model->id }}">
                              <a href="{{ route('portal.project-cash-advances.show', encrypt($model->code)) }}" ><i class="ti ti-external-link me-1"></i>{{ $model->code }}</a>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Requested By:</td>
                            <td class="col-8 ps-2">
                              <input type="hidden" name="requestor" value="{{ $model->requestor }}">
                              {{ $model->requestor }}
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Request Date:</td>
                            <td class="col-8 p-1">
                              <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" size="40" required value="{{ old('request_date', date('Y-m-d')) }}">
                              @error('request_date')
                                <span class="invalid-feedback" role="alert">
                                  <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                              @include('_partials.validation', [
                                'invalid' => 'enter request date'
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Type of Request:<br><i>(Select One)</i></td>
                            <td class="col-8 trstrong p-1" id="rtype_conf">
                              <table>
                                <tbody>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="caid" name="request_type" @checked(old('request_type') == 'ca') value="ca" disabled>
                                      <label for="caid">Cash Advance (For Liquidation)</label>
                                    </td>
                                    <td class="ps-1">
                                      <input class="cb-custom me-1" type="radio" id="invp" name="request_type" @checked(old('request_type') == 'ip') value="ip" disabled>
                                      <label for="invp">Invoice Payment</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="brid" name="request_type" @checked(old('request_type') == 'pca') value="pca" checked readonly required>
                                      <label for="brid">Project Cash Advance (For Liquidation)</label>
                                    </td>
                                    <td class="ps-1">
                                      <input class="cb-custom me-1" type="radio" id="reid" name="request_type" @checked(old('request_type') == 're') value="re" disabled>
                                      <label for="reid">Reimbursement</label>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Mode of Payment:<br><i>(Select One)</i></td>
                            <td class="col-8 trstrong p-1">
                              <table>
                                <tbody>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="cpid" name="mop" @checked(old('mop', 'cav') == 'chv') value="chv" required>
                                      <label for="cpid">Check Payment</label>
                                    </td>
                                    <td class="ps-3">
                                      <input class="cb-custom me-1" type="radio" id="cvid" name="mop" @checked(old('mop', 'cav') == 'cav') value="cav" checked required>
                                      <label for="cvid">Cash Payment</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="pcvid" name="mop" @checked(old('mop', 'cav') == 'pcv') value="pcv" required>
                                      <label for="pcvid">Petty Cash Voucher</label>
                                    </td>
                                    <td class="ps-3">
                                      <input class="cb-custom me-1" type="radio" id="wtid" name="mop" @checked(old('mop', 'cav') == 'wt') value="wt" required>
                                      <label for="wtid">Disbursement Voucher</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="txvid" name="mop" @checked(old('mop', 'cav') == 'txv') value="txv" required>
                                      <label for="txvid">Telex Voucher</label>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                            <td class="col-8 ps-2">
                              <input type="hidden" name="purpose" value="{{ $model->purpose }}">
                              {{ $model->purpose }}
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Payment Required Date:</td>
                            <td class="col-8 p-1">
                              <input type="date" class="form-control @error('req_payment_date') is-invalid @enderror" name="req_payment_date" size="40" required value="{{ old('req_payment_date', date('Y-m-d')) }}">
                              @error('req_payment_date')
                                <span class="invalid-feedback" role="alert">
                                  <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                              @include('_partials.validation', [
                                'invalid' => 'enter required date'
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                            <td class="col-8 p-1">
                              @include('_partials.forms.fields.vendors-dropdown')
                            </td>
                          </tr>
                          <tr style="display: none;" id="budget-portion">
                            <td class="col-4 trlabel ps-2">Budget Description and Breakdown:</td>
                            <td class="col-8 m-0 pb-1 pt-1">
                              <div class="row">
                                <div class="col-5 fw-bold">Budget Item</div>
                                <div class="col-5 fw-bold">Purpose</div>
                                <div class="col-2 fw-bold text-end">Amount</div>
                              </div>
                              <hr class="m-0 mt-0">
                              @foreach($model->liquidations as $lq)
                              <div class="row">
                                <div class="col-5">{{ $lq->budget_item }}</div>
                                <div class="col-5">{{ $lq->purpose }}</div>
                                <div class="col-2 text-end">{{ monefy($lq->budget_amt, getDocSymbol($lq)) }}</div>
                              </div>
                              @endforeach
                              <hr class="m-0 mt-0">
                              <div class="row">
                                <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                                <div class="col-3 text-end" style="border-bottom-style: double;">
                                  {{ monefy($model->budget_amt, getDocSymbol($model)) }}
                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                            <td class="col-8 p-1">
                              <textarea class="form-control" data-bs-toggle="autosize" id="spec_ins" name="instructions" placeholder="Write special instructions here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{ old('instructions') }}</textarea>
                            </td>
                          </tr>
                          {{-- <tr>
                            <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                            <td class="col-8 p-1">
                              @include('_partials.forms.fields.projects-dropdown')
                            </td>
                          </tr> --}}
                          <input type="hidden" name="status" value="draft" id="prf_status">
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                @include('_partials.signatories.create-page')
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        @include('_partials.form-group-buttons', [
          'submitText' => 'Save for Printing',
          'submitIcon' => 'printer'
        ])
      </div>
    </div>
  </div>
@endsection

@section('modals')
@include('_partials.modals.confirm', [
    'modalId' => 'modal-remove-repeater-item',
    'modalTitle' => 'You are about to remove this signatory',
    'subline' => 'Are you sure you want to remove this item?',
    'submitBtnId' => 'remove-signatory',
    'submitBtnLabel' => 'Remove Signatory',
    'center' => false
  ])

  @include('_partials.modals.confirm', [
    'modalId' => 'modal-confirm',
    'modalTitle' => 'Your changes are not yet saved',
    'subline' => 'Are you sure you want to exit without saving your changes?',
    'submitBtnId' => 'exit-nosave',
    'submitBtnLabel' => 'Exit without saving',
    'center' => true
  ])
  @include('_partials.modals.vendor-create')
  @include('_partials.modals.project-create')
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@include('_partials.modals.vendor-create-js')
@include('_partials.modals.project-create-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'payment-requests'
])
@include('_partials.jshelpers.currency-format-js')

<script type="text/javascript">
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  @if ($model->liquidations->count() > 0)
    $('#budget-portion').show();
  @endif
</script>
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      document.getElementById('prf-form').reset();
    });
    $('#draft-btn').click(function() {
      $('#prf_status').val('draft');
      document.getElementById('prf-form').dispatchEvent(new Event('submit'));
    });
    $('#submit-btn').click(function() {
      $('#prf_status').val('submitted');
      document.getElementById('prf-form').dispatchEvent(new Event('submit'));
    });
  </script>
@endsection
