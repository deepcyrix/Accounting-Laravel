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
            <form id="ca-form" class="needs-validation" novalidate action="{{ route('portal.project-cash-advances.quickstore') }}" method="POST" enctype="multipart/form-data">
              @csrf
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
                            <td class="col-3 trlabel no-bb ps-2">Branch Code:</td>
                            <td class="col-9 p-1 no-bb">
                              @include('_partials.displays.org-branch')
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Reference Code:</td>
                            <td class="col-9 p-2 no-bb">
                              <input type="text"
                                id="code_optional_field"
                                name="code_optional"
                                value="{{ old('code_optional') }}"
                                class="form-control"
                                maxlength="30"
                                pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
                                placeholder="Enter reference code" />
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Project Name:<x-req /></td>
                            <td class="col-9 p-1 no-bb">
                              @livewire('masterlist.projects.component.select-input', [
                                'notDisabled' => true,
                                'req' => true,
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Requested By:<x-req /></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ old('requestor') }}"  placeholder="Enter requestor name.." required>
                              @include('_partials.validation', [
                                'invalid' => 'enter requestor name'
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Request Date:<x-req /></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date"  required value="{{ old('request_date', date('Y-m-d')) }}">
                              @include('_partials.validation', [
                                'invalid' => 'enter date of the request'
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Purpose:<x-req /></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ old('purpose') }}"  placeholder="Enter purpose.." required>
                              @include('_partials.validation', [
                                'invalid' => 'enter purpose of your request'
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Budget Amount:<x-req /></td>
                            <td class="col-9 p-1 no-bb">
                              <div class="input-group">
                                <span class="input-group-text" style="height: 36px; background-color: transparent;">
                                  {{ getCurrencySymbol() }}
                                </span>
                                <input class="maskedInput form-control input-right-radius" id="budget-amount" data-hidden-input="budget_amt" min="1" value="{{ old('budget_amt') != null ? format2Dec(old('budget_amt')) : null }}" placeholder="Amount" required oninput="checkZero(this)" />
                                <input type="hidden" id="budget_amt" name="budget_amt" value="{{ old('budget_amt') }}" />
                                @include('_partials.validation', [
                                  'invalid' => 'enter budget amount'
                                ])
                              </div>
                            </td>
                          </tr>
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
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>

        @include('_partials.form-group-buttons', [
          'submitText' => 'Set For Approval',
          'submitIcon' => 'circle-dashed-check',
          'removeSubmit' => false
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
  {{-- @include('_partials.modals.project-create') --}}
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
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
    let alert = document.getElementById("alert-success")
    alert.classList.remove("d-none");
    document.getElementById("success-msg").innerHTML = 'Form Reset!, Success!'
    setTimeout(function() {
      alert.classList.add('fade-out');
    }, 1100);
    document.getElementById('ca-form').reset()
  });
  $('#draft-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('draft');
      document.getElementById('ca-form').dispatchEvent(new Event('submit'));
    } else {
      flashAlert('Invalid, amount must be greater than zero.');
    }
  });
  $('#submit-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('submitted');
      document.getElementById('ca-form').dispatchEvent(new Event('submit'));
    } else {
      flashAlert('Invalid, amount must be greater than zero.');
    }
  });
</script>
@endsection
