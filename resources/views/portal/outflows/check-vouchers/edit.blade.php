@extends('_layouts.portal')

@section('title', 'Edit Check Voucher')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.voucher-style')
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row mb-3">
      <div class="col-9">
        <div class="row">
          <div class="card">
            <form class="project-repeater needs-validation" novalidate id="cv-form" action="{{ route('portal.check-vouchers.update',encrypt($voucher->code)) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCh')
              <div class="card-body">
                <div class="row d-flex justify-content-between">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <div class="form-group my-auto">
                      <div class="row mb-2">
                        <label class="form-label col-2 my-auto text-uppercase">Payee</label>
                        <div class="col">
                          @include('_partials.forms.fields.vendors-dropdown')
                          @include('_partials.validation', [
                            'invalid' => 'select payee name'
                          ])
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-1 order-md-2">
                    <h2 class="text-center text-uppercase">Check Voucher</h2>
                    <div class="form-group row">
                      <label class="form-label col-3">CHV No.</label>
                      <div class="col">
                        <strong><u>{{ $voucher->code }}</u></strong>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Date: </label>
                      <div class="col">
                        <input type="date" name="request_date" class="form-control form-control-sm"
                        id="datepicker-2" value="{{ $voucher->request_date ?? date('Y-m-d') }}" required/>
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row cvitem-repeater">
                  <table data-repeater-list="cv_item_group" class="table table-hover">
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
                      @foreach($voucher->checkItems as $item)
                      <tr data-repeater-item>
                        <input type="hidden" aria-label="Particular Item" name="particular_id" value="{{ $item->id }}">
                        <td class="p-2">
                          <input type="text" aria-label="Particular Item" name="particular_item"
                          class="form-control @error('particular_item') is-invalid @enderror"
                          placeholder="Item" value="{{ $item->name }}" required>
                          @include('_partials.validation', [
                            'invalid' => 'enter item'
                          ])
                        </td>
                        <td class="py-2 ps-2">
                          <div class="input-group">
                            <span class="input-group-text" style="height: 36px; background-color: transparent;">
                              &#x20B1;
                            </span>
                            <input type="number" name="particular_amt" class="form-control particular_amt
                            @error('particular_amt') is-invalid @enderror text-end input-rigth-radius" placeholder="Amount"
                            value="{{ $item->amt }}" step="0.1" style="padding-right:1.5em" required oninput="checkZero(this)">
                            @include('_partials.validation', [
                              'invalid' => 'enter amount'
                            ])
                          </div>
                        </td>
                        <td class="py-2">
                          <button class="btn btn-icon btn-ghost-danger cv-item-delete" href="javascript:void(0);" data-repeater-delete style="text-decoration : none; vertical-align: middle;">
                            <i class="ti ti-trash icon"></i>
                          </button>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                    <tfoot>
                      <tr class="text-end">
                        <td class="fw-bold">
                          <span class="me-2">TOTAL:</span>
                        </td>
                        <td style="font-size:15px;">
                          <input type="hidden" name="total_amt" id="total_amt" value="{{ $voucher->total_amt }}">
                          <span id="total_amt_breakdown" class="me-2">&#x20B1; {{ $voucher->total_amt }} </span>
                          <input type="hidden" name="status" value="draft" id="cv_status">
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
                            <option value="{{ $bank->id }}"
                              {{ $voucher->bank_id == $bank->id ? 'selected':''}}>
                              {{ $bank->name }}
                            </option>
                          @endforeach
                        </select>
                        @include('_partials.validation', [
                          'invalid' => 'select bank'
                        ])
                      </div>

                      <label class="form-label col-3">Check No.</label>
                      <div class="col-lg-9 col-sm-12 mb-1">
                        <input type="text" name="check_num" class="form-control" value="{{ $voucher->check_num }}" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                      <label class="form-label col-3">Date</label>
                      <div class="col-lg-9 col-sm-12">
                        <input type="date" name="check_date" class="form-control mb-3" value="{{ $voucher->check_date ?? date('Y-m-d') }}" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter check #'
                        ])
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Received Payment By:</label>
                      <input type="text" class="form-control" name="receiver" value="{{ $voucher->receiver }}" required>
                      @include('_partials.validation', [
                        'invalid' => 'enter received by'
                      ])
                    </div>
                  </div>
                </div>
                @include('_partials.signatories.create-page')
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-3">

        @if($pr)
          @include('_particles.related-prf', [
            'side' => 'portal',
            'pr' => $pr
          ])
        @endif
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
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @include('_partials.modals.vendor-create-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'check-vouchers',
  'entry' => $voucher->id,
  'modelClass' => get_class($voucher)
])
@include('_partials.jshelpers.currency-format-js')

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
    });
  </script>
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      event.preventDefault();
let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);      document.getElementById('cv-form').reset()
    });

    $('#draft-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        $('#cv_status').val('draft');
        document.getElementById('cv-form').dispatchEvent(new Event('submit'));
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
        $('#alert-con').append(errorToast);         }
    });

    $('#submit-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        $('#cv_status').val('submitted');
        document.getElementById('cv-form').dispatchEvent(new Event('submit'));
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
        $('#alert-con').append(errorToast);         }
    });
  </script>
@endsection
