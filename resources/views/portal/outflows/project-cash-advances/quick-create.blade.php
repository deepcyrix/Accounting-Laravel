@extends('_layouts.portal')

@section('title', 'New Project Cash Advance')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.solarform-style')
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="ca-form" class="needs-validation" novalidate action="{{ route('portal.project-cash-advances.quickstore') }}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="card card-lg">
          <div class="card-body p-3">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-title">
              <h1 class="text-center">PROJECT CASH ADVANCE FORM</h1>
              <div id="doc-id" class="text-center mb-3">
                <strong>PCALF No.
                  <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                </strong>
              </div>
            </section>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color: black;">
                    <tbody>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Project Name:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          @include('_partials.forms.fields.projects-dropdown')
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Requested By:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ old('requestor') }}"  placeholder="Enter requestor name.." required>
                          @error('requestor')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Request Date:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date"  required value="{{ date('Y-m-d') }}">
                          @error('request_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Purpose:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ old('purpose') }}"  placeholder="Enter purpose.." required>
                          @error('purpose')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Budget Amount:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <div class="input-icon">
                            <span class="input-icon-addon" style="width:10px">
                              ₱
                            </span>
                            <input class="maskedInput form-control" id="budget-amount" data-hidden-input="budget_amt" min="0"  placeholder="Amount" required />
                            <input type="hidden" id="budget_amt" name="budget_amt" />
                          </div>
                        </td>
                      </tr>
                      <input type="hidden" name="status" value="draft" id="ca_status">
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
              @include('_partials.signatories.create-page')
            </div>
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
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
  @include('_partials.modals.project-create')
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @include('_partials.modals.project-create-js')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'project-cash-advances'
])
@include('_partials.amount-masking-js')

<script type="text/javascript" defer>
  $('#reset-btn').click(function(event) {
    event.preventDefault();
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
        $("#ca-form")[0].reset();
      } else if (result.dismiss === "cancel") {
      }
    });
  });
  $('#draft-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      Swal.fire({
        title: "Are you sure to submit form?",
        text: "Confirm to proceed..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, submit!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
      }).then(function(result) {
        if (result.value) {
      $('#ca_status').val('draft');
      $("#ca-form")[0].submit();
        } else if (result.dismiss === "cancel") {
        }
      });
    } else {
      toastr.error('Budget amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
    }
  });
  $('#submit-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      Swal.fire({
        title: "Are you sure to submit form?",
        text: "Confirm to proceed..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, submit!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
        }).then(function(result) {
        if (result.value) {
          $('#ca_status').val('submitted');
          $("#ca-form")[0].submit();
        } else if (result.dismiss === "cancel") {
        }
      });
    } else {
      toastr.error('Budget amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
    }
  });
</script>
@endsection
