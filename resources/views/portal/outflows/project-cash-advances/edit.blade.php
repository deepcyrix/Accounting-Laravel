@extends('_layouts.portal')

@section('title', 'Edit Project Cash Advance')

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
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="ca-form" class="needs-validation" novalidate action="{{ route('portal.project-cash-advances.update', $cipher) }}" method="POST" enctype="multipart/form-data">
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
                            <td class="col-3 trlabel no-bb ps-2">Project Name:<x-req /></td>
                            <td class="col-9 p-2 no-bb">
                              @include('_partials.forms.fields.projects-dropdown')
                              @include('_partials.validation', [
                                'invalid' => 'enter project name'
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
                          @if(count($advanceEntry->liquidations) > 0)
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Budget Breakdown:<x-req /><br><i class="trnorm">(as estimated)</i></td>
                            <td class="col-9 lqitem-repeater m-0 pb-0 pt-1 no-bb">
                              <div data-repeater-list="lq_item_group">
                                <div class="row">
                                  <div class="col-12 mb-1">
                                    <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Budget Item</button>
                                  </div>
                                </div>
                                @foreach($advanceEntry->liquidations as $lq)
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
                                            &#8369;
                                          </span>

                                          <input type="number" class="form-control lq_budget_amt @error('lq_budget_amt') is-invalid @enderror" name="lq_budget_amt" autocomplete="off" value="{{ $lq->budget_amt }}" required>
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
                                    <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#pr-item-delete-modal" data-repeater-delete>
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
                                  &#8369;
                                </span>
                                <input type="number" name="budget_amt" id="budget_amt" class="form-control @error('unit_budget_amtcost') is-invalid @enderror"  placeholder="Budget Amount"
                                value="{{ $advanceEntry->budget_amt }}" step="0.1" required oninput="checkZero(this)">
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
            $( ".lq_budget_amt" ).trigger( "change" );
          } else if (result.dismiss === "cancel") {
          }
      });
      }
    });
  }
</script>
<script type="text/javascript">
  var totalText = $('#total_amt_breakdown');
  var totalinp = $('#budget_amt');
  var repeater = $(".lqitem-repeater");
  //Iterate through each repeater Textbox and add change event handler
  repeater.on("change", ".lq_budget_amt", function () {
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
  $('#draft-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('draft');
      document.getElementById('ca-form').dispatchEvent(new Event('submit'));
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
     $('#alert-con').append(errorToast);     }
  });
  $('#submit-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('submitted');
      document.getElementById('ca-form').dispatchEvent(new Event('submit'));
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
     $('#alert-con').append(errorToast);     }
  });
</script>
@endsection
