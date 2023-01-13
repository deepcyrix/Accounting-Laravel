@extends('_layouts.portal')

@section('title', 'Edit Acknowledgement Receipt')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection

@section('page-styles')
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
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form class="needs-validation source-item py-sm-1" novalidate id="ar-form" action="{{ route('portal.acknowledgement-receipts.update', vaultin($receipt->code)) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card" id="form-printable">
          <div class="card-body px-4">
            <p align="center" style="margin:0 50px; ">&nbsp;</p>
              <p align="center" style="margin:0 50px; ">&nbsp;</p>
              <h1 align="center" style="margin:0 50px; ">
                <div class="d-flex svg-illustration mb-2 gap-2">
                    <span class="app-brand-text h3 mb-0 fw-bold">
                       <img width="50%" id="client_logo" src="{{ route('portal.logo.retrieve', $org->uuid) }}">
                    </span>
                  </div>
                <b style="font-weight:800">ACKNOWLEDGEMENT RECEIPT</b>
              </h1>
              <p align="center" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Received from <input type="text" name="received_from" value="{{ $receipt->received_from }}" placeholder="received from" class="form-control form-control-sm d-inline" style="width: 40%" required> the amount of <input type="number" step="0.1" min="0" name="amount" data-bind='value: amount' placeholder="amount" class="form-control form-control-sm d-inline" style="width: 35%" required> ( <select class="form-control form-control-sm d-inline" name="bank_id" style="width: 40%">
                <option selected disabled>Select..</option>
                @foreach($banks as $bank)
                  <option value="{{ $bank->id }}" {{ $bank->id == $receipt->bank_id? 'selected':'' }}>{{ $bank->name }}</option>
                @endforeach
              </select> <input type="text" name="branch" value="{{ $receipt->branch }}" placeholder="bank branch" class="form-control form-control-sm d-inline" style="width: 35%"> # <input type="text" name="reference" value="{{ $receipt->reference }}" placeholder="reference number" class="form-control form-control-sm d-inline" style="width: 25%">) representing the payment of: </p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:75px"> <input type="text" name="terms" value="{{ $receipt->terms }}" placeholder="Write terms.." class="form-control form-control-sm d-inline" style="width: 80%"> </p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">for the <input type="text" name="purpose" value="{{ $receipt->purpose }}" placeholder="Write purpose.." class="form-control form-control-sm d-inline" style="width: 80%"> </p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Received by:</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">_______________</p>
              <p align="left" style="margin:0 50px; ">
                <input type="text" name="receiver" value="{{$receipt->receiver}}" placeholder="receiver" class="form-control form-control-sm d-inline" style="width: 25%" required>
              </p>
              <p align="left" style="margin:0 50px; ">
                <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </b>&nbsp;<input type="text" name="receiver_position" value="{{$receipt->receiver_position}}" placeholder="position" class="form-control form-control-sm d-inline" style="width: 25%">
              </p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Date Received:</p>
              {{-- <p align="left" style="margin:0 50px; ">&nbsp;</p> --}}
              <p align="left" style="margin:0 50px;"><span class="text-center">
                <input type="date" name="received_date" value="{{ date('Y-m-d', strtotime($receipt->received_date)) }}" class="form-control form-control-sm d-inline" style="width: 15%" required>
              </span></p>
              <p align="left" style="margin:0 50px; "><span style="border-top: 1px solid black;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
              <font face="Bookman Old Style" size="2">
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              </font>
              <font face="Verdana" size="2" color="#808080">
                <p align="left" style="margin-top: 0; margin-bottom: 0"> Note: The Acknowledgement Receipt can be used as proof of payment for: services rendered, rental payments, partial payments or for any other payment that needs acknowledgement.</p>
              </font>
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

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
<script>
 (function () {
   'use strict'
   // Fetch all the forms we want to apply custom Bootstrap validation styles to
   var forms = document.querySelectorAll('.needs-validation');
   // Loop over them and prevent submission
   Array.prototype.slice.call(forms)
     .forEach(function (form) {
       form.addEventListener('submit', function (event) {
         if (!form.checkValidity()) {
           event.preventDefault();
           event.stopPropagation();
         }
 
         form.classList.add('was-validated')
       }, false);
     });
 })()
 </script>
<script type="text/javascript">
function formatCurrency(value) {
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    return formatter.format(value);
}
var AckModel = function() {
    var self = this;
    var serverData = @json($receipt);

    self.amount = ko.observable(serverData.amount);
    self.submitForm = function() {
      if(self.amount() > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          // text: "Selected approver shall be notified..",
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
        toastr.error('Invalid amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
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