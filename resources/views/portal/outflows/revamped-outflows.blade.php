@extends('_layouts.portal')

@section('title', 'Outflows')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">

    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          {{-- @include('_partials.steps', ['statuses' => $statuses, 'model' => $invoice]) --}}
        </div>
      </div>
      <!-- /statuses -->
      <div id="outflows-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          {{-- @include('_particles.org-info', ['organization' => $org]) --}}

          <section id="doc-title">
            <h1 class="text-center">PAYMENT REQUEST FORM</h1>
            <div id="doc-id" class="text-center mb-3"><strong>PRF No. <u>221005000001</u></strong></div>
          </section>

          <section id="prf-body" class="outflow-body px-5">
            <div class="table-responsive px-2">
              <table id="tbl-info" class="table-vcenter">
                <tbody>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                    <td class="col">Mira Jhontana Reyes</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                    <td class="col">Jul 03, 2023</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Type of Request:</label></td>
                    <td class="col">
                      <div class="row form-group">
                        <div class="col-auto me-2">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" name="req-type" checked>
                            <span class="form-check-label">Cash Advance (For Liquidation)</span>
                          </label>
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="req-type">
                            <span class="form-check-label pb-0">Cash Advance (For Liquidation)</span>
                          </label>
                        </div>
                        <div class="col-6">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" name="req-type">
                            <span class="form-check-label">Cash Advance (For Liquidation)</span>
                          </label>
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="req-type" readonly>
                            <span class="form-check-label">Cash Advance (For Liquidation)</span>
                          </label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Mode of Payment:</label></td>
                    <td class="col">
                      <div class="row form-group">
                        <div class="col-auto me-2">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" name="mop" checked>
                            <span class="form-check-label">Check Payment</span>
                          </label>
                          <label class="form-check">
                            <input class="form-check-input" type="radio" name="mop">
                            <span class="form-check-label">Petty Cash Voucher</span>
                          </label>
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="mop">
                            <span class="form-check-label">Telex Voucher</span>
                          </label>
                        </div>
                        <div class="col">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" name="mop" readonly>
                            <span class="form-check-label">Cash Payment</span>
                          </label>
                          <label class="form-check">
                            <input class="form-check-input" type="radio" name="mop" readonly>
                            <span class="form-check-label">Bank/Wire Transfer</span>
                          </label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                    <td class="col">Invoice Payment for Monthly Office Lease</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Required Payment Date:</label></td>
                    <td class="col">Jul 03, 2023</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
                    <td class="col">Scarlet Snow Reyes</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Expense Description and Breakdown:
                      (as applicable)</label>
                    </td>
                    <td class="col">
                      <div class="row px-3">
                        <table id="tbl-exp-breakdown" class="w-100">
                          <thead>
                            <tr>
                              <th>Expense Item</th>
                              <th>SD ID</th>
                              <th>Purpose</th>
                              <th>Amount</th>
                            </tr>
                          </thead>
                          <tbody>
                            <!-- !!!! NOTE !!!! If breakdown exists, show this -->
                            <tr>
                              <td>Gasoline</td>
                              <td>SD001</td>
                              <td>Full Tank Car Shuttle</td>
                              <td class="text-end">3,509.18</td>
                            </tr>
                            <tr>
                              <td>IPhone</td>
                              <td>SD002</td>
                              <td>Sample Purpose</td>
                              <td class="text-end">13,800.00</td>
                            </tr>

                            <!-- !!!! NOTE !!!! If no breakdown, show this  -->
                            <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                          </tbody>
                        </table>
                        <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                          <span class="pe-4">Total Amount Requested:</span>
                          <span id="prf-total-amt">17,309.18</span>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">With BIR Form 2307?</label></td>
                    <td class="col">
                      <div class="row form-group">
                        <div class="col-auto me-4">
                          <label class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="with-bir" checked>
                            <span class="form-check-label">Yes</span>
                          </label>
                          <label class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="with-bir" checked>
                            <span class="form-check-label">No</span>
                          </label>
                        </div>
                        <div class="col">
                          <div>ATC: <strong>WC010</strong></div>
                          <div>Tax Rate: <strong>10%</strong></div>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Special Instructions:</label></td>
                    <td class="col">Please deposit to AUB Bank</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Project/Client Name:</label></td>
                    <td class="col">DeepOffice Inc.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <section id="outflows-footer" class="mt-5 mb-3">
            <div class="row d-flex justify-content-center text-center">
              <div class="signatory-entry col-4">
                <div class="sign-title">Prepared By:</div>
                <div id="prep-by" class="fw-bold mt-4">Cyrix Joshua B. Corpuz</div>
                <div id="position">Associate Consultant</div>
              </div>
              <div class="signatory-entry col-4">
                <div class="sign-title">Reviewed By:</div>
                <div id="prep-by" class="fw-bold mt-4">Mira Jhontana C. Reyes</div>
                <div id="position">Assistant Manager</div>
              </div>
              <div class="signatory-entry col-4">
                <div class="sign-title">Approved By:</div>
                <div id="prep-by" class="fw-bold mt-4">Ricky Dela Cruz</div>
                <div id="position">Manager</div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
    <!-- !!!! NOTE !!!! Please refer to Inflows Print button -->
  </div>
</div>
@endsection


@section('vendor-scripts')
  <script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection