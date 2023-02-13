@extends('_layouts.portal')

@section('title', 'New Project Cash Advance')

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
        <form id="ca-form" class="needs-validation" novalidate action="{{ route('portal.project-cash-advances.quickstore') }}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="card card-lg">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="org_logo" src="{{ getPrimeFile($org->logo) }}">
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
                          <select id="dynamic-option" name="project" class="form-control">
                            @foreach($projects as $project)
                              <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Requested By:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ old('requestor') }}" size="40" placeholder="Enter requestor name.." required>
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
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" size="40" required value="{{ date('Y-m-d') }}">
                          @error('request_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Purpose:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ old('purpose') }}" size="40" placeholder="Enter purpose.." required>
                          @error('purpose')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Budget Amount:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <div class="input-icon">
                            <span class="input-icon-addon" style="width:10px">
                              ₱
                            </span>
                            <input type="number" name="budget_amt" id="budget_amt" class="form-control @error('unit_budget_amtcost') is-invalid @enderror" size="40" placeholder="Budget Amount" value="0.00" step="0.1">
                            @error('budget_amt')
                              <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                              </span>
                            @enderror
                          </div>
                        </td>
                      </tr>
                      {{-- <tr>
                        <td class="col-3"></td>
                        <td class="col-9"></td>
                      </tr> --}}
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
                <input form="ca-form" type="text" class="form-control" name="approved_by" placeholder="Enter approved by..">
              </div>
              <div class="mb-2">
                <label class="form-label">Released By</label>
                <input form="ca-form" type="text" class="form-control" name="released_by" placeholder="Enter released by..">
              </div>
              <div class="mb-2">
                <label class="form-label">Validated By</label>
                <input form="ca-form" type="text" class="form-control" name="validated_by" placeholder="Enter validated by..">
              </div>
              <div class="mb-3">
                <label class="form-label">Liquidated By</label>
                <input form="ca-form" type="text" class="form-control" name="liquidated_by" placeholder="Enter liquidated by..">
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
        text: "Selected approver shall be notified..",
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