@extends('_layouts.portal')

@section('title', 'Edit Cash Voucher')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.voucher-style')
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row mb-3">
      <div class="col-9">
        <div class="card">
          <form class="project-repeater" id="cv-form" action="{{ route('portal.cash-vouchers.update', vaultin($cashVoucher->code)) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="card-body">
              @include('_particles.org-info', ['organization' => $org])
              <div class="row d-flex justify-content-between">
                <div class="col-lg-4 col-sm-12 order-2 order-md-1">
                  <div class="form-group row">
                    <label class="form-label col-3">R.C No.</label>
                    <div class="col">
                      {{-- <input type="text" class="form-control form-control-sm"> --}}
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="form-label col col-3">Date: </label>
                    <div class="col">
                      {{-- <input class="form-control form-control-sm" id="datepicker-1" value=""/> --}}
                    </div>
                  </div>
                  <div class="form-group  row">
                    <label class="form-label col-3">Place</label>
                    <div class="col">
                      {{-- <input type="text" class="form-control form-control-sm"> --}}
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="form-label col-3">Paid to</label>
                    <div class="col">
                      <select class="form-control payeeselect" name="payee" id="payee-select">
                          <option selected disabled>Select Payee</option>
                          @foreach($payees as $payee)
                            <option id="{{ $payee->code }}" value="{{ $payee->id }}"
                              {{ $cashVoucher->payee_id == $payee->id ? 'selected':''}}>
                              {{ $payee->entry }}
                            </option>
                          @endforeach
                        </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="form-label col-3">Address</label>
                    <div class="col">
                      <input type="text" name="address" class="form-control form-control-sm" 
                      value="{{ $cashVoucher->address }}">
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 col-sm-12 order-last">
                  <h1 class="text-center">CASH VOUCHER</h1>
                  <div class="form-group row">
                    <label class="form-label col-3">CAV No.</label>
                    <div class="col">
                      {{-- <input type="text" class="form-control form-control-sm"> --}}
                      <strong><u>{{ $cashVoucher->code }}</u></strong>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="form-label col col-3">Date: </label>
                    <div class="col">
                      <input type="date" name="request_date" class="form-control form-control-sm" 
                      id="datepicker-2" value="{{ $cashVoucher->request_date ?? date('Y-m-d') }}"/>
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
                      <th class="col-md-9">Particulars(Describe nature of transaction):</th>
                      <th class="col-md-3">Amount:</th>
                      <th class="col"></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($cashVoucher->cashItems as $item)
                    <tr data-repeater-item>
                      <input type="hidden" aria-label="Particular Item" name="particular_id" value="{{ $item->id }}">
                      <td>
                        <input type="text" aria-label="Particular Item" name="particular_item" 
                        class="form-control @error('particular_item') is-invalid @enderror"
                        placeholder="Particular Item" value="{{ $item->name }}">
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
                          <input type="number" name="particular_amt" class="form-control particular_amt
                          @error('particular_amt') is-invalid @enderror" placeholder="Amount" 
                          value="{{ $item->amt }}" step="0.1">
                          @error('particular_amt')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </div>
                      </td>
                      <td>
                        <button class="btn btn-icon btn-ghost-danger cv-item-delete" type="button" data-repeater-delete>
                          <i class="ti ti-trash icon"></i>
                        </button>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <td class="text-end fw-bold">
                        TOTAL:
                      </td>
                      <td>
                        @if($pr)
                          <input type="hidden" name="prid" value="{{ $prid }}">
                        @endif
                        <input type="hidden" name="total_amt" id="total_amt" value="{{ $cashVoucher->total_amt }}">
                        <span id="total_amt_breakdown">&#x20B1;<strong class="text-success"> {{ $cashVoucher->total_amt }} </strong></span>
                        <input type="hidden" name="status" value="draft" id="cv_status">
                        {{-- <input type="hidden" name="reviewer_id" id="reviewer_inp"> --}}
                      </td>
                      <th class="col"></th>
                    </tr>
                  </tfoot>
                </table>
              </div>
              <div class="row">
                <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                  {{-- <div class="mb-3">
                    <input type="text" class="form-control form-control-sm">
                    <label class="form-label text-center">Approver</label>
                  </div> --}}
                </div>
                <div class="col-lg-6 col-sm-12 order-1 order-md-2">
                  <p> 
                      RECEIVED from 
                      <input type="text" name="receiver" class="form-control form-control-sm d-inline" 
                      style="width: 75%" value="{{ $cashVoucher->receiver }}">
                      in full payment of amount describe above.
                  </p>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="col-lg-3">
        @if($pr)
          @include('_particles.related-prf', [
            'side' => 'portal',
            'pr' => $pr
          ])
        @endif
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              {{-- <div class="col-12 mb-2">
                <label class="form-label">Select Taxcode</label>
                <select id="approver-select" class="approverselect">
                  <option value="" disabled selected>--Select--</option>
                  @foreach($org->users as $user)
                    <option value="{{ $user->id }}" data-logo="{{ route('account.users.retrieve', $user->uuid) }}">{{ $user->full_name }}</option>
                  @endforeach
                </select>
              </div>
              <hr class="mb-1 mt-1"> --}}
              {{-- <div class="col-12 mb-2">
                <label class="form-label">Select Reviewer</label>
                <select id="approver-select" class="approverselect">
                  <option value="" disabled selected>--Select--</option>
                  @foreach($org->users as $user)
                    <option value="{{ $user->id }}" data-logo="{{ route('account.users.retrieve', $user->uuid) }}">{{ $user->full_name }}</option>
                  @endforeach
                </select>
              </div> --}}
              <div class="d-grid gap-2">
                <button id="cv-submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> Save For Printing</button>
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
    $(".payeeselect").select2({
      dropdownAutoWidth: true,
      width: '100%',
      tags: true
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
          text: "Confirm to proceed..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $('#cv_status').val('submitted');
            // var selva = $('#approver-select').val();
            // $('#reviewer_inp').val(selva);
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