@extends('_layouts.portal')

@section('title', 'Edit Payment Request')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
@include('_partials.solarform-style')
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="prf-form" action="{{ route('portal.payment-requests.updatex',vaultin($pr->code)) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card card-lg">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="org_logo" src="{{ getDynamicFile($org->logo) }}">
              </div>
            </div>
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">PAYMENT REQUEST FORM</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-4">
              </div>
              <div class="col-4 text-right">
                  {{-- <input type="hidden" name="prf_no" value="{{ $prf_no }}"> --}}
                  {{-- <strong class="trlabel">PRF No. <u>{{ $prf_no }}</u></strong> --}}
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr id="ca-widget" style="display:none;">
                        <td class="col-4 trlabel ps-2">Related Cash Advance:</td>
                        <td class="col-8 p-1">
                          <select class="form-control calfselectx" name="cash_advance_id" id="ca-select">
                            <option selected disabled>Select</option>
                            @foreach($cashAdvances as $ca)
                              <option id="{{ $ca->code }}" value="{{ $ca->id }}"
                                {{ isset($pr->cashAdvance->id) ? ($ca->id == $pr->cashAdvance->id ? 'selected' : '') : ''}}>{{ $ca->cash_advance_entry }}</option>
                            @endforeach
                          </select>
                        </td>
                      </tr>
                      <tr id="pca-widget" style="display:none;">
                        <td class="col-4 trlabel ps-2">Related Project Cash Advance:</td>
                        <td class="col-8 p-1">
                          <select class="form-control calfselectx" name="project_cash_advance_id" id="pca-select">
                            <option selected disabled>Select</option>
                            @foreach($projectCashAdvances as $pca)
                              <option id="{{ $pca->code }}" value="{{ $pca->id }}"
                                {{ isset($pr->projectCashAdvance->id) ? ($ca->id == $pr->projectCashAdvance->id ? 'selected' : '') : ''}}>
                                {{ $pca->cash_advance_entry }}
                              </option>
                            @endforeach
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 ps-2" id="ca_requestor_readonly" style="display:none;">
                          {{-- <input type="hidden" name="requestor_hidden" id="requestor_readonly"> --}}
                          <span id="requestor_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_requestor_required">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" value="{{ $pr->requestor }}" name="requestor" value="{{ old('requestor') }}" id="requestor-input" placeholder="Enter requestor name.." required>
                          @error('requestor')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" required value="{{ date('Y-m-d', strtotime($pr->request_date)) }}">
                          @error('request_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Type of Request:<br><i>(Check the box)</i></td>
                        <td class="col-8 trstrong p-1" id="rtype_conf">
                          <table>
                            <tbody>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="caid" name="request_type" value="ca" {{ $pr->type == 'ca' ? 'checked' : 'disabled' }} required>
                                  <label for="caid">Cash Advance (For Liquidation)</label>
                                </td>
                                <td class="ps-1">
                                  <input class="cb-custom me-1" type="radio" id="invp" name="request_type" value="ip" {{ $pr->type == 'ip' ? 'checked' : 'disabled' }} required>
                                  <label for="invp">Invoice Payment</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="pcaid" name="request_type" value="pca" {{ $pr->type == 'pca' ? 'checked' : 'disabled' }} required>
                                  <label for="pcaid">Project Cash Advance (For Liquidation)</label>
                                </td>
                                <td class="ps-1">
                                  <input class="cb-custom me-1" type="radio" id="reid" name="request_type" value="re" {{ $pr->type == 're' ? 'checked' : 'disabled' }} required>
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
                                  <input class="cb-custom me-1" type="radio" id="cpid" name="mop" value="chv" {{ $pr->mop == 'chv' ? 'checked' : '' }} required>
                                  <label for="cpid">Check Payment</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="cvid" name="mop" value="cav" {{ $pr->mop == 'cav' ? 'checked' : '' }} required>
                                  <label for="cvid">Cash Payment</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="pcvid" name="mop" value="pcv" {{ $pr->mop == 'pcv' ? 'checked' : '' }} required>
                                  <label for="pcvid">Petty Cash Voucher</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="wtid" name="mop" value="wt" {{ $pr->mop == 'wt' ? 'checked' : '' }} required>
                                  <label for="wtid">Bank/Wire Transfer</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="txvid" name="mop" value="txv" {{ $pr->mop == 'txv' ? 'checked' : '' }} required>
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
                          {{-- <input type="hidden" name="purpose_hidden" id="purpose_readonly"> --}}
                          <span id="purpose_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_purpose_required">
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" placeholder="Enter purpose.." required
                          value="{{ $pr->purpose ?? '-' }}">
                          @error('purpose')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payment Required Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('req_payment_date') is-invalid @enderror" name="req_payment_date" required value="{{ date('Y-m-d', strtotime($pr->req_payment_date)) }}">
                          @error('req_payment_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                        <td class="col-8 p-2">
                          <div class="position-relative">
                            <select class="form-control payeeselect" name="payee" id="payee-select">
                              <option selected disabled>Select Payee</option>
                              @foreach($payees as $payee)
                                <option id="{{ $payee->code }}" value="{{ $payee->id }}"
                                  {{ $payee->id == $pr->payee->id ? 'selected' : '' }}  >
                                  {{ $payee->entry }}
                                </option>
                              @endforeach
                            </select>
                            <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                              <div class="spinner-border" role="status"></div>
                            </div>
                          </div>
                          <p class="text-muted form-text">
                            can't find the payee? <a href="#" data-bs-toggle="modal" data-bs-target="#modal-create">Click Here</a> to create.
                          </p>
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
                          {{-- @if($pr->cashAdvance)
                            @foreach($pr->cashAdvance->liquidations as $lq)
                            <div class="row">
                              <div class="col-5">{{ $lq->budget_item }}</div>
                              <div class="col-5">SD{{ $lq->purpose }}</div>
                              <div class="col-2 text-end">{{ monefy($lq->budget_amt) }}</div>
                            </div>
                            @endforeach

                            <hr class="m-0 mt-0">
                            <div class="row">
                              <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                              <div class="col-3 text-end" id="budget-total-amt-double" style="border-bottom-style: double;">
                                {{ monefy($pr->cashAdvance->budget_amt) }}
                              </div>
                            </div>
                            @else --}}
                            <div class="row" id="liquid-breakdown"></div>
                            <hr class="m-0 mt-0">
                            <div class="row">
                              {{-- <div class="col-6"></div> --}}
                              <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                              <div class="col-3 text-end" id="budget-total-amt-double" style="border-bottom-style: double;">
                              </div>
                            </div>
                          {{-- @endif --}}
                          {{-- @if($pr->projectCashAdvance)
                            @foreach($pr->projectCashAdvance->liquidations as $lq)
                            <div class="row">
                              <div class="col-5">{{ $lq->budget_item }}</div>
                              <div class="col-5">SD{{ $lq->purpose }}</div>
                              <div class="col-2 text-end">{{ monefy($lq->budget_amt) }}</div>
                            </div>
                            @endforeach

                            <hr class="m-0 mt-0">
                            <div class="row">
                              <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                              <div class="col-3 text-end" style="border-bottom-style: double;">
                                {{ monefy($pr->projectCashAdvance->budget_amt) }}
                              </div>
                            </div>
                          @endif --}}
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
                            @foreach($pr->paymentRequestItems as $item)
                              <div class="row mb-1" data-repeater-item>
                                <input type="hidden" aria-label="Particular Item" name="particular_id" value="{{ $item->id }}">
                                <div class="col-md-11 col-11">
                                  <div class="input-group">
                                    <input size="4" type="text" aria-label="Expense Item" name="expense_item" value="{{ $item->name }}" class="form-control @error('expense_item') is-invalid @enderror" placeholder="Expense Item">
                                    @error('expense_item')
                                      <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                      </span>
                                    @enderror
                                    <div class="input-icon">
                                      <span class="input-icon-addon" style="width:10px">
                                        ₱
                                      </span>
                                      <input type="number" name="expense_item_amt" value="{{ $item->amt }}" class="form-control expense_item_amt @error('expense_item_amt') is-invalid @enderror" placeholder="Amount" value="0.00" step="0.1">
                                      @error('expense_item_amt')
                                        <span class="invalid-feedback" role="alert">
                                          <strong>{{ $message }}</strong>
                                        </span>
                                      @enderror
                                    </div>
                                    <input size="1" type="file" name="expense_item_file" aria-label="Attachment" class="form-control mt-1 @error('expense_item_file') is-invalid @enderror" placeholder="Attachment" required>
                                    @error('expense_item_file')
                                      <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                      </span>
                                    @enderror
                                    <input size="1" type="text" name="expense_item_purpose" value="{{ $item->purpose }}" aria-label="Purpose" class="form-control mt-1" placeholder="Purpose">
                                  </div>
                                </div>
                                <div class="col-md-1 col-1">
                                  <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#pr-item-delete-modal" data-repeater-delete>
                                    <i class="ti ti-trash icon"></i>
                                  </button>
                                </div>
                              </div>
                            @endforeach
                          </div>
                          <div class="mb-2">
                            <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $pr->total_amt ?? '0.00' }}">
                              <strong>Total:</strong>
                              <strong id="total_amt_breakdown" style="border-bottom-style: double;">{{ $pr->total_amt ?? '0.00' }}</strong>
                              <strong id="breakdown_cta"></strong>
                            </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">With BIR Form 2307?</td>
                        <td class="col-2 trstrong p-1" id="atc_conf">
                          <div class="row">
                            <div class="col-4 mx-0 m-1">
                              @if($pr->tax_code_id)
                                <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="1" checked><label for="yes" class="me-1">Yes</label>
                                <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="0"><label for="no" class="me-4">No</label>
                                @else
                                <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="1"><label for="yes" class="me-1">Yes</label>
                                <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="0" checked><label for="no" class="me-4">No</label>
                              @endif
                            </div>
                            <div class="col-8 p-0">
                              <div class="form-group row">
                                <label class="form-label col-4 col-form-label trline"><i>If <strong class="m-0 p-0">Yes</strong>,&nbsp;</i><strong>ATC:</strong></label>
                                <div class="col-5">
                                  <select size="3" name="tax_code_id" class="calfselect" id="taxcode-selector">
                                    <option value="" disabled selected>--Select--</option>
                                    @foreach($taxCodes as $atc)
                                      <option value="{{ $atc->id }}" {{ isset($pr->taxCode->id) ? ($atc->id == $pr->taxCode->id ? 'selected' : '') : ''}}>{{ $atc->atc_entry }}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          <textarea class="form-control" data-bs-toggle="autosize" name="instructions" placeholder="Write special instructions here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{ $pr->instructions }}</textarea>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 ps-2" id="ca_project_readonly" style="display:none;">
                          {{-- <input type="hidden" name="project_hidden" id="project_readonly"> --}}
                          <span id="project_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_project_required">
                          <div class="row">
                            <div class="col-auto">
                              <select id="dynamic-option" name="project" class="form-control projselect" required>
                                @foreach($projects as $project)
                                  <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                              </select>
                              {{-- <input type="text" class="form-control @error('project') is-invalid @enderror" name="project" value="{{ old('project') }}" size="40" placeholder="Enter project name.." required>
                              @error('project')
                              <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                              </span>
                              @enderror --}}
                            </div>
                            <div class="col" style="vertical-align: sub;">
                              <strong> /{{ $org->name }}</strong>
                            </div>
                          </div>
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
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="mb-2">
                <label class="form-label">Certified Correct By</label>
                <input form="ca-form" type="text" class="form-control" name="approved_by" placeholder="Certified correct by..">
              </div>
              <div class="d-grid gap-2 mb-2">
                {{-- <div class="bd-highlight">
                  <button id="prf-draft" class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="left"> Draft</span></button>
                </div> --}}
                <div class="ms-auto bd-highlight">
                  <button id="prf-submit" class="btn btn-success"><i class="ti ti-printer icon"></i> Save For Printing</button>
                </div>
              </div>
              <div class="d-grid gap-2">
                <hr class="m-0">
                <button id="prf-reset" class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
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
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @include('_particles.payee-select')
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".projselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    tags: true
  });
