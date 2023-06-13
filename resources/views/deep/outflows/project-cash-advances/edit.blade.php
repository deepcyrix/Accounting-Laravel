@extends('_layouts.deep')

@section('title', 'Edit Project Cash Advance')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
@include('_partials.solarform-style')
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="ca-form" action="{{ route('deep.project-cash-advances.update', $cipher) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card card-lg">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="org_logo" src="{{ getPrimeFile($organization->logo) }}">
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">PROJECT CASH ADVANCE FORM</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table">
                    <tbody>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Project Name:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <select id="dynamic-option" name="project" class="projselect form-control">
                            @foreach($projects as $project)
                              <option value="{{ $project->id }}" {{ $projectCashAdvance->project->id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                            @endforeach
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Requested By:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ $projectCashAdvance->requestor ?? old('requestor') }}" size="40" placeholder="Enter requestor name.." required>
                          @error('requestor')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Request Date:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="datetime" class="form-control @error('request_date') is-invalid @enderror" name="request_date" size="40" required value="{{ $projectCashAdvance->request_date ?? date('Y-m-d') }}">
                          @error('applied_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Purpose:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ $projectCashAdvance->purpose ?? old('purpose') }}" size="40" placeholder="Enter purpose..">
                          @error('purpose')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3"></td>
                        <td class="col-9"></td>
                      </tr>
                      @if(count($projectCashAdvance->liquidations) > 0)
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Budget Breakdown:<x-req /><br><i class="trnorm">(as estimated)</i></td>
                        <td class="col-9 lqitem-repeater m-0 pb-0 pt-1 no-bb">
                          <div data-repeater-list="lq_item_group">
                            <div class="row">
                              <div class="col-12 mb-1">
                                <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Budget Item</button>
                              </div>
                            </div>
                            @foreach($projectCashAdvance->liquidations as $lq)
                            <div class="row mb-1" data-repeater-item>
                              <div class="col-md-11 col-11">
                                <div class="row">
                                  <div class="col-4">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control lq_budget_item @error('lq_budget_item') is-invalid @enderror" name="lq_budget_item" autocomplete="off" value="{{ $lq->budget_item }}">
                                      <label for="lq_budget_item">Budget Item <x-req /></label>
                                      @error('lq_budget_item')
                                          <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                        @enderror
                                    </div>
                                  </div>
                                  <div class="col-4">
                                    <div class="form-floating input-icon mb-3">
                                      <span class="input-icon-addon mt-3" style="width:10px;">
                                        ₱
                                        </span>
                                      <input type="number" class="form-control lq_budget_amt @error('lq_budget_amt') is-invalid @enderror" name="lq_budget_amt" autocomplete="off" value="{{ $lq->budget_amt }}">
                                      <label for="lq_budget_amt">Budget Amount <x-req /></label>
                                      @error('lq_budget_amt')
                                          <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                        @enderror
                                    </div>
                                  </div>
                                  <div class="col-4">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control lq_purpose @error('lq_purpose') is-invalid @enderror" name="lq_purpose" autocomplete="off" value="{{ $lq->purpose }}">
                                      <label for="lq_purpose">Purpose <x-req /></label>
                                      @error('lq_purpose')
                                          <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                        @enderror
                                    </div>
                                  </div>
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
                          <div class="mt-2">
                            <input type="hidden" name="budget_amt" id="budget_amt" value="{{ $projectCashAdvance->budget_amt }}">
                              <strong>Total Budget Amount:</strong>
                              <strong id="total_amt_breakdown"><span class="text-success me-1">{{ monefy($projectCashAdvance->budget_amt) }}</span><i class="ti ti-checks text-success"></i></strong>
                            </div>
                        </td>
                        <input type="hidden" name="liquidation_flag" value="1" id="liquidation_flag">
                      </tr>
                      @else
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Budget Amount:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <div class="input-icon">
                            <span class="input-icon-addon" style="width:10px">
                              ₱
                            </span>
                            <input type="number" name="budget_amt" id="budget_amt" class="form-control @error('unit_budget_amtcost') is-invalid @enderror" size="40" placeholder="Budget Amount"
                            value="{{ $projectCashAdvance->budget_amt }}" step="0.1">
                            @error('budget_amt')
                              <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                              </span>
                            @enderror
                          </div>
                        </td>
                        <input type="hidden" name="liquidation_flag" value="0" id="liquidation_flag">
                      </tr>
                      @endif
                      <input type="hidden" name="status" value="draft" id="ca_status">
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
            {{-- <div class="col-12"> --}}
              <div class="mb-2">
                <label class="form-label">Approved By</label>
                <input form="ca-form" type="text" class="form-control" name="approved_by" value="{{ $projectCashAdvance->approved_by }}" placeholder="Enter approved by..">
              </div>
              <div class="mb-2">
                <label class="form-label">Released By</label>
                <input form="ca-form" type="text" class="form-control" name="released_by" value="{{ $projectCashAdvance->released_by }}" placeholder="Enter released by..">
              </div>
              <div class="mb-2">
                <label class="form-label">Validated By</label>
                <input form="ca-form" type="text" class="form-control" name="validated_by" value="{{ $projectCashAdvance->validated_by }}" placeholder="Enter validated by..">
              </div>
              <div class="mb-3">
                <label class="form-label">Liquidated By</label>
                <input form="ca-form" type="text" class="form-control" name="liquidated_by" value="{{ $projectCashAdvance->liquidated_by }}" placeholder="Enter liquidated by..">
              </div>
              <div class="d-flex bd-highlight mb-2">
                <div class="bd-highlight">
                  <button id="caf-draft" class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="left"> Draft</span></button>
                </div>
                <div class="ms-auto bd-highlight">
                  <button id="caf-submit" class="btn btn-success"><i class="ti ti-printer icon"></i> Save For Printing</button>
                </div>
              </div>
              <div class="d-grid gap-2">
                <hr class="m-0 p-0">
                <button id="caf-reset" class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
              </div>
            {{-- </div> --}}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script>
  $("#dynamic-option").select2({
    placeholder: "Select Projects..",
    tags: true
  });
</script>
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
    totalText.html('<span class="text-success me-1">' + formatter.format(total) + '</span><i class="ti ti-checks text-success"></i>');
  });
</script>
<script type="text/javascript">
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
<script type="text/javascript" defer>
  $('#caf-reset').click(function(event) {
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
        $("#ca-form")[0].reset();
      } else if (result.dismiss === "cancel") {
      }
    });
  });
  $('#caf-draft').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('draft');
      $("#ca-form")[0].submit();
    } else {
      toastr.error('Budget amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
    }
  });
  $('#caf-submit').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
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
          $('#ca_status').val('submitted');
          $("#ca-form")[0].submit();
        } else if (result.dismiss === "cancel") {
        }
      });
    } else {
      toastr.error('Budget amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
    }
  });
</script>
@endsection