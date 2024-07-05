@extends('_layouts.portal')

@section('title', 'New Payment Request From Cash Voucher')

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
                            <td class="col-4 trlabel ps-2">Related CV Entry:</td>
                            <td class="col-8 p-1">
                              <input type="hidden" name="cash_voucher_id" value="{{ $model->id }}">
                              <a href="{{ route('portal.cash-vouchers.show', encrypt($model->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $model->code }}</a>
                            </td>
                          </tr>
                          <tr id="ca-widget" style="display:none;">
                            <td class="col-4 trlabel ps-2">Related Cash Advance:</td>
                            <td class="col-8 p-1">
                              <select class="form-control calfselect" name="cash_advance_id" id="ca-select">
                                <option selected disabled>Select</option>
                                @foreach($cashAdvances as $advanceEntry)
                                  <option id="{{ $advanceEntry->code }}" value="{{ $advanceEntry->id }}" @selected(old('request_type') == 'pca' && old('cash_advance_id ') == $advanceEntry->id)>{{ $advanceEntry->cash_advance_entry }}</option>
                                @endforeach
                              </select>
                            </td>
                          </tr>
                          <tr id="pca-widget" style="display:none;">
                            <td class="col-4 trlabel ps-2">Related Project Cash Advance:</td>
                            <td class="col-8 p-1">
                              <select class="form-control calfselect" name="project_cash_advance_id" id="pca-select">
                                <option selected disabled>Select</option>
                                @foreach($projectCashAdvances as $advanceEntry)
                                  <option id="{{ $advanceEntry->code }}" value="{{ $advanceEntry->id }}" @selected(old('request_type') == 'pca' && old('project_cash_advance_id') == $advanceEntry->id)>{{ $advanceEntry->cash_advance_entry }}</option>
                                @endforeach
                              </select>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Requested By:</td>
                            <td class="col-8 ps-2" id="ca_requestor_readonly" style="display:none;">
                              <span id="requestor_readonly_span"></span>
                            </td>
                            <td class="col-8 p-1" id="ca_requestor_required">
                              <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ old('requestor') }}" id="requestor-input" placeholder="Enter requestor name.." required>
                              @error('requestor')
                                <span class="invalid-feedback" role="alert">
                                  <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                              @include('_partials.validation', [
                                'invalid' => 'enter requestor'
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Request Date:</td>
                            <td class="col-8 p-1">
                              <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" required value="{{ old('request_date', date('Y-m-d')) }}">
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
                                      <input class="cb-custom me-1" type="radio" id="caid" name="request_type" @checked(old('request_type') == 'ca') value="ca" required>
                                      <label for="caid">Cash Advance (For Liquidation)</label>
                                    </td>
                                    <td class="ps-1">
                                      <input class="cb-custom me-1" type="radio" id="invp" name="request_type" @checked(old('request_type') == 'ip') value="ip" required>
                                      <label for="invp">Invoice Payment</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="pcaid" name="request_type" @checked(old('request_type') == 'pca') value="pca" required>
                                      <label for="pcaid">Project Cash Advance (For Liquidation)</label>
                                    </td>
                                    <td class="ps-1">
                                      <input class="cb-custom me-1" type="radio" id="reid" name="request_type" @checked(old('request_type') == 're') value="re" required>
                                      <label for="reid">Reimbursement</label>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Mode of Payment:<br><i>(Select One)</i></td>
                            <td class="col-8 trstrong p-1" id="rtype_conf">
                              <table>
                                <tbody>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="cpid" name="mop" @checked(old('mop') == 'chv') value="chv" disabled required>
                                      <label for="cpid">Check Payment</label>
                                    </td>
                                    <td class="ps-3">
                                      <input class="cb-custom me-1" type="radio" id="cvid" name="mop" @checked(old('mop') == 'cav') value="cav" checked readonly required>
                                      <label for="cvid">Cash Payment</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="pcvid" name="mop" @checked(old('mop') == 'pcv') value="pcv" disabled required>
                                      <label for="pcvid">Petty Cash Voucher</label>
                                    </td>
                                    <td class="ps-3">
                                      <input class="cb-custom me-1" type="radio" id="wtid" name="mop" @checked(old('mop') == 'wt') value="wt" disabled required>
                                      <label for="wtid">Disbursement Voucher</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="txvid" name="mop" @checked(old('mop') == 'txv') value="txv" disabled required>
                                      <label for="txvid">Telex Voucher</label>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                            <td class="col-8 ps-2" id="ca_purpose_readonly" style="display:none;">
                              <span id="purpose_readonly_span"></span>
                            </td>
                            <td class="col-8 p-1" id="ca_purpose_required">
                              <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ old('purpose') }}" placeholder="Enter purpose.." required>
                              @error('purpose')
                                <span class="invalid-feedback" role="alert">
                                  <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                              @include('_partials.validation', [
                                'invalid' => 'enter purpose of your request'
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Payment Required Date:</td>
                            <td class="col-8 p-1">
                              <input type="date" class="form-control @error('req_payment_date') is-invalid @enderror" name="req_payment_date" required value="{{ old('req_payment_date', date('Y-m-d')) }}">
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
                              <div class="row" id="liquid-breakdown"></div>
                              <hr class="m-0 mt-0">
                              <div class="row">
                                {{-- <div class="col-6"></div> --}}
                                <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                                <div class="col-3 text-end" id="budget-total-amt-double" style="border-bottom-style: double;">
                                </div>
                              </div>
                            </td>
                          </tr>

                          <tr style="display: none;" id="expense-portion">
                            <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                            <td class="col-8 pritem-repeater m-0 pb-0 pt-1">
                              <div data-repeater-list="pr_item_group">
                                <div class="row">
                                  <div class="col-12 mb-1">
                                    <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Expense Item</button>
                                  </div>
                                </div>
                                <div class="row mb-1" data-repeater-item>
                                  <div class="col-md-11 col-11">
                                    <div class="d-flex flex-column">
                                      <div class="d-flex flex-row">
                                        <div class="d-flex flex-column me-1">
                                          <input type="text" aria-label="Expense Item" name="expense_item" class="form-control @error('expense_item') is-invalid @enderror" placeholder="Expense Item" required>
                                          @error('expense_item')
                                            <span class="invalid-feedback" role="alert">
                                              <strong>{{ $message }}</strong>
                                            </span>
                                          @enderror
                                          @include('_partials.validation', [
                                            'invalid' => 'enter expense item'
                                          ])
                                        </div>
                                        <div class="input-group">
                                          <span class="input-group-text" style="height: 36px; background-color: transparent;">
                                            {{ getCurrencySymbol() }}
                                          </span>
                                          <input class="maskedInput form-control expense_item_amt @error('expense_item_amt') is-invalid @enderror input-right-radius" data-hidden-input="expenseItemAmt" placeholder="Amount" step="0.01" required oninput="checkZero(this)" />
                                          <input type="hidden"  class="expenseItemAmt" id="expenseItemAmt" name="expense_item_amt" required/>
                                          @error('expense_item_amt')
                                            <span class="invalid-feedback" role="alert">
                                              <strong>{{ $message }}</strong>
                                            </span>
                                          @enderror
                                          @include('_partials.validation', [
                                            'invalid' => 'enter amount'
                                          ])
                                        </div>
                                      </div>
                                      <div class="d-flex flex-row">
                                        <div class="d-flex flex-column me-1">
                                          <input type="file" name="expense_item_file" aria-label="Attachment" class="form-control mt-1 @error('expense_item_file') is-invalid @enderror" placeholder="Attachment" required>
                                          @error('expense_item_file')
                                            <span class="invalid-feedback" role="alert">
                                              <strong>{{ $message }}</strong>
                                            </span>
                                          @enderror
                                          @include('_partials.validation', [
                                            'invalid' => 'select a file to upload'
                                          ])
                                        </div>
                                        <div>
                                          <input  type="text" name="expense_item_purpose" aria-label="Purpose" class="form-control mt-1" placeholder="Purpose">
                                          @include('_partials.validation', [
                                            'invalid' => 'enter request purpose'
                                          ])
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-md-1 col-1">
                                    <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
                                      <i class="ti ti-trash icon"></i>
                                    </button>
                                  </div>
                                </div>
                              </div>
                              <div class="mb-2">
                                <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="0.00">
                                  <strong>Total:</strong>
                                  <strong id="total_amt_breakdown" style="border-bottom-style: double;">0.00</strong>
                                  <strong id="breakdown_cta"></strong>
                                </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">With BIR Form 2307?</td>
                            <td class="col-2 trstrong p-1" id="atc_conf">
                              <div class="row">
                                <div class="col-4 mx-0 m-1">
                                  <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="0" required><label for="yes" class="me-1">Yes</label>
                                  <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="1" checked required><label for="no" class="me-4">No</label>
                                </div>
                                <div class="col-8 p-0">
                                  <div class="form-group row">
                                    <label class="form-label col-4 col-form-label trline"><i>If <strong class="m-0 p-0">Yes</strong>,&nbsp;</i><strong>ATC:</strong></label>
                                    <div class="col-5">
                                      <select size="3" name="tax_code_id" class="calfselect" id="taxcode-selector">
                                        <option value="" disabled selected>--Select--</option>
                                        @foreach($taxCodes as $atc)
                                          <option value="{{ $atc->id }}">{{ $atc->atc_entry }}</option>
                                        @endforeach
                                      </select>
                                      @include('_partials.validation', [
                                        'invalid' => 'enter request purpose'
                                      ])
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                            <td class="col-8 p-1">
                              <textarea class="form-control" data-bs-toggle="autosize" name="instructions" placeholder="Write special instructions here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"></textarea>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                            <td class="col-8 ps-2" id="ca_project_readonly" style="display:none;">
                              <span id="project_readonly_span"></span>
                            </td>
                            <td class="col-8 p-1" id="ca_project_required">
                              @include('_partials.forms.fields.projects-dropdown')
                            </td>
                          </tr>
                          <input type="hidden" name="status" value="draft" id="prf_status">
                          <input type="hidden" value="1" id="ca_selected">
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
@include('_partials.modals.repeater-delete', [
  'msg' => 'This could be undone. But adding atleast 1 breakdown entry is required.'
]))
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
@include('_partials.amount-masking-repeater-js')

<script type="text/javascript">
  function clearform($flag){
    if($flag){
      $('#project_readonly_span').text('');
    }
    $('#requestor_readonly_span').text('');
    $('#purpose_readonly_span').text('');
    $('#budget-total-amt-double').text('');
    $('#liquid-breakdown').html('');
  }
</script>
<script type="text/javascript">
  $(document).on("change", "#ca-select", function (e) {
    clearform();
    var selectOption = this.options[e.target.selectedIndex].value;
    switch (selectOption) {
      @foreach($cashAdvances as $ca)
        case "{{ $ca->id }}":
          $('#requestor_readonly_span').text("{{ $ca->requestor }}");
          $('#purpose_readonly_span').text("{{ $ca->purpose }}");
          $('#budget-total-amt-double').text("{{ monefy($ca->budget_amt, getDocSymbol($ca)) }}");

          var mapLiquidations = {!! $ca->liquidations->toJson() !!};
          var msx = '';
          mapLiquidations.forEach(function(lq) {
            msx = msx + `<div class="col-5">` + lq.budget_item + `</div><div class="col-5">SD` + lq.purpose + `</div><div class="col-2 text-end">` + formatCurrency(lq.budget_amt) + `</div>`;
          });
          $('#liquid-breakdown').html(msx);
          break;
      @endforeach
    }
  });
</script>
<script type="text/javascript">
  $(document).on("change", "#pca-select", function (e) {
    clearform(1);
    var selectOption = this.options[e.target.selectedIndex].value;
    switch (selectOption) {
      @foreach($projectCashAdvances as $pca)
        case "{{ $pca->id }}":
          $('#project_readonly_span').html("{{ $pca->project?->name }}/<strong>{{ $organization->name }}</strong>");
          $('#requestor_readonly_span').text("{{ $pca->requestor }}");
          $('#purpose_readonly_span').text("{{ $pca->purpose }}");
          $('#budget-total-amt-double').text("{{ monefy($pca->budget_amt, getDocSymbol($pca)) }}");

          var mapLiquidations = {!! $pca->liquidations->toJson() !!};
          var msx = '';
          mapLiquidations.forEach(function(lq) {
            msx = msx + `<div class="col-5">` + lq.budget_item + `</div><div class="col-5">SD` + lq.purpose + `</div><div class="col-2 text-end">` + formatter.format(lq.budget_amt) + `</div>`;
          });
          $('#liquid-breakdown').html(msx);
          break;
      @endforeach
    }
  });
</script>
<script type="text/javascript">
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script type="text/javascript">
  $("#atc_conf input:radio").click(() => {
    if(document.getElementById('birform_yes').checked) {
      document.getElementById('taxcode-selector').disabled = false;
    }else if(document.getElementById('birform_no').checked) {
      document.getElementById('taxcode-selector').disabled = true;
      $('#taxcode-selector').val(null);
      $('#taxcode-selector').trigger('change');
    }
  });
  $("#atc_conf input:radio:last").prop("checked", true).trigger("click");

</script>
<script type="text/javascript">
  $("#rtype_conf input:radio").click(() => {
    clearform();
    if(document.getElementById('caid').checked) {
      $('#ca-widget').show();
      $('#pca-widget').hide();

      $('#ca_requestor_readonly').show();
      $('#ca_requestor_required').hide();
      $('#ca_purpose_readonly').show();
      $('#ca_purpose_required').hide();
      $('#ca_project_readonly').hide();
      $('#ca_project_required').show();

      $('#budget-portion').show();
      $('#expense-portion').hide();
      $("#expense-portion").find("input, button, submit, textarea, select").attr("disabled", "disabled");
      $('#expense-portion').prop('disabled', true);
    } else if(document.getElementById('pcaid').checked) {
      clearform(1);
      $('#ca-widget').hide();
      $('#pca-widget').show();
      $('#calf-portion').show();

      $('#ca_requestor_readonly').show();
      $('#ca_requestor_required').hide();
      $('#ca_purpose_readonly').show();
      $('#ca_purpose_required').hide();
      $('#ca_project_readonly').show();
      $('#ca_project_required').hide();

      $('#budget-portion').show();
      $("#expense-portion").find("input, button, submit, textarea, select").attr("disabled", "disabled");
      $('#expense-portion').prop('disabled', true);
    } else {
      $('#ca-widget').hide();
      $('#pca-widget').hide();

      $('#ca_requestor_readonly').hide();
      $('#ca_requestor_required').show();
      $('#ca_purpose_readonly').hide();
      $('#ca_purpose_required').show();
      $('#ca_project_readonly').hide();
      $('#ca_project_required').show();

      $('#budget-portion').hide();
      $('#expense-portion').show();
      // $('#expense-portion').prop('disabled', false);
      $("#expense-portion").find("input, button, submit, textarea, select").removeAttr("disabled");
    }
  });
  $("#rtype_conf input:radio:eq(1)").prop("checked", true).trigger("click")
</script>
  <script type="text/javascript">
    if ($(".pritem-repeater").length) {
      $(".pritem-repeater").repeater({
        isFirstItemUndeletable: false,
        show: function () {
          $(this).slideDown();
          $('#expense-portion').show();
          $("#expense-portion").find("input, button, submit, textarea, select").removeAttr("disabled");
        },
        hide: function(deleteElement) {
          document.getElementById('repeater-delete').addEventListener('click', function(){
            deleteElement();
            $( ".expense_item_amt" ).trigger( "change" );
          })
        }
      });
    }
  </script>
  <script type="text/javascript">
    var totalText = $('#total_amt_breakdown');
    var totalinp = $('#total_amt_breakdown_inp');
    var repeater = $(".pritem-repeater");
    //Iterate through each repeater Textbox and add change event handler
    repeater.on("change", ".expense_item_amt", function () {
      var total = 0;
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      repeater.find(".expenseItemAmt").each(function () {
          if (!isNaN(this.value) && this.value.length != 0) {
            total += parseFloat(this.value);
          }
       });
      totalinp.val(parseFloat(total));
      totalText.text(formatCurrency(total));
    });
  </script>
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);      document.getElementById('prf-form').reset();
    });
    $('#draft-btn').click(function() {
      caFlag = $('#ca_selected').val();
      if(caFlag){
        $('#prf_status').val('draft');
        document.getElementById('prf-form').dispatchEvent(new Event('submit'));
      } else {
        var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
        if(total_amt > 0){
          $('#prf_status').val('draft');
          document.getElementById('prf-form').dispatchEvent(new Event('submit'));
        } else {
          flashAlert('Total expense amount must be greater than zero.');
        }
      }
    });
    $('#submit-btn').click(function() {
      caFlag = $('#ca_selected').val();
      if(caFlag){
        $('#prf_status').val('submitted');
        document.getElementById('prf-form').dispatchEvent(new Event('submit'));
      } else {
        var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
          if(total_amt > 0){
            $('#prf_status').val('submitted');
            document.getElementById('prf-form').dispatchEvent(new Event('submit'));
          } else {
            flashAlert('Total expense amount must be greater than zero');
          }
      }
    });
  </script>
<script type="text/javascript">
  function compareMsg(){
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    var totalBrkdwnAmt = $('#total_amt_breakdown_inp').val();
    var totalAmt = $('#total_amt').val();
    var totalmsg = $('#breakdown_cta');

    if(totalBrkdwnAmt == totalAmt){
      totalmsg.html('Amount requested and breakdown <strong>matched</strong>.');
    } else {
      if(totalBrkdwnAmt > totalAmt){
        var xdiff1 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-danger">Cash to reimburse: ' + formatCurrency(Math.abs(xdiff1)) + '</span>.');
      } else {
        var xdiff2 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-success">Cash to return: ' + formatCurrency(Math.abs(xdiff2)) + '</span>.');
      }
    }
  }
</script>

@if(old('pr_item_group'))
  <script>
    var form = $('#prf-form').find('[data-repeater-list="pr_item_group"]');
    form.find('[data-repeater-item]').remove();
    function formatNumber(value) {
      var parts = value.toString().split('.');
      parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      return parts.join('.');
    }
    @foreach (old('pr_item_group') as $index => $group)
    var formattedAmount = formatNumber({{ $group['expense_item_amt'] }})
    var fields = `
    <div class="row mb-1" data-repeater-item>
      <div class="col-md-11 col-11">
        <div class="d-flex flex-column">
          <div class="d-flex flex-row">
            <div class="d-flex flex-column me-1">
              <input type="text" aria-label="Expense Item" name="pr_item_group[{{ $index }}][expense_item]" value="{{ $group['expense_item'] }}" class="expense_item form-control @error('expense_item') is-invalid @enderror me-1" placeholder="Expense Item" required>
              @include('_partials.validation', [
                'invalid' => 'enter expense item',
              ])
            </div>
            <div class="input-group">
              <span class="input-group-text" style="height: 36px; background-color: transparent;">
                {{ getCurrencySymbol() }}
              </span>
              <input class="maskedInput form-control expense_item_amt @error('pr_item_group.*.expense_item_amt') is-invalid @enderror input-right-radius" data-hidden-input="expenseItemAmt" value="${formattedAmount}" placeholder="Amount" step="0.01" required oninput="checkZero(this)" />
              <input type="hidden"  class="expenseItemAmt" id="expenseItemAmt" value="{{ $group['expense_item_amt'] }}" name="pr_item_group[{{ $index }}][expense_item_amt]" required/>
              @include('_partials.validation', [
                'invalid' => 'enter expense item amount',
              ])
            </div>
          </div>
          <div class="d-flex flex-row">
            <div class="d-flex flex-column me-1">
              <input type="file" name="pr_item_group[{{ $index }}][expense_item_file]" aria-label="Attachment" class="expense_item_file form-control mt-1 me-1 @error('pr_item_group.*.expense_item_file') is-invalid @enderror" placeholder="Attachment" accept=".pdf, .jpeg, .jpg, .png" required>
              @include('_partials.validation', [
                'invalid' => 'file upload is required',
              ])
            </div>
            <div class="d-flex flex-column">
              <input type="text" name="pr_item_group[{{ $index }}][expense_item_purpose]" value="{{ $group['expense_item_purpose'] }}" aria-label="Purpose" class="expense_item_purpose form-control mt-1" placeholder="Purpose" required>
              @include('_partials.validation', [
                'invalid' => 'write the purpose of you request',
              ])
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-1 col-1">
        <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
          <i class="ti ti-trash icon"></i>
        </button>
      </div>
    </div>
    `
    form.append(fields);
    @endforeach
    $(".expense_item_amt").trigger('change');
  </script>
@endif
@endsection