</script>
<script type="text/javascript">
  function clearform($flag){
    if($flag){
      // $('#project_readonly').val('');
      $('#project_readonly_span').text('');
    }
    // $('#requestor_readonly').val('');
    $('#requestor_readonly_span').text('');
    // $('#purpose_readonly').val('');
    $('#purpose_readonly_span').text('');
    $('#budget-total-amt-double').text('');
    $('#liquid-breakdown').html('');
  }
</script>
<script type="text/javascript">
  $(document).on("change", "#ca-select", function (e) {
    clearform();
    var selectOption = this.options[e.target.selectedIndex].value;

    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });

    switch (selectOption) {
      @foreach($cashAdvances as $ca)
        case "{{ $ca->id }}":
          $('#requestor_readonly_span').text("{{ $ca->requestor }}");
          $('#purpose_readonly_span').text("{{ $ca->purpose }}");
          $('#budget-total-amt-double').text("{{ monefy($ca->budget_amt) }}");

          var mapLiquidations = {!! $ca->liquidations->toJson() !!};
          // console.log(mapLiquidations);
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
@if(isset($pr->projectCashAdvance->id))
<script>
    $(document).ready(function() {
        $('#pca-select').val({{ $pr->projectCashAdvance->id }}).trigger('change');
    });
</script>
@endif
<script type="text/javascript">
  $(document).on("change", "#pca-select", function (e) {
    clearform(1);
    var selectOption = this.options[e.target.selectedIndex].value;

    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    console.log(selectOption);
    switch (selectOption) {
      @foreach($projectCashAdvances as $pca)
        case "{{ $pca->id }}":
          $('#project_readonly_span').html("{{ $pca->project->name }}/<strong>{{ $org->name }}</strong>");
          $('#requestor_readonly_span').text("{{ $pca->requestor }}");
          $('#purpose_readonly_span').text("{{ $pca->purpose }}");
          $('#budget-total-amt-double').text("{{ monefy($pca->budget_amt) }}");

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
  $(document).ready(function() {
    if(document.getElementById('birform_yes').checked) {
      document.getElementById('taxcode-selector').disabled = false;
    }else if(document.getElementById('birform_no').checked) {
      $("#birform_no").click();
    }
  });
  $(document).ready(function() {
    if(document.getElementById('caid').checked) {
      $('#caid').click();
      $('#ca-select').trigger('change');
    }
    else if(document.getElementById('pcaid').checked){
      $('#pcaid').click();
      $('#pca-select').trigger('change');
    }
    else if (document.getElementById('invp').checked){
      $('#invp').click();
    }
    else if(document.getElementById('reid').checked){
      $('#reid').click();
    }
  });

  $("#atc_conf input:radio").click(() => {
    // console.log("clicked");
    if(document.getElementById('birform_yes').checked) {
      document.getElementById('taxcode-selector').disabled = false;
    }else if(document.getElementById('birform_no').checked) {
      document.getElementById('taxcode-selector').disabled = true;
      // document.getElementById('taxcode-selector').value = null;
      $('#taxcode-selector').val(null);
      $('#taxcode-selector').trigger('change');
    }
  });
  //$("#atc_conf input:radio:first").prop("checked", true).trigger("click");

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
  //$("#rtype_conf input:radio:eq(1)").prop("checked", true).trigger("click")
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
              $( ".expense_item_amt" ).trigger( "change" );
              // $(this).slideUp(deleteElement);
            } else if (result.dismiss === "cancel") {
            }
        });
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
      repeater.find(".expense_item_amt").each(function () {
          if (!isNaN(this.value) && this.value.length != 0) {
            total += parseFloat(this.value);
          }
       });
      totalinp.val(parseFloat(total));
      totalText.text(formatter.format(total));
      // compareMsg()
    });
  </script>
  <script type="text/javascript" defer>
    $('#prf-reset').click(function(event) {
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
          $("#prf-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    });
    $('#prf-draft').click(function() {
      caFlag = $('#ca_selected').val();
      if(caFlag){
        $('#prf_status').val('draft');
        $("#prf-form")[0].submit();
      } else {
        var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
        if(total_amt > 0){
          $('#prf_status').val('draft');
          $("#prf-form")[0].submit();
        } else {
          toastr.error('Total expense amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
        }
      }
    });
    $('#prf-submit').click(function() {
      caFlag = $('#ca_selected').val();
      if(caFlag){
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
            $('#prf_status').val('submitted');
            $("#prf-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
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
                $('#prf_status').val('submitted');
                $("#prf-form")[0].submit();
              } else if (result.dismiss === "cancel") {
              }
            });
          } else {
            toastr.error('Total expense amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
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
        totalmsg.html('<span class="text-danger">Cash to reimburse: ' + formatter.format(Math.abs(xdiff1)) + '</span>.');
      } else {
        var xdiff2 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-success">Cash to return: ' + formatter.format(Math.abs(xdiff2)) + '</span>.');
      }
    }
  }
</script>
@endsection
