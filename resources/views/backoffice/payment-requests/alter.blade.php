@extends('_layouts.portal')

@section('title', 'Alter Payment Request')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/forms/repeater.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css') }}">
@include('_partials.solarform-style')
<style>
  .alert-container .alert {
    width: 100%;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <a class="nav-link active" data-bs-toggle="tab" href="#tab-document-data" role="tab">Document Data</a>
    </li>
    <li class="nav-item" role="presentation">
      <a class="nav-link" data-bs-toggle="tab" href="#tab-audit-trail" role="tab">Audit Trail</a>
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" id="tab-document-data" role="tabpanel">
      <div class="row">
        <div class="col-lg-9 mb-3">
          <div class="row">
            <div class="card card-lg">
              <form id="prf-form" class="needs-validation" novalidate action="{{ route('portal.backoffice.payment-requests.update', ['payment_request' => encrypt($pr->code)]) }}" method="POST" enctype="multipart/form-data">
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
                    <div class="col-lg-10">
                      <div class="card-table table-responsive">
                        <table class="table table-bordered table-vcenter" style="border-color: black;">
                          <tbody>
                            <tr id="ca-widget" style="display: none;">
                              @livewire('outflows.payment-request.cash-advance-select', [
                                'caid' => $pr->cashAdvance?->code != null ? encrypt($pr->cashAdvance?->code) : null,
                                'model_type' => encrypt('CashAdvance'),
                                'form_type' => 'edit',
                              ])
                            </tr>
                            <tr id="pca-widget" style="display: none;">
                              @livewire('outflows.payment-request.project-cash-advance-select', [
                                'caid' => $pr->projectCashAdvance?->code != null ? encrypt($pr->projectCashAdvance?->code) : null,
                                'model_type' => encrypt('ProjectCashAdvance'),
                                'form_type' => 'edit',
                              ])
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2">Branch Code:</td>
                              <td class="col-9 ps-2">
                                @include('_partials.displays.org-branch', ['branchOwner' => $pr])
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2">
                                Reference Code: <br>
                                <span class="text-muted fs-6">(Optional)</span>
                              </td>
                              <td class="col-9 ps-2">
                                <input type="text"
                                  id="code_optional_field"
                                  name="code_optional"
                                  value="{{ old('code_optional', $pr->code_optional) }}"
                                  class="form-control"
                                  maxlength="30"
                                  pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
                                  placeholder="Enter reference code" />
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2">
                                <label class="form-label requried">Requested By:</label>
                              </td>
                              <td class="col-8 ps-2" id="ca_requestor_readonly" style="display: none;">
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
                                        <input class="cb-custom me-1" type="radio" id="caid" name="request_type" value="ca" {{ $pr->type == 'ca' ? 'checked' : '' }} required>
                                        <label for="caid">Cash Advance (For Liquidation)</label>
                                      </td>
                                      <td class="ps-1">
                                        <input class="cb-custom me-1" type="radio" id="invp" name="request_type" value="ip" {{ $pr->type == 'ip' ? 'checked' : '' }} required>
                                        <label for="invp">Invoice Payment</label>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td class="ps-0">
                                        <input class="cb-custom me-1" type="radio" id="pcaid" name="request_type" value="pca" {{ $pr->type == 'pca' ? 'checked' : '' }} required>
                                        <label for="pcaid">Project Cash Advance (For Liquidation)</label>
                                      </td>
                                      <td class="ps-1">
                                        <input class="cb-custom me-1" type="radio" id="reid" name="request_type" value="re" {{ $pr->type == 're' ? 'checked' : '' }} required>
                                        <label for="reid">Reimbursement</label>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td class="ps-0">
                                        <input class="cb-custom me-1" type="radio" id="drid" name="request_type" value="dr" {{ $pr->type == 'dr' ? 'checked' : '' }} required>
                                        <label for="drid">Disbursement Request</label>
                                      </td>
                                      <td class="ps-1">
                                        <input class="cb-custom me-1" type="radio" id="tpid" name="request_type" value="tp" {{ $pr->type == 'tp' ? 'checked' : '' }} required>
                                        <label for="tpid">Telex Payment</label>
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
                              <td class="col-8 ps-2" id="ca_purpose_readonly" style="display: none;">
                                <span id="purpose_readonly_span"></span>
                              </td>
                              <td class="col-8 p-1" id="ca_purpose_required">
                                <textarea class="form-control" data-bs-toggle="autosize" name="purpose"
                                  placeholder="Enter purpose..…"
                                  style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"
                                  required>{{ $pr->purpose ?? '-' }}</textarea>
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
                              <td class="col-4 trlabel ps-2">
                                <label class="form-label required">Payee Name:<br>
                                  <i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i>
                                </label>
                              </td>
                              <td class="col-8 p-2">
                                @livewire('masterlist.vendors.component.select-input', [
                                  'defaultValue' => $pr->payee_id
                                ])
                              </td>
                            </tr>
                            <tr style="display: none;" id="budget-portion">
                              <td class="col-4 trlabel ps-2">Budget Description and Breakdown:</td>
                              <td class="col-8 m-0 pb-1 pt-1">
                                @livewire('outflows.payment-request.budget-breakdown')
                              </td>
                            </tr>

                            <tr style="display: none;" id="expense-portion">
                              <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                              <td class="col-8" colspan="100">
                                @livewire('outflows.payment-request.payment-request-item', ['form_type' => 'edit', 'payment_request_id' => $pr->id])
                              </td>
                            </tr>

                            {{-- With BIR 2307 Form portion --}}
                            @livewire('outflows.payment-request.atc-breakdown-portion', [
                              'form_type' => 'edit',
                              'payment_request_id' => $pr->id,
                            ])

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
                              <td class="col-8 ps-2" id="ca_project_readonly" style="display: none;">
                                <span id="project_readonly_span"></span>
                              </td>
                              <td class="col-8 p-2" id="ca_project_required">
                                @livewire('masterlist.projects.component.select-input', [
                                  'notDisabled' => true,
                                  'req' => true,
                                  'note' => 'The selected Payee will be attached to the Project once this entry is saved.',
                                  'defaultValue' => $pr->project_id
                                ])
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

                  @if($pr->paymentRequestItems()->count() > 0)
                  <div class="row mt-3">
                    <div class="col-3"></div>
                    <div class="col-6 text-center">
                      <h1 style="font-weight: 800">PRF ATTACHMENTS</h1>
                    </div>
                    <div class="col-3"></div>
                  </div>
                  <div class="row mt-3 mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      @foreach ($pr->paymentRequestItems as $pri)
                        @php
                          $attachments = $pri->attachments;
                        @endphp
                        @if(count($attachments) > 0)
                          @include('_partials.attachment-display', ['model' => $pri, 'type' => 'uploaded-file'])
                        @else
                          <h3 class="mt-3">{{ $pri->code }}</h3>
                          @livewire('outflows.payment-request.item-upload-file', ['paymentRequestItem' => $pri])
                        @endif
                      @endforeach
                    </div>
                    <div class="col-1"></div>
                  </div>

                  <div class="row mt-3">
                    <div class="col-3"></div>
                    <div class="col-6 text-center">
                      <h1 style="font-weight: 800">PRF ALTERNATIVE DOC REFERENCE LINK</h1>
                    </div>
                    <div class="col-3"></div>
                  </div>
                  <div class="row mt-3 mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      @foreach ($pr->paymentRequestItems as $pri)
                        @php
                          $attachments = $pri->attachments;
                        @endphp
                        @if (count($attachments) > 0)
                          @include('_partials.attachment-display', ['model' => $pri, 'type' => 'document-link'])
                        @endif
                      @endforeach
                    </div>
                    <div class="col-1"></div>
                  </div>
                  @endif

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
            'removeDraft' => false,
            'submitId' => 'submit-btn',
            'submitText' => 'Save',
            'submitIcon' => 'device-floppy',
            'removeSubmit' => true
          ])

          @php($relatedVoucherEntries = collect()
            ->merge($pr->cashVouchers->map(fn ($v) => ['module' => 'Cash Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.cash-vouchers.alter', encrypt($v->code))]))
            ->merge($pr->checkVouchers->map(fn ($v) => ['module' => 'Check Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.check-vouchers.alter', encrypt($v->code))]))
            ->merge($pr->pettyCashVouchers->map(fn ($v) => ['module' => 'Petty Cash Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.petty-cash-vouchers.alter', encrypt($v->code))]))
            ->merge($pr->telexVouchers->map(fn ($v) => ['module' => 'Telex Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.telex-vouchers.alter', encrypt($v->code))]))
            ->merge($pr->disbursementVouchers->map(fn ($v) => ['module' => 'Disbursement Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.vouchers.alter', encrypt($v->code))]))
            ->all())
          @include('backoffice._partials.related-module-entries', ['entries' => $relatedVoucherEntries])

          <div class="card">
            <div class="card-body">
              <div id="item-removal-warning" class="alert alert-warning small mb-2" role="alert" style="display: none;"></div>
              <div class="text-muted small">
                <i class="ti ti-alert-circle me-1"></i>
                Removing an expense item with an uploaded attachment will also remove that attachment file when the form is saved.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="tab-audit-trail" role="tabpanel">
      @php($auditChecklistStatus = $auditChecklists['status'] ?? 'this status')
      @php($auditChecklists = array_merge($auditChecklists, \App\Support\BackofficeChecklist\PaymentRequestChecklist::build($pr, $auditChecklistStatus)))
      @include('backoffice._partials.document-audit-trail',
      ['entity' => $pr,
      'routePrefix' => 'portal.backoffice.payment-requests',
      'allowedStatuses' => $allowedStatuses,
      'auditChecklists' => $auditChecklists,
      'checklistStatus' => $auditChecklistStatus,
      'descriptionOptions' => \App\Support\BackofficeChecklist\PaymentRequestChecklist::descriptions([
          'created from cash advance',
          'created from project cash advance',
          'created from cash voucher',
          'created from check voucher',
          'created from petty cash voucher',
          'created from telex voucher',
          'created from disbursement voucher',
          'created from invoice payment',
          'created from wire transfer',
          'reviewed',
          'approved',
      ])])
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
@include('_partials.modals.rename')
@endsection

