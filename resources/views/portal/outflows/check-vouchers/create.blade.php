@extends('_layouts.portal')

@section('title', 'New Check Voucher')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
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
    <div class="row mb-3">
      <div class="col-9">
        <div class="card">
          <form class="project-repeater" id="cv-form" action="{{ route('portal.check-vouchers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
              <div class="row">
                <div class="col-lg-8 col-sm-12 order-2 order-md-1">
                  <div class="form-group my-auto">
                    <div class="row mb-2">
                      <label class="form-label col-3 my-auto text-uppercase">Payee</label>
                      <div class="col">
                        <input type="text" name="payee" class="form-control form-control-lg">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 col-sm-12 order-1 order-md-2">
                  <img id="client_logo" src="{{ getAwsFile($org->logo) }}">
                  <h2 class="text-center text-uppercase">Check Voucher</h2>
                  <div class="form-group row">
                    <label class="form-label col-3">No.</label>
                    <div class="col">
                      <small>{{ '<<Auto>>' }}</small>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="form-label col col-3">Date: </label>
                    <div class="col">
                      <input type="date" name="request_date" class="form-control form-control-sm" id="datepicker-2" value=""/>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row cvitem-repeater">
                <table data-repeater-list="cv_item_group" class="table table-bordered table-hover">
                  <div class="text-end mb-1">
                    <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Item</button>
                  </div>
                  <thead>
                    <tr>
                      <th class="col-md-8">Particulars(Describe nature of transaction):</th>
                      <th class="col-md-4">Amount:</th>
                      <th class="col"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr data-repeater-item>
                      <td>
                        <input type="text" aria-label="Particular Item" name="particular_item" class="form-control @error('particular_item') is-invalid @enderror" placeholder="Item">
                        @error('particular_item')
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                          </span>
                        @enderror
                      </td>
                      <td>
                        <div class="input-icon">
                          <span class="input-icon-addon" style="width:10px">
                            &#x20B1;
                          </span>
                          <input type="number" name="particular_amt" class="form-control particular_amt @error('particular_amt') is-invalid @enderror" placeholder="Amount" value="0.00" step="0.1">
                          @error('particular_amt')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </div>
                      </td>
                      <td>
                        <a class="text-danger cv-item-delete" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#cv-item-delete-modal" data-repeater-delete style="text-decoration : none; vertical-align: middle;">
                          <i class="ti ti-trash icon"></i>
                        </a>
                      </td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr>
                      <td class="text-end fw-bold">
                        TOTAL:
                      </td>
                      <td>
                        <input type="hidden" name="total_amt" id="total_amt" value="0.00">
                        <span id="total_amt_breakdown">&#x20B1; 0.00</span>
                        <input type="hidden" name="status" value="draft" id="cv_status">
                        <input type="hidden" name="reviewer_id" id="reviewer_inp">
                        @if($pr)
                          <input type="hidden" name="prid" value="{{ $prid }}">
                        @endif
                      </td>
                      <th class="col"></th>
                    </tr>
                  </tfoot>
                </table>
              </div>
              {{-- <div class="form-label mb-2">Distribution of Account:</div> --}}
              <div class="row">
                <div class="col-lg-6 col-sm-12">
                </div>
                <div class="col-lg-6 col-sm-12">
                  {{-- <div class="form-group mb-1 row">
                    <label class="form-label col-3">PESOS</label>
                    <div class="col">
                      <textarea class="form-control" data-bs-toggle="autosize"></textarea>
                    </div>
                  </div> --}}
                  <div class="form-group row">
                    <label class="form-label col-3">Bank</label>
                    <div class="col-lg-9 col-sm-12 mb-1" >
                      <select id="bank-select" class="bankselect" name="bank_id" required>
                        <option value="" disabled selected>--Select--</option>
                        @foreach($banks as $bank)
                          <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                        @endforeach
                      </select>
                    </div>

                    <label class="form-label col-3">Check No.</label>
                    <div class="col-lg-9 col-sm-12 mb-1">
                      <input type="text" name="check_num" class="form-control">
                    </div>
                    <label class="form-label col-3">Date</label>
                    <div class="col-lg-9 col-sm-12">
                      <input type="date" name="check_date" class="form-control mb-3">
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Received Payment By:</label>
                    <input type="text" class="form-control" name="receiver">
                  </div>
                </div>
              </div>
              {{-- <div class="row">
                <div class="col-lg-4 col-sm-12">
                  <div class="mb-3">
                    <label class="form-label">Prepared By:</label>
                    <input type="text" class="form-control">
                  </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                  <div class="mb-3">
                    <label class="form-label">Certified Correct By: </label>
                    <input type="text" class="form-control">
                  </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                  <div class="mb-3">
                    <label class="form-label">Approved By: </label>
                    <input type="text" class="form-control">
                  </div>
                </div>
              </div> --}}
            </div>
          </form>
        </div>
      </div>
      <div class="col-lg-3">
        @if($pr)
        @include('portal.outflows._particles.related-prf', ['pr' => $pr])
        @endif
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="col-12 mb-2">
                <label class="form-label">Select Reviewer</label>
                <select id="approver-select" class="approverselect">
                  <option value="" disabled selected>--Select--</option>
                  @foreach($org->users as $user)
                    <option value="{{ $user->id }}" data-logo="{{ route('account.users.retrieve', $user->uuid) }}">{{ $user->full_name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="d-grid gap-2">
                <button id="cv-submit" class="btn btn-outline-yellow mb-1"><i class="ti ti-send icon"></i> Submit For Review</button>
              </div>
              <div class="d-grid gap-2">
                <hr class="m-0">
                <button id="cv-draft" class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="top">Save As Draft</span></button>
                <button id="cv-reset" class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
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
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
  <script type="text/javascript">
    if ($(".cvitem-repeater").length) {
      $(".cvitem-repeater").repeater({
        isFirstItemUndeletable: true,
        show: function () {
          $(this).slideDown();
        },
        hide: function(deleteElement) {      
        Swal.fire({
            title: "Are you sure to delete this item?",
            text: "You will not able to revert this",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, revert it!",
            reverseButtons: true,
            }).then(function(result) {
            if (result.value) {
              deleteElement();
              $( ".particular_amt" ).trigger( "change" );
            } else if (result.dismiss === "cancel") {
            }
        });                                                  
        }
      });
    }
  </script>
  <script type="text/javascript">
    $(".bankselect").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
    // Select2 Client with Logo
    $(".approverselect").select2({
      templateResult: formatResult,
      templateSelection: formatSelect,
      dropdownAutoWidth: true,
      width: '100%'
    });
    function formatSelect (avatar) {
      if (!avatar.id) {
        return avatar.text;
      }

      var clientlogo = avatar.element.dataset.logo;
      var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
      return $avatar;
    };
    function formatResult (avatar) {
      if (!avatar.id) {
        return avatar.text;
      }
      var clientlogo = avatar.element.dataset.logo;
      var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
      return $avatar;
    };
  </script>
  <script type="text/javascript">
    var totalAmt = $('#total_amt');
    var totalText = $('#total_amt_breakdown');

    var repeater = $(".cvitem-repeater");
    repeater.on("change", ".particular_amt", function () {
      var total = 0;
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      repeater.find(".particular_amt").each(function () {
          if (!isNaN(this.value) && this.value.length != 0) {
            total += parseFloat(this.value);
          }
       });
      totalAmt.val(total);
      totalText.html('<strong class="text-success">' + formatter.format(total) + '</strong>');
      // compareMsg();
    });
  </script>
  
  <script type="text/javascript" defer>
    $('#cv-reset').click(function(event) {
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
          $("#cv-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    });

    $('#cv-draft').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        $('#cv_status').val('draft');
          $("#cv-form")[0].submit();
      } else {
        toastr.error('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    });

    $('#cv-submit').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          text: "Selected approver shall be notified..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $('#cv_status').val('submitted');
            var selva = $('#approver-select').val();
            $('#reviewer_inp').val(selva);
            $("#cv-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        toastr.error('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    });
  </script>
@endsection