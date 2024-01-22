@extends('_layouts.deep')

@section('title', 'Edit Acknowledgement Receipt')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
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
  h1.doc-title {
    font-weight: 800;
  }
  #ack-code {
    font-size: 1.2em;
    font-weight: 500;
  }
  #ack-rep-body {
    padding: 0 4em;
  }
  #ack-footer {
    border-top: 2px dotted grey;
    color: grey;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form class="needs-validation source-item py-sm-1" novalidate id="ar-form" action="{{ route('deep.acknowledgement-receipts.update', encrypt($receipt->code)) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card" id="form-printable">
          <div class="card-body px-4">
            @include('_partials.displays.org-info', ['organization' => $organization])
              <section id="doc-header" class="text-center pb-3">
                <h1 class="doc-title">ACKNOWLEDGEMENT RECEIPT</h1>
                <div id=""><strong>AR No. <u>{{ $receipt->code }}</u></strong></div>
              </section>
              <p align="left" style="margin:0 50px; ">Received from <input type="text" name="received_from" value="{{ $receipt->received_from }}" placeholder="received from" class="form-control form-control-sm d-inline" style="width: 40%" required> the total amount of <input type="number" step="0.1" min="0" name="amount" data-bind='value: amount' placeholder="amount" class="form-control form-control-sm d-inline" style="width: 33%" required> ( <select class="form-control form-control-sm d-inline" name="bank_id" style="width: 38%">
                <option selected disabled>Select..</option>
                @foreach($banks as $bank)
                  <option value="{{ $bank->id }}" {{ $bank->id == $receipt->bank_id? 'selected':'' }}>{{ $bank->name }}</option>
                @endforeach
              </select> <input type="text" name="branch" value="{{ $receipt->branch }}" placeholder="bank branch" class="form-control form-control-sm d-inline" style="width: 32%"> # <input type="text" name="reference" value="{{ $receipt->reference }}" placeholder="reference number" class="form-control form-control-sm d-inline" style="width: 25%">) received on <input type="date" name="received_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm d-inline" style="width: 15%" required> representing the payment of: </p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:75px"> <input type="text" name="terms" value="{{ $receipt->terms }}" placeholder="Write terms.." class="form-control form-control-sm d-inline" style="width: 80%"> </p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">for <input type="text" name="purpose" value="{{ $receipt->purpose }}" placeholder="Write purpose.." class="form-control form-control-sm d-inline" style="width: 80%"> </p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Received by:</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">_______________________</p>
              <p align="left" style="margin:0 50px; ">
                <input type="text" name="receiver" value="{{$receipt->receiver}}" placeholder="receiver" class="form-control form-control-sm d-inline" style="width: 25%" required>
              </p>
              <p align="left" style="margin:0 50px; "><input type="text" name="receiver_position" value="{{$receipt->receiver_position}}" placeholder="position" class="form-control form-control-sm d-inline" style="width: 25%">
              </p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:20px 50px; ">Date Received: <input type="date" name="received_date" value="{{ date('Y-m-d', strtotime($receipt->received_date)) }}" class="form-control form-control-sm d-inline" style="width: 15%" required></p>
              <font face="Bookman Old Style" size="2">
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              </font>
              <section id="ack-footer">
                <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
              </section>
          </div>
          <div class="row d-flex justify-content-center text-center px-5">
            @include('_partials.signatories.create-page')
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <button class="btn btn-outline-primary" data-bind='click: submitForm'><i class="ti ti-send icon"></i> <span data-bs-toggle="tooltip" title="Save Acknowledgement Receipt" data-bs-placement="top">Update</span></button>
                <button data-bind='click: resetForm' class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
              </div>
            </div>
          </div>
        </div>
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
@include('_partials.validation-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'acknowledgement-receipts',
  'entry' => $receipt->id,
  'modelClass' => get_class($receipt)
])
<script type="text/javascript">
var AckModel = function() {
    var self = this;
    var serverData = @json($receipt);

    self.amount = ko.observable(serverData.amount);
    self.submitForm = function() {
      if(self.amount() > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $("#ar-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
var errorToast = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
            <div class="d-flex">
            <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
            </div>
            <div id="error-msg" class="error-msg">
              Invalid amount should be greater than zero.
            </div>
            </div>
            <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
     $('#alert-con').append(errorToast);       }
    }

    self.resetForm = function(){
      Swal.fire({
        title: "Are you sure to reset form?",
        text: "You will lose unsaved changes..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, reset!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
        }).then(function(result) {
        if (result.value) {
          toastr.success('Form Reset!', 'Success!', { "progressBar": true });
          $("#ar-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    }
};

ko.applyBindings(new AckModel());
</script>
@endsection
