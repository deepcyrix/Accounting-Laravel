@extends('_layouts.portal')

@section('title', 'New Acknowledgement Receipt')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<style>
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  #doc-title h1 {
    font-weight: 800;
  }
  #ack-footer {
    border-top: 2px dotted grey;
    color: grey;
  }
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form class="needs-validation source-item py-sm-1" novalidate id="ar-form" action="{{ route('portal.acknowledgement-receipts.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="card" id="form-printable">
          <div class="card-body px-4">
            @include('_partials.displays.org-info', ['organization' => $organization])
              <p align="center" style="margin:0 50px; ">&nbsp;</p>
              <section id="doc-title">
                <h1 class="text-center">ACKNOWLEDGEMENT RECEIPT</h1>
                <div id="doc-id" class="text-center mb-3">
                  <strong>AR No.
                    <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                  </strong>
                </div>
              </section>
              <p align="center" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Received from <input type="text" name="received_from" value="{{ old('received_from') }}" placeholder="received from" class="form-control d-inline mb-2" style="width: 40%" required>@include('_partials.validation', ['invalid' => 'enter where you received from',])
              the total amount of <span>
                <input class="maskedInput form-control d-inline" id="budget-amount" data-hidden-input="amount" min="1" placeholder="Amount" required oninput="checkZero(this)" style="width: 33%" step="0.01"/>
                <input type="hidden" id="amount" data-bind='value: amount' name="amount" value="{{ old('amount') }}" />
                ( <span><select class="form-control mb-2 d-inline selectDrop" name="bank_id" style="width: 38%" required>
                <option selected value="" disabled>Select Bank...</option>
                @foreach($banks as $bank)
                  <option value="{{ $bank->id }}" @selected(old('bank_id') == $bank->id)>{{ $bank->name }}</option>
                @endforeach
              </select>@include('_partials.validation', ['invalid' => 'select your bank'])</span> <span><input type="text" value="{{ old('branch') }}" name="branch" placeholder="bank branch" class="form-control  d-inline" style="width: 32%" required>@include('_partials.validation', ['invalid' => 'enter bank branch'])</span> <span># <input type="text" value="{{ old('reference') }}" name="reference" placeholder="reference number" class="form-control  d-inline" style="width: 25%" required>@include('_partials.validation', ['invalid' => 'enter reference#'])</span>) received on <span><input type="date" name="received_date" value="{{ old('received_date', date('Y-m-d')) }}" class="form-control  d-inline" style="width: 15%" required>@include('_partials.validation', ['invalid' => 'enter the date received on'])</span>representing the payment of: </p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:75px"> <input type="text" name="terms" value="{{ old('terms') }}" placeholder="Write terms.." class="form-control  d-inline" style="width: 80%" required> @include('_partials.validation', ['invalid' => 'enter term'])</p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">for <input type="text" name="purpose" value="{{ old('purpose') }}" placeholder="Write purpose.." class="form-control  d-inline" style="width: 80%" required> @include('_partials.validation', ['invalid' => 'enter your purpose'])</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Received by:</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">_______________________</p>
              <p align="left" style="margin:0 50px; ">
                <input type="text" value="{{ old('receiver') }}" name="receiver"  placeholder="receiver" class="form-control  d-inline" style="width: 25%" required>
                @include('_partials.validation', ['invalid' => 'enter the receiver'])
              </p>
              <p align="left" style="margin:0 50px; ">
                <input type="text" value="{{ old('receiver_position') }}" name="receiver_position" placeholder="position" class="form-control  d-inline" style="width: 25%" required>
                @include('_partials.validation', ['invalid' => 'enter position'])
              </p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:20px 50px; ">Date Received: <input type="date" name="received_date" value="{{ old('received_date', date('Y-m-d')) }}" class="form-control  d-inline" style="width: 15%" required>@include('_partials.validation', ['invalid' => 'enter the date received'])</p>
              <font face="Bookman Old Style" size="2">
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              </font>
              <section id="ack-footer">
                <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
              </section>
          </div>
          <div class="row d-flex justify-content-center text-center px-3">
            @include('_partials.signatories.create-page')
          </div>
        </div>
        <input type="hidden" name="status" value="Draft" id="status">
        </form>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        @include('_partials.form-group-buttons', ['hasKnockout' => true, 'submitText' => 'Save as Pending'])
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
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{ asset('doi/js/vendors/jquery.repeater.min.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.amount-masking-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'acknowledgement-receipts'
])
<script type="text/javascript" defer>
  $('.selectDrop').select2({
    dropdownAutoWidth: true,
    width: '38%',
  });
</script>
<script type="text/javascript">
var AckModel = function(amount) {
    var self = this;
    self.flashAlert = function (msg, type = 'error') { flashAlert(msg, type) }
    self.amount = ko.observable(amount ?? undefined);
    self.draftForm = function () {
      $('#status').val('Draft')
      if(self.amount() > 0){
        document.getElementById('ar-form').dispatchEvent(new Event('submit'));
      } else {
        self.flashAlert('Invalid amount should be greater than zero.')
      }
    }
    self.submitForm = function() {
      $('#status').val('Pending')
      if(self.amount() > 0){
        document.getElementById('ar-form').dispatchEvent(new Event('submit'));
      } else {
        self.flashAlert('Invalid amount should be greater than zero.')
      }
    }

    self.resetForm = function(){
      document.getElementById('ar-form').reset();
    }
};
@if (old('amount'))
  ko.applyBindings(new AckModel({{ old('amount') }}));
@else
  ko.applyBindings(new AckModel());
@endif
</script>
@endsection
