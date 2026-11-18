@extends('_layouts.portal')

@section('title', 'Alter Project Cash Advance')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@include('_partials.solarform-style')
<style>
  .alert-container .alert{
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
    {{-- ========================= DOCUMENT DATA TAB ========================= --}}
    <div class="tab-pane fade show active" id="tab-document-data" role="tabpanel">
      <div class="row">
        <div class="col-lg-9 mb-3">
          <div class="row">
            <div class="card card-lg">
              {{-- FIX: $cipher is not compacted by backoffice edit(); use encrypt() inline --}}
              <form id="ca-form" class="needs-validation" novalidate action="{{ route('portal.backoffice.project-cash-advances.update', encrypt($advanceEntry->code)) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
                <div class="card-body p-3">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                  <section id="doc-title">
                    <h1 class="text-center">PROJECT CASH ADVANCE FORM</h1>
                    <div id="doc-id" class="text-center mb-3">
                      <strong>PCALF No. <u>{{ $advanceEntry->code }}</u></strong>
                    </div>
                  </section>
                  <div class="row mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      <div class="card-table table-responsive">
                        <table class="table table-bordered" style="border-color:black;">
                          <tbody>
                            <tr>
                              <td class="col-3 trlabel no-bb ps-2">Branch Code:</td>
                              <td class="col-9 p-1 no-bb">
                                @include('_partials.displays.org-branch', ['branchOwner' => $advanceEntry])
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb">Reference Code:</td>
                              <td class="col-9 p-2 no-bb">
                                <input type="text"
                                  id="code_optional_field"
                                  name="code_optional"
                                  value="{{ $advanceEntry->code_optional ?? old('code_optional') }}"
                                  class="form-control"
                                  maxlength="30"
                                  pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
                                  placeholder="Enter reference code" />
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel no-bb ps-2">Project Name:<x-req /></td>
                              <td class="col-9 p-2 no-bb">
                                @livewire('masterlist.projects.component.select-input', [
                                  'notDisabled' => true,
                                  'req' => true,
                                  'defaultValue' => $advanceEntry->project_id
                                ])
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel no-bb ps-2">Requested By:<x-req /></td>
                              <td class="col-9 p-1 no-bb">
                                <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ $advanceEntry->requestor ?? old('requestor') }}"  placeholder="Enter requestor name.." required>
                                @include('_partials.validation', [
                                  'invalid' => 'enter requestor name'
                                ])
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb">Request Date:<x-req /></td>
                              <td class="col-9 p-1 no-bb">
                                <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date"  required value="{{ $advanceEntry->request_date ?? date('Y-m-d') }}">
                                @include('_partials.validation', [
                                  'invalid' => 'enter date of the request'
                                ])
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb">Purpose:<x-req /></td>
                              <td class="col-9 p-1 no-bb">
                                <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ $advanceEntry->purpose ?? old('purpose') }}"  placeholder="Enter purpose.." required>
                                @include('_partials.validation', [
                                  'invalid' => 'enter purpose of your request'
                                ])
                              </td>
                            </tr>
                            @if(count($advanceEntry->projectBudgetItems) > 0)
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb">Budget Breakdown:<x-req /><br><i class="trnorm">(as estimated)</i></td>
                              <td class="col-9 lqitem-repeater m-0 pb-0 pt-1 no-bb">
                                <div data-repeater-list="lq_item_group" class="repeater">
                                  <div class="row">
                                    <div class="col-12 mb-1">
                                      <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Budget Item</button>
                                    </div>
                                  </div>
                                  @foreach($advanceEntry->projectBudgetItems as $lq)
                                  <div class="row mb-1" data-repeater-item>
                                    <div class="col-md-11 col-11">
                                      <div class="row">
                                        <div class="col-4">
                                          <div class="form-floating mb-1">
                                            <input type="text" class="form-control lq_budget_item @error('lq_budget_item') is-invalid @enderror" name="lq_budget_item" autocomplete="off" value="{{ $lq->budget_item }}" required>
                                            <label for="lq_budget_item">Budget Item <x-req /></label>
                                            @include('_partials.validation', [
                                              'invalid' => 'enter buget item'
                                            ])
                                          </div>
                                        </div>
                                        <div class="col-4">
                                          <div class="form-floating input-icon mb-1">
                                            <span class="input-icon-addon mt-3" style="width:10px;">
                                              {{ getCurrencySymbol() }}
                                            </span>
                                            <input type="text" class="maskedInput form-control lq_budget_amtx @error('lq_budget_amt') is-invalid @enderror" data-hidden-input="lq_budget_amt1" autocomplete="off" value="{{ $lq->budget_amt }}" required/>
                                            <input type="hidden" id="lq_budget_amt1" name="lq_budget_amt" class="lq_budget_amt" />
                                            <label for="lq_budget_amt">Budget Amount <x-req /></label>
                                            @include('_partials.validation', [
                                              'invalid' => 'enter budget amount'
                                            ])
                                          </div>
                                        </div>
                                        <div class="col-4">
                                          <div class="form-floating mb-1">
                                            <input type="text" class="form-control lq_purpose @error('lq_purpose') is-invalid @enderror" name="lq_purpose" autocomplete="off" value="{{ $lq->purpose }}" required>
                                            <label for="lq_purpose">Purpose <x-req /></label>
                                            @include('_partials.validation', [
                                              'invalid' => 'enter purpose'
                                            ])
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="py-2 ps-2 col-md-1 col-1">
                                      <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
                                        <i class="ti ti-trash icon"></i>
                                      </button>
                                    </div>
                                  </div>
                                  @endforeach
                                </div>
                                <div class="mt-1 mb-1">
                                  <input type="hidden" name="budget_amt" id="budget_amt" value="{{ $advanceEntry->budget_amt }}" required>
                                    <strong>Total Budget Amount:</strong>
                                    <strong id="total_amt_breakdown"><span class="text-success me-1">{{ monefy($advanceEntry->budget_amt) }}</span><i class="ti ti-checks text-success"></i></strong>
                                  </div>
                              </td>
                            </tr>
                            <input type="hidden" name="liquidation_flag" value="1" id="liquidation_flag">
                            @else
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb">Budget Amount:<x-req /></td>
                              <td class="col-9 p-1 no-bb">
                                <div class="input-icon">
                                  <span class="input-icon-addon" style="width:10px">
                                    {{ getCurrencySymbol() }}
                                  </span>
                                  <input class="maskedInput form-control input-right-radius" id="budget-amount" data-hidden-input="budget_amt" min="1" value="{{ $advanceEntry->budget_amt }}" placeholder="Amount" required oninput="checkZero(this)" />
                                  <input type="hidden" id="budget_amt" name="budget_amt" value="{{ $advanceEntry->budget_amt }}" />
                                  @include('_partials.validation', [
                                    'invalid' => 'enter budget amount'
                                  ])
                                </div>
                              </td>
                            </tr>
                            @endif
                            <input type="hidden" name="status" value="draft" id="ca_status">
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

          @if($advanceEntry->liquidations->count() > 0)
          <div class="row">
            <div class="card card-lg mt-3">
              <div class="card-body p-3">
                @livewire('outflows.project-cash-advance.liquidation-breakdown-input', [
                  'projectCashAdvance' => $advanceEntry,
                  'budget_amount_from_entry' => $advanceEntry->budget_amt,
                ])
              </div>
            </div>
          </div>
          @endif

          @if($advanceEntry->variance_value != 0)
          <div class="row">
            <div class="card card-lg mt-3">
              <div class="card-body p-3">
                @livewire('outflows.cash-advance.calf-validation', ['advanceEntry' => $advanceEntry, 'type' => 'pca'])
              </div>
            </div>
          </div>
          @endif

          @php
            $hasDocLink = $advanceEntry->liquidations->some(function ($item) {
              return $item->attachments->contains(fn($a) => !empty($a->document_link));
            });
          @endphp

          @if($hasDocLink)
          <div class="row">
            <div class="card card-lg mt-3">
              <div class="card-body p-3">
                <section id="doc-title">
                  <h1 class="text-center">LIQUIDATION ALTERNATIVE DOC REFERENCE LINK</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>PCALF No. <u>{{ $advanceEntry->code }}</u></strong>
                  </div>
                </section>
                @foreach($advanceEntry->liquidations as $item)
                  @php
                    $attachments = $item->attachments;
                  @endphp
                  @if(count($attachments) > 0)
                    @include('_partials.attachment-display', ['model' => $item, 'type' => 'document-link'])
                  @endif
                @endforeach
              </div>
            </div>
          </div>
          @endif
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
          @php($relatedEntries = [])
          @php($relatedPr = $advanceEntry->paymentRequest)
          @if($relatedPr)
            @php($relatedEntries[] = ['module' => 'Payment Request', 'code' => $relatedPr->code, 'url' => route('portal.backoffice.payment-requests.alter', encrypt($relatedPr->code))])
            @foreach($relatedPr->cashVouchers as $v)
              @php($relatedEntries[] = ['module' => 'Cash Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.cash-vouchers.alter', encrypt($v->code))])
            @endforeach
            @foreach($relatedPr->checkVouchers as $v)
              @php($relatedEntries[] = ['module' => 'Check Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.check-vouchers.alter', encrypt($v->code))])
            @endforeach
            @foreach($relatedPr->pettyCashVouchers as $v)
              @php($relatedEntries[] = ['module' => 'Petty Cash Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.petty-cash-vouchers.alter', encrypt($v->code))])
            @endforeach
            @foreach($relatedPr->telexVouchers as $v)
              @php($relatedEntries[] = ['module' => 'Telex Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.telex-vouchers.alter', encrypt($v->code))])
            @endforeach
            @foreach($relatedPr->disbursementVouchers as $v)
              @php($relatedEntries[] = ['module' => 'Disbursement Voucher', 'code' => $v->code, 'url' => route('portal.backoffice.vouchers.alter', encrypt($v->code))])
            @endforeach
          @endif
          @include('backoffice._partials.related-module-entries', ['entries' => $relatedEntries])
        </div>
      </div>
    </div>

    {{-- ========================= AUDIT TRAIL TAB ========================= --}}
    <div class="tab-pane fade" id="tab-audit-trail" role="tabpanel">
      @php($auditChecklistStatus = $auditChecklists['status'] ?? 'this status')
      @php($auditChecklists = array_merge($auditChecklists, \App\Support\BackofficeChecklist\CashAdvanceChecklist::build($advanceEntry, $auditChecklistStatus)))
      @include('backoffice._partials.document-audit-trail', ['entity' => $advanceEntry, 'routePrefix' => 'portal.backoffice.project-cash-advances', 'allowedStatuses' => $allowedStatuses, 'auditChecklists' => $auditChecklists, 'checklistStatus' => $auditChecklistStatus, 'descriptionOptions' => \App\Support\BackofficeChecklist\CashAdvanceChecklist::descriptions()])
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
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.amount-masking-js')
@include('_partials.amount-masking-repeater-js')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'project-cash-advances',
  'entry' => $advanceEntry->id,
  'modelClass' => get_class($advanceEntry)
])
@include('_partials.jshelpers.currency-format-js')
 <script type="text/javascript">
  if ($(".lqitem-repeater").length) {
    $(".lqitem-repeater").repeater({
      isFirstItemUndeletable: false,
      show: function () {
        $(this).find('.lq_budget_amtx').val(''); // Clear the visible input field
        $(this).find('.lq_budget_amt').val('');  // Clear the hidden input field
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        document.getElementById('repeater-delete').addEventListener('click', function(){
          deleteElement();
          $( ".lq_budget_amt" ).trigger( "change" );
        })
      }
    });
  }
</script>
<script type="text/javascript">
  var totalText = $('#total_amt_breakdown');
  var totalinp = $('#budget_amt');
  var repeater = $(".lqitem-repeater");
  //Iterate through each repeater Textbox and add change event handler
  repeater.on("change", ".lq_budget_amtx", function () {
    var total = 0;
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    repeater.find(".lq_budget_amt").each(function () {
      if (!isNaN(this.value) && this.value.length != 0) {
        total += parseFloat(this.value);
      }
    });
    totalinp.val(parseFloat(total));
    totalText.html('<span class="text-success me-1">' + formatCurrency(total) + '</span><i class="ti ti-checks text-success"></i>');
  });
</script>
<script type="text/javascript" defer>
  $('#reset-btn').click(function(event) {
    event.preventDefault();
    let alert = document.getElementById("alert-success")
    alert.classList.remove("d-none");
    document.getElementById("success-msg").innerHTML = 'Form Reset!, Success!'
    setTimeout(function() {
      alert.classList.add('fade-out');
    }, 1100);
    document.getElementById('ca-form').reset()
  });
  $('#submit-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('draft');
      document.getElementById('ca-form').dispatchEvent(new Event('submit'));
    } else {
      flashAlert('Invalid, amount must be greater than zero.');
    }
  });
</script>
@endsection
