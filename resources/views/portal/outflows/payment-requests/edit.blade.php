@extends('_layouts.portal')

@section('title', 'Edit Payment Request')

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
            <form id="prf-form" class="needs-validation" novalidate action="{{ route('portal.payment-requests.update',encrypt($pr->code)) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="card-body p-3">
                @include('_partials.displays.org-info', ['organization' => $organization])
                <section id="doc-title">
                  <h1 class="text-center">PAYMENT REQUEST FORM</h1>
                  <div id="doc-id" class="text-center mb-3"><strong>PRF No. <u>{{ $pr->code }}</u></strong></div>
                </section>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table table-bordered table-vcenter" style="border-color:black;">
                        <tbody>
                          <tr id="ca-widget" style="display:none;">
                            <td class="col-4 trlabel ps-2">Related Cash Advance:</td>
                            <td class="col-8 p-1">
                              <select class="form-control calfselect" name="cash_advance_id" id="ca-select">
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
                              <select class="form-control calfselect" name="project_cash_advance_id" id="pca-select">
                                <option selected disabled>Select</option>
                                @foreach($projectCashAdvances as $pca)
                                  <option id="{{ $pca->code }}" value="{{ $pca->id }}"
                                    {{ isset($pr->projectCashAdvance->id) ? ($pca->id == $pr->projectCashAdvance->id ? 'selected' : '') : ''}}>
                                    {{ $pca->cash_advance_entry }}
                                  </option>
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
                              <input type="text" class="form-control @error('requestor') is-invalid @enderror" value="{{ $pr->requestor }}" name="requestor" value="{{ old('requestor') }}" id="requestor-input" placeholder="Enter requestor name.." required>
                              @error('requestor')
                                @include('_partials.validation', [
                                  'invalid' => $message,
                                ])
                              @enderror
                              @include('_partials.validation', [
                                  'invalid' => 'enter requestor name',
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Request Date:</td>
                            <td class="col-8 p-1">
                              <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" required value="{{ date('Y-m-d', strtotime($pr->request_date)) }}">
                              @include('_partials.validation', [
                                'invalid' => 'enter request date',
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
                                      <label for="wtid">Disbursement Voucher</label>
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
                              <span id="purpose_readonly_span"></span>
                            </td>
                            <td class="col-8 p-1" id="ca_purpose_required">
                              <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" placeholder="Enter purpose.." required
                              value="{{ $pr->purpose ?? '-' }}">
                              @include('_partials.validation', [
                                'invalid' => 'enter the purpose of your request',
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Payment Required Date:</td>
                            <td class="col-8 p-1">
                              <input type="date" class="form-control @error('req_payment_date') is-invalid @enderror" name="req_payment_date" required value="{{ date('Y-m-d', strtotime($pr->req_payment_date)) }}">
                              @include('_partials.validation', [
                                'invalid' => 'enter required date of payment',
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                            <td class="col-8 p-2">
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
                                <!-- Items Input fields if they have an Attachment -->
                                @foreach($pr->paymentRequestItems as $item)
                                  <div class="row mb-1" data-repeater-item>
                                    <input type="hidden" aria-label="Particular Item" name="particular_id" value="{{ $item->id }}">
                                    <div class="col-md-11 col-11">
                                      <div class="d-flex flex-column">
                                        <div class="d-flex flex-row">
                                          <div class="d-flex flex-column me-1">
                                            <input type="text" aria-label="Expense Item" name="expense_item" value="{{ $item->name }}" class="form-control @error('expense_item') is-invalid @enderror" placeholder="Expense Item" required>
                                            @include('_partials.validation', [
                                              'invalid' => 'enter expense item',
                                            ])
                                          </div>
                                          <div class="input-group">
                                            <span class="input-group-text" style="height: 36px; background-color: transparent;">
                                              {{ getCurrencySymbol() }}
                                            </span>
                                            <input name="expense_item_amt" value="{{ $item->amt }}" class="maskedInput form-control expense_item_amt @error('expense_item_amt') is-invalid @enderror input-right-radius"  data-hidden-input="expenseItemAmt" placeholder="Amount" step="0.01" oninput="checkZero(this)" required>
                                            <input type="hidden"  class="expenseItemAmt" id="expenseItemAmt" name="expense_item_amt" required/>
                                            @include('_partials.validation', [
                                              'invalid' => 'enter expense item amount',
                                            ])
                                          </div>
                                        </div>
                                        <div class="d-flex flex-row">
                                          <div class="d-flex flex-column me-1 d-none expense_file">
                                            <input size="1" type="file" name="expense_item_file" aria-label="Attachment" class="form-control mt-1 expense_item_file @error('expense_item_file') is-invalid @enderror" placeholder="Attachment" accept=".pdf, .jpeg, .jpg, .png">
                                            @include('_partials.validation', [
                                              'invalid' => 'file upload is required',
                                            ])
                                          </div>
                                          <div class="d-flex flex-column col-12 expense_purpose">
                                            <input type="text" name="expense_item_purpose" value="{{ $item->purpose }}" aria-label="Purpose" class="form-control mt-1" placeholder="Purpose" required>
                                            @include('_partials.validation', [
                                              'invalid' => 'write the purpose of you request',
                                            ])
                                          </div>
                                        </div>
                                        <div class="d-flex flex-row with_attachments">
                                          @php
                                            $attachments = $item->attachments;
                                          @endphp
                                          @if(count($attachments) > 0)
                                            <div class="d-flex flex-row">
                                              <h3>PRF No. {{ $pr->code }}.{{ $item->code }}
                                                <small class="no-print">
                                                  {{-- <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal"
                                                    data-bs-target="#entity-replacepd" data-uuid="{{ $attachments->first()?->uuid }}">
                                                    <i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                                                  </a> --}}
                                                  <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" 
                                                    data-bs-target="#atmt-rename" data-url="{{ route('portal.media-files.rename', $attachments->first()?->uuid) }}" 
                                                    data-filename="{{ $attachments->first()?->name }}">
                                                    <i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                                                  </a>
                                                  {{-- <form action="{{ route('portal.media-files.replacepd', $attachments->first()->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementpd-form-{{ $attachments->first()->uuid }}" style="display:none;">
                                                    @csrf
                                                    <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-{{ $attachments->first()->uuid }}" style="display: none;" required>
                                                    <input type="hidden" name="modelFolder" value="Outflows">
                                                    <input type="hidden" name="modelClass" value="{{ class_basename($item) }}">
                                                    <input type="hidden" name="modelCode" value="{{ encrypt($item->code) }}">
                                                  </form> --}}
                                                </small>
                                              </h3>
                                            </div>
                                          @endif
                                        </div>
                                        <div class="d-flex flex-row mb-1 with_attachments">
                                          @if(count($attachments) > 0)
                                            @php
                                              $extension = pathinfo($attachments->first()->attachment, PATHINFO_EXTENSION);
                                              $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                                              $isDocument = in_array($extension, ['pdf', 'doc', 'docx', 'txt']);
                                            @endphp
                                            
                                            @if ($isImage)
                                              @php
                                                $hasImage = true;
                                              @endphp
                                              <div class="item">
                                                <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}" class="imageLink">
                                                  <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                                                </a>
                                              </div>
                                            @elseif ($isDocument)
                                              <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}">
                                                <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                                              </a>
                                            @endif
                                          @endif
                                        </div>
                                      </div>
                                    </div>
                                    <div class="col-md-1 col-1">
                                      <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
                                        <i class="ti ti-trash icon"></i>
                                      </button>
                                    </div>
                                  </div>
                                @endforeach
                              </div>
                              <div class="mb-2">
                                <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $pr->total_amt ?? '0.00' }}">
                                  <strong>Total:</strong>
                                  <strong id="total_amt_breakdown" style="border-bottom-style: double;">{{ number_format($pr->total_amt) ?? '0.00' }}</strong>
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
                                    <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="0"><label for="yes" class="me-1">Yes</label>
                                    <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="1" checked><label for="no" class="me-4">No</label>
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
                              @include('_partials.validation', [
                                'valid' => 'Looks good!',
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                            <td class="col-8 ps-2" id="ca_project_readonly" style="display:none;">
                              <span id="project_readonly_span"></span>
                            </td>
                            <td class="col-8 p-2" id="ca_project_required">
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
@include('_partials.modals.repeater-delete')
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
  @include('_partials.modals.replacepd', ['entity' => 'Media File'])
  @include('_partials.modals.rename')
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@include('_partials.modals.vendor-create-js')
@include('_partials.modals.project-create-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.prf-validation-js')
@include('_partials.amount-masking-repeater-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'payment-requests',
  'entry' => $pr->id,
  'modelClass' => get_class($pr)
])
@include('_partials.jshelpers.currency-format-js')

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
    switch (selectOption) {
      @foreach($cashAdvances as $ca)
        case "{{ $ca->id }}":
          $('#requestor_readonly_span').text("{{ $ca->requestor }}");
          $('#purpose_readonly_span').text("{{ $ca->purpose }}");
          $('#budget-total-amt-double').text("{{ monefy($ca->budget_amt) }}");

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
    switch (selectOption) {
      @foreach($projectCashAdvances as $pca)
        case "{{ $pca->id }}":
          $('#project_readonly_span').html("{{ $pca->project?->name }}/<strong>{{ $organization->name }}</strong>");
          $('#requestor_readonly_span').text("{{ $pca->requestor }}");
          $('#purpose_readonly_span').text("{{ $pca->purpose }}");
          $('#budget-total-amt-double').text("{{ monefy($pca->budget_amt) }}");

          var mapLiquidations = {!! $pca->liquidations->toJson() !!};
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
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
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
    if(document.getElementById('birform_yes').checked) {
      document.getElementById('taxcode-selector').disabled = false;
    }else if(document.getElementById('birform_no').checked) {
      document.getElementById('taxcode-selector').disabled = true;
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
          $(this).find('.expense_file').removeClass('d-none');
          $(this).find('.expense_item_file').prop('required',true);
          $(this).find('.expense_purpose').removeClass('col-12');
          $(this).find('.with_attachments').addClass('d-none');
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
      event.preventDefault();
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      document.getElementById('prf-form').reset()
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
          flashAlert('Total expense amount must be greater than zero.');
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
<script>
  $(document).ready(function() {
    $('#entity-replacepd').on('show.bs.modal', function(e) {
      var link = $(e.relatedTarget),
        uuid = link.data('uuid'),
        modal = $(this);

        $('#replacepd-btn').on('click', function () {
          $('#file-inputpd-' + uuid).click();
        });

        $('#file-inputpd-' + uuid).on('change', function () {
            $('#replacementpd-form-' + uuid).submit();
        });
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('#atmt-rename').on('show.bs.modal', function(e) {
      var link = $(e.relatedTarget),
        url = link.data('url'),
        modal = $(this);

        $('#rename-file-field').val(link.data('filename'));
        $('#atmt-rename-form').attr('action', url);
    });
  });
</script>
@endsection
