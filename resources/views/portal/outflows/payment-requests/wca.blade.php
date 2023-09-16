@extends('_layouts.portal')

@section('title', 'New Payment Request From Cash Advance')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
@include('_partials.solarform-style')
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="prf-form" action="{{ route('portal.payment-requests.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="card card-lg">
          <div class="card-body p-3">
            @include('_partials.displays.org-info', ['organization' => $organization])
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
                      <tr>
                        <td class="col-4 trlabel ps-2">Related CALF Entry:</td>
                        <td class="col-8 p-1">
                          <input type="hidden" name="cash_advance_id" value="{{ $advanceEntry->id }}">
                          <a href="{{ route('portal.cash-advances.show', vaultin($advanceEntry->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $advanceEntry->code }}</a>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 ps-2">
                          <input type="hidden" name="requestor" value="{{ $advanceEntry->requestor }}">
                          {{ $advanceEntry->requestor }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" size="40" required value="{{ date('Y-m-d') }}">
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
                                  <input class="cb-custom me-1" type="radio" id="caid" name="request_type" value="ca" checked readonly required>
                                  <label for="caid">Cash Advance (For Liquidation)</label>
                                </td>
                                <td class="ps-1">
                                  <input class="cb-custom me-1" type="radio" id="invp" name="request_type" value="ip" disabled>
                                  <label for="invp">Invoice Payment</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="brid" name="request_type" value="pca" disabled>
                                  <label for="brid">Project Cash Advance (For Liquidation)</label>
                                </td>
                                <td class="ps-1">
                                  <input class="cb-custom me-1" type="radio" id="reid" name="request_type" value="re" disabled>
                                  <label for="reid">Reimbursement</label>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Mode of Payment:<br><i>(Select One)</i></td>
                        <td class="col-8 trstrong p-1">
                          <table>
                            <tbody>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="cpid" name="mop" value="chv" required>
                                  <label for="cpid">Check Payment</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="cvid" name="mop" value="cav" required>
                                  <label for="cvid">Cash Payment</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="pcvid" name="mop" value="pcv" required>
                                  <label for="pcvid">Petty Cash Voucher</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="wtid" name="mop" value="wt" required>
                                  <label for="wtid">Bank/Wire Transfer</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="txvid" name="mop" value="txv" required>
                                  <label for="txvid">Telex Voucher</label>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                        <td class="col-8 ps-2">
                          <input type="hidden" name="purpose" value="{{ $advanceEntry->purpose }}">
                          {{ $advanceEntry->purpose }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payment Required Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('req_payment_date') is-invalid @enderror" name="req_payment_date" size="40" required value="{{ date('Y-m-d') }}">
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
                                <option id="{{ $payee->code }}" value="{{ $payee->id }}">{{ $payee->entry }}</option>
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
                      <tr>
                        <td class="col-4 trlabel ps-2">Budget Description and Breakdown:</td>
                        <td class="col-8 m-0 pb-1 pt-1">
                          <div class="row">
                            <div class="col-5 fw-bold">Budget Item</div>
                            <div class="col-5 fw-bold">Purpose</div>
                            <div class="col-2 fw-bold text-end">Amount</div>
                          </div>
                          <hr class="m-0 mt-0">
                          @foreach($advanceEntry->liquidations as $lq)
                          <div class="row">
                            <div class="col-5">{{ $lq->budget_item }}</div>
                            <div class="col-5">SD{{ $lq->purpose }}</div>
                            <div class="col-2 text-end">{{ monefy($lq->budget_amt) }}</div>
                          </div>
                          @endforeach
                          <hr class="m-0 mt-0">
                          <div class="row">
                            {{-- <div class="col-6"></div> --}}
                            <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                            <div class="col-3 text-end" style="border-bottom-style: double;">
                              {{ monefy($advanceEntry->budget_amt) }}
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          <textarea class="form-control" data-bs-toggle="autosize" id="spec_ins" name="instructions" placeholder="Write special instructions here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"></textarea>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 p-1">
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
                              <strong> /{{ $organization->name }}</strong>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <input type="hidden" name="status" value="draft" id="prf_status">
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>
            @include('_partials.signatories-form', ['signatories' => $signatories])
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <button id="prf-submit" class="btn btn-outline-yellow mb-1"><i class="ti ti-send icon"></i> Submit For Review</button>
              </div>
              <div class="d-grid gap-2">
                <hr class="m-0">
                <button id="prf-draft" class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="top">Save As Draft</span></button>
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
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
  $(".payeeselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    tags: true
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
      $('#prf_status').val('draft');
      $("#prf-form")[0].submit();
    });
    $('#prf-submit').click(function() {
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
    });
  </script>
@endsection