@section('vendor-scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('doi/js/vendors/jquery.repeater.min.js') }}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.prf-validation-js')
@include('_partials.amount-masking-repeater-js')
@include('_partials.amount-masking-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'payment-requests',
  'entry' => $pr->id,
  'modelClass' => get_class($pr)
])
@include('_partials.jshelpers.currency-format-js')

<script>
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script type="text/javascript">
  function clearform($flag) {
    if ($flag) {
      // $('#project_readonly').val('');
      $('#project_readonly_span').text('');
    }
    // $('#requestor_readonly').val('');
    $('#requestor_readonly_span').text('');
    // $('#purpose_readonly').val('');
    $('#purpose_readonly_span').text('');
    // $('#budget-total-amt-double').text('');
    $('#liquid-breakdown').html('');
  }
</script>
<script type="text/javascript">
  $(document).on("change", "#ca-select", function (e) {
    clearform();
    var selectOption = this.options[e.target.selectedIndex].value;
    Livewire.dispatch('budget_breakdown', { id: selectOption, model_classname: 'CashAdvance' });
    Livewire.dispatch('fetch_model_details', { id: selectOption, model_classname: 'CashAdvance' });
  });
</script>
{{-- @if(isset($pr->projectCashAdvance->id))
<script>
  $(document).ready(function() {
    $('#pca-select').val({{ $pr->projectCashAdvance->id }}).trigger('change');
  });
</script>
@endif --}}
<script type="text/javascript">
  $(document).on("change", "#pca-select", function (e) {
    clearform(1);
    var selectOption = this.options[e.target.selectedIndex].value;
    Livewire.dispatch('budget_breakdown', { id: selectOption, model_classname: 'ProjectCashAdvance' });
    Livewire.dispatch('fetch_model_project_details', { id: selectOption, model_classname: 'ProjectCashAdvance' });
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    if (document.getElementById('caid').checked) {
      $('#caid').click();
      $('#ca-select').trigger('change');
    } else if (document.getElementById('pcaid').checked) {
      $('#pcaid').click();
      $('#pca-select').trigger('change');
    } else if (document.getElementById('invp').checked) {
      $('#invp').click();
    } else if (document.getElementById('reid').checked) {
      $('#reid').click();
    } else if (document.getElementById('drid').checked) {
      $('#drid').click();
    } else if (document.getElementById('tpid').checked) {
      $('#tpid').click();
    }
  });

  $(document).ready(function () {
    if (document.getElementById('birform_yes').checked) {
      document.getElementById('taxcode-selector').disabled = false;
    } else if (document.getElementById('birform_no').checked) {
      $("#birform_no").click();
    }
  });
</script>
<script type="text/javascript">
  $("#rtype_conf input:radio").click(() => {
    clearform();
    if (document.getElementById('caid').checked) {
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

      var selectOption = $('#ca-select').val();
      Livewire.dispatch('budget_breakdown', { id: selectOption, model_classname: 'CashAdvance' });
      Livewire.dispatch('fetch_model_details', { id: selectOption, model_classname: 'CashAdvance' });
    } else if (document.getElementById('pcaid').checked) {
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

      var selectOption = $('#pca-select').val();
      Livewire.dispatch('budget_breakdown', { id: selectOption, model_classname: 'ProjectCashAdvance' });
      Livewire.dispatch('fetch_model_project_details', { id: selectOption, model_classname: 'ProjectCashAdvance' });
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
      $("#expense-portion").find("input, button, submit, textarea, select").removeAttr("disabled");
    }
  });
</script>
<script type="text/javascript" defer>
  $('#submit-btn').click(function() {
    addHiddenInput('status', 'draft');
    document.getElementById('prf-form').dispatchEvent(new Event('submit'));
  });
  function addHiddenInput(name, value) {
    let input = $('#prf-form').find('input[name="' + name + '"]');

    if (input.length === 0) {
      $('#prf-form').append('<input type="hidden" name="' + name + '" value="' + value + '">');
    } else {
      input.val(value);
    }
  }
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

<script>
  $(document).on('click', '.pr-item-delete', function (e) {
    e.preventDefault();

    const $button = $(this);
    const hasAttachments = $button.data('has-attachments') === true || $button.data('has-attachments') === 'true';
    const itemIndex = $button.data('item-index');
    const message = hasAttachments
      ? 'This expense item has an uploaded attachment. Removing it here will also remove that attachment file when the form is saved. Continue?'
      : 'Remove this expense item?';

    Swal.fire({
      title: 'Confirm removal',
      text: message,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, remove it',
      cancelButtonText: 'Cancel',
      reverseButtons: true,
    }).then((result) => {
      if (result.isConfirmed) {
        Livewire.dispatch('remove-item', { index: itemIndex });
      }
    });
  });
</script>

<script>
  $(document).ready(function () {
    function getQuarterRange(year, quarter) {
      switch (quarter) {
        case 'Q1': return [moment(`${year}-01-01`), moment(`${year}-03-31`)];
        case 'Q2': return [moment(`${year}-04-01`), moment(`${year}-06-30`)];
        case 'Q3': return [moment(`${year}-07-01`), moment(`${year}-09-30`)];
        case 'Q4': return [moment(`${year}-10-01`), moment(`${year}-12-31`)];
        default: return [moment(`${year}-01-01`), moment(`${year}-12-31`)];
      }
    }

    function updateDateRangePicker() {
      let selectedYear = $('#select-period').val();
      let selectedQuarter = $('#quarter').val();

      const [startDate, endDate] = getQuarterRange(selectedYear, selectedQuarter);

      $('#daterange').daterangepicker({
        startDate: startDate,
        endDate: endDate,
        minDate: startDate,
        maxDate: endDate,
        locale: {
          format: 'MM/DD/YYYY'
        }
      });
    }

    updateDateRangePicker();

    $('#quarter, #select-period').change(function () {
      updateDateRangePicker();
    });
  });
</script>
@endsection
