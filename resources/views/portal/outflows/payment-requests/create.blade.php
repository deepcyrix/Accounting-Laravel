<!-- AI-CONTEXT-NOTE:{"R":"New Payment Request create form; hosts payment-request-item Livewire component and its expense item delete handler.","IDD":[{"?":"Expense item deletion handled via delegated jQuery click dispatching Livewire remove-item event to PaymentRequestItem component"}],"A":[{"!!!":"resources/views/livewire/outflows/payment-request/payment-request-item.blade.php","CRITICAL":"Delete button class/data attributes must stay in sync with .pr-item-delete handler here"}],"AB":[{"?":"sweetalert2 CDN include in this file","What changes impact Swal availability for delete confirm"}],"E":[{"!!!":"Manual: create PR page, add second expense item, delete icon must show Swal confirm and remove row","*":"Verify request_type radio toggles still enable/disable expense-portion"}]} -->
@extends('_layouts.portal')
@section('title', 'New Payment Request')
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

        .wrap-requestor {
            white-space: normal !important;
            word-break: break-word;
            min-width: 280px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-lg-9 mb-3">
                <div class="row">
                    <div class="card card-lg">
                        <form id="prf-form" class="needs-validation" novalidate
                            action="{{ route('portal.payment-requests.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="card-body p-3">
                                @include('_partials.displays.org-info', ['organization' => $organization])
                                <section id="doc-title">
                                    <h1 class="text-center">PAYMENT REQUEST FORM</h1>
                                    <div id="doc-id" class="text-center mb-3">
                                        <strong>PRF No.
                                            <span class="text-muted fs-4">
                                                <<<span> Auto <span>>></span>
                                        </strong>
                                    </div>
                                </section>
                                <div class="row mb-3">
                                    <div class="col-1"></div>
                                    <div class="col-lg-10">
                                        <div class="card-table">
                                            <table class="table table-bordered table-vcenter" style="border-color:black;">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-3 trlabel ps-2">Branch Code:</td>
                                                        <td class="col-9 ps-2">
                                                            @include('_partials.displays.org-branch', ['branchOwner' => $branchOwner ?? null])
                                                        </td>
                                                    </tr>
                                                    <tr id="ca-widget" style="display:none;">
                                                        @livewire('outflows.payment-request.cash-advance-select', [
                                                            'caid' => request()->get('caid'),
                                                            'model_type' => request()->get('model_type'),
                                                        ])
                                                    </tr>
                                                    <tr id="pca-widget" style="display:none;">
                                                        @livewire('outflows.payment-request.project-cash-advance-select', [
                                                            'caid' => request()->get('caid'),
                                                            'model_type' => request()->get('model_type'),
                                                        ])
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
                                                          value="{{ old('code_optional') }}"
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
                                                        <td class="col-9 ps-2" id="ca_requestor_readonly"
                                                            style="display:none;">
                                                            <span id="requestor_readonly_span"></span>
                                                        </td>
                                                        <td class="col-8 p-1" id="ca_requestor_required">
                                                            <input type="text"
                                                                class="form-control @error('requestor') is-invalid @enderror"
                                                                name="requestor" value="{{ old('requestor') }}"
                                                                id="requestor-input" placeholder="Enter requestor name.."
                                                                required>
                                                            @include('_partials.validation', [
                                                                'invalid' => 'enter requestor name',
                                                            ])
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-3 trlabel ps-2">Request Date:</td>
                                                        <td class="col-9 p-1">
                                                            <input type="date"
                                                                class="form-control @error('request_date') is-invalid @enderror"
                                                                name="request_date" required
                                                                value="{{ old('request_date', date('Y-m-d')) }}">
                                                            @include('_partials.validation', [
                                                                'invalid' => 'enter request date',
                                                            ])
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-3 trlabel ps-2">Type of Request:<br><i>(Select
                                                                One)</i></td>
                                                        <td class="col-9 trstrong p-1" id="rtype_conf">
                                                            <table>
                                                                <tbody>
                                                                    @php
                                                                        $caid = null;
                                                                        $pcaid = null;
                                                                        $model_type =
                                                                            request()->get('model_type') !== null
                                                                                ? decrypt(request()->get('model_type'))
                                                                                : null;
                                                                        if ($model_type == 'CashAdvance') {
                                                                            $caid = request()->get('caid');
                                                                        } elseif ($model_type == 'ProjectCashAdvance') {
                                                                            $pcaid = request()->get('caid');
                                                                        }
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="ps-0">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="caid" name="request_type"
                                                                                value="ca"
                                                                                {{ !empty($caid) ? 'checked' : '' }}
                                                                                @checked(old('request_type') === 'ca')
                                                                                @disabled($pcaid) required>
                                                                            <label for="caid">Cash Advance (For
                                                                                Liquidation)</label>
                                                                        </td>
                                                                        <td class="ps-1">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="invp" name="request_type"
                                                                                value="ip" @checked(old('request_type') === 'ip')
                                                                                @disabled($caid || $pcaid) required>
                                                                            <label for="invp">Invoice Payment</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ps-0">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="pcaid" name="request_type"
                                                                                value="pca" @checked(old('request_type') === 'pca' || $pcaid)
                                                                                @disabled($caid) required>
                                                                            <label for="pcaid">Project Cash Advance (For
                                                                                Liquidation)</label>
                                                                        </td>
                                                                        <td class="ps-1">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="reid" name="request_type"
                                                                                value="re" @checked(old('request_type') === 're')
                                                                                @disabled($caid || $pcaid) required>
                                                                            <label for="reid">Reimbursement</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ps-0">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="drid" name="request_type"
                                                                                value="dr" @checked(old('request_type') === 'dr')
                                                                                @disabled($caid || $pcaid) required>
                                                                            <label for="drid">Disbursement
                                                                                Request</label>
                                                                        </td>
                                                                        <td class="ps-1">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="tpid" name="request_type"
                                                                                value="tp" @checked(old('request_type') === 'tp')
                                                                                @disabled($caid || $pcaid) required>
                                                                            <label for="tpid">Telex Payment</label>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-4 trlabel ps-2">Mode of Payment:<br><i>(Select
                                                                One)</i></td>
                                                        <td class="col-8 trstrong p-1">
                                                            <table>
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="ps-0">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                @checked(old('mop') == 'chv')
                                                                                id="cpid" name="mop"
                                                                                value="chv" required>
                                                                            <label for="cpid">Check Payment</label>
                                                                        </td>
                                                                        <td class="ps-3">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="cvid"
                                                                                @checked(old('mop') == 'cav')
                                                                                name="mop" value="cav" checked
                                                                                required>
                                                                            <label for="cvid">Cash Payment</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ps-0">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="pcvid"
                                                                                @checked(old('mop') == 'pcv')
                                                                                name="mop" value="pcv" required>
                                                                            <label for="pcvid">Petty Cash
                                                                                Voucher</label>
                                                                        </td>
                                                                        <td class="ps-3">
                                                                            {{-- <input class="cb-custom me-1" type="radio" id="wtid" @checked(old('mop') == 'wt') name="mop" value="wt" required>
                                      <label for="wtid">Bank/Wire Transfer</label> --}}
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="genid"
                                                                                @checked(old('mop') == 'wt')
                                                                                name="mop" value="wt" required>
                                                                            <label for="genid">Disbursement
                                                                                Voucher</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ps-0">
                                                                            <input class="cb-custom me-1" type="radio"
                                                                                id="txvid"
                                                                                @checked(old('mop') == 'txv')
                                                                                name="mop" value="txv" required>
                                                                            <label for="txvid">Telex Voucher</label>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                                                        <td class="col-8 ps-2" id="ca_purpose_readonly"
                                                            style="display:none;">
                                                            <span id="purpose_readonly_span"></span>
                                                        </td>
                                                        <td class="col-8 p-1" id="ca_purpose_required">
                                                            <textarea class="form-control" data-bs-toggle="autosize" name="purpose"
                                                                placeholder="Enter purpose..…"
                                                                style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"
                                                                required>{{ old('purpose') }}</textarea>
                                                            {{-- <input type="text"
                                                                class="form-control @error('purpose') is-invalid @enderror"
                                                                id="purpose-input" name="purpose"
                                                                value="{{ old('purpose') }}" placeholder="Enter purpose.."
                                                                required> --}}
                                                            @include('_partials.validation', [
                                                                'invalid' => 'enter the purpose of your request',
                                                            ])
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-4 trlabel ps-2">Payment Required Date:</td>
                                                        <td class="col-8 p-1">
                                                            <input type="date"
                                                                class="form-control @error('req_payment_date') is-invalid @enderror"
                                                                name="req_payment_date" required
                                                                value="{{ old('req_payment_date', date('Y-m-d')) }}">
                                                            @include('_partials.validation', [
                                                                'invalid' => 'enter required date of payment',
                                                            ])
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-4 trlabel ps-2">
                                                            <label class="form-label required">Payee Name:<br>
                                                                <i class="trnorm"><small>(Who will receive the payment?
                                                                        i.e., Name on Check)</small></i>
                                                            </label>
                                                        </td>
                                                        <td class="col-8 p-1">
                                                            @livewire('masterlist.vendors.component.select-input')
                                                            {{-- @include('_partials.forms.fields.vendors-dropdown') --}}
                                                        </td>
                                                    </tr>
                                                    <tr style="display: none;" id="budget-portion">
                                                        <td class="col-4 trlabel ps-2">Budget Description and Breakdown:
                                                        </td>
                                                        <td class="col-8 m-0 pb-1 pt-1">
                                                            @livewire('outflows.payment-request.budget-breakdown')
                                                        </td>
                                                    </tr>

                                                    <tr style="display: none;" id="expense-portion">
                                                        <td class="col-4 trlabel ps-2">Expense Description and
                                                            Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                                                        <td colspan="100">
                                                            @livewire('outflows.payment-request.payment-request-item', ['form_type' => 'create'])
                                                        </td>
                                                    </tr>

                                                    <!-- With BIR 2307 Form portion -->
                                                    @livewire('outflows.payment-request.atc-breakdown-portion', [
                                                        'form_type' => 'create',
                                                    ])

                                                    {{-- <tr id="cwt-information" class="d-none">
                            <td class="col-4 trlabel ps-2">Fill up CWT Information</td>
                            <td class="col-2 trstrong p-1">
                              <div class="row mt-2">
                                <div class="col-2 mt-2">
                                  <label for="" class="form-label required">Total Withheld</label>
                                </div>
                                <div class="col-10 mx-0">
                                  <input class="maskedInput form-control expense_item_amt input-right-radius" data-hidden-input="totalEwt" placeholder="Amount" step="0.01" required oninput="checkZero(this)" />
                                  <input type="hidden"  class="totalEwt" id="totalEwt" name="ewt" required/>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-2 mt-2">
                                  <label for="" class="form-label required">Year</label>
                                </div>
                                <div class="col-10 mt-2">
                                  <select id="select-period" name="ewt_year" class="form-select">
                                    @php
                                      $currentYear = now()->year;
                                      $startYear = $currentYear - 10;
                                    @endphp
                                    @for ($year = $currentYear; $year >= $startYear; $year--)
                                      <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                  </select>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-2 mt-2">
                                  <label for="" class="form-label required">Quarter</label>
                                </div>
                                <div class="col-10 mt-2">
                                  <select id="quarter" name="ewt_quarter" class="form-control">
                                    <option value="Q1">1st Quarter (Jan - Mar)</option>
                                    <option value="Q2">2nd Quarter (Apr - Jun)</option>
                                    <option value="Q3">3rd Quarter (Jul - Sep)</option>
                                    <option value="Q4">4th Quarter (Oct - Dec)</option>
                                  </select>
                                </div>
                              </div>
                              <div class="row mt-2">
                                <div class="col-2 mt-2">
                                  <label for="" class="form-label required">Period</label>
                                </div>
                                <div class="col-10 mx-0">
                                  <input type="text" name="ewt_period" class="form-control floating-daterange" id="daterange" autocomplete="off">
                                </div>
                              </div>
                            </td>
                          </tr> --}}
                                                    <tr>
                                                        <td class="col-4 trlabel ps-2">Special Instructions:<br><i
                                                                class="trnorm">(add bank details, etc.)</i></td>
                                                        <td class="col-8 p-1">
                                                            <textarea class="form-control" data-bs-toggle="autosize" name="instructions"
                                                                placeholder="Write special instructions here..…"
                                                                style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{ old('instructions') }}</textarea>
                                                            @include('_partials.validation', [
                                                                'valid' => 'Looks good!',
                                                            ])
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-4 trlabel ps-2"><label
                                                                class="form-label required">Project/Client Name:</label>
                                                        </td>
                                                        <td class="col-8 ps-2" id="ca_project_readonly"
                                                            style="display:none;">
                                                            <span id="project_readonly_span"></span>
                                                        </td>
                                                        <td class="col-8 p-1" id="ca_project_required">

                                                            @livewire('masterlist.projects.component.select-input')
                                                            {{-- @include('_partials.forms.fields.vendors-dropdown') --}}

                                                        </td>
                                                    </tr>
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
                    'removeSubmit' => false,
                    // 'submitText' => 'Save for Printing',
                    // 'submitIcon' => 'printer'
                ])
            </div>
        </div>
    </div>
@endsection
@section('modals')
    @include('_partials.modals.repeater-delete', [
        'msg' => 'This could be undone. But adding atleast 1 breakdown entry is required.',
    ])
    @include('_partials.modals.repeater-delete', [
        'msg' => 'This could be undone. But adding atleast 1 breakdown entry is required.',
    ])
    @include('_partials.modals.confirm', [
        'modalId' => 'modal-remove-repeater-item',
        'modalTitle' => 'You are about to remove this signatory',
        'subline' => 'Are you sure you want to remove this item?',
        'submitBtnId' => 'remove-signatory',
        'submitBtnLabel' => 'Remove Signatory',
        'center' => false,
    ])
    @include('_partials.modals.confirm', [
        'modalId' => 'modal-confirm',
        'modalTitle' => 'Your changes are not yet saved',
        'subline' => 'Are you sure you want to exit without saving your changes?',
        'submitBtnId' => 'exit-nosave',
        'submitBtnLabel' => 'Exit without saving',
        'center' => true,
    ])
    {{-- @include('_partials.modals.vendor-create') --}}
    {{-- @include('_partials.modals.project-create') --}}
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
    @include('_partials.signatories.create-page-js', [
        'module' => 'payment-requests',
    ])
    @include('_partials.amount-masking-repeater-js')
    @include('_partials.amount-masking-js')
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
                $('#project_readonly_span').text('');
            }
            $('#requestor_readonly_span').text('');
            $('#purpose_readonly_span').text('');
            // $('#budget-total-amt-double').text('');
            $('#liquid-breakdown').html('');
        }
    </script>
    <script type="text/javascript">
        $(document).on("change", "#ca-select", function(e) {
            clearform();
            var selectOption = this.options[e.target.selectedIndex].value;
            Livewire.dispatch('budget_breakdown', {
                id: selectOption,
                model_classname: 'CashAdvance'
            });
            Livewire.dispatch('fetch_model_details', {
                id: selectOption,
                model_classname: 'CashAdvance'
            });
        });
    </script>
    <script type="text/javascript">
        $(document).on("change", "#pca-select", function(e) {
            clearform(1);
            var selectOption = this.options[e.target.selectedIndex].value;
            Livewire.dispatch('budget_breakdown', {
                id: selectOption,
                model_classname: 'ProjectCashAdvance'
            });
            Livewire.dispatch('fetch_model_project_details', {
                id: selectOption,
                model_classname: 'ProjectCashAdvance'
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            var request_type = $('input[name="request_type"]:checked').val();
            if (request_type == 'ca') {
                $("#rtype_conf input:radio:eq(0)").prop("checked", true).trigger("click");
            } else if (request_type == 'pca') {
                $("#rtype_conf input:radio:eq(2)").prop("checked", true).trigger("click");
            }
            let selected = $("#rtype_conf input:radio:checked");
            if (selected.length) {
                selected.trigger('click');
            }
        });
    </script>
    <script type="text/javascript">
        $("#rtype_conf input:radio").click(() => {
            clearform();
            if (document.getElementById('caid').checked) {
                clearform(1);
                $('#ca-widget').show();
                $('#pca-widget').hide();
                $('#calf-portion').show();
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
                $('#expense-portion').find('input[required], textarea[required], select[required]').removeAttr(
                    'required');
                $('#purpose-input').prop('required', false);
                $('#requestor-input').prop('required', false);
                var selectOption = $('#ca-select').val();
                Livewire.dispatch('budget_breakdown', {
                    id: selectOption,
                    model_classname: 'CashAdvance'
                });
                Livewire.dispatch('fetch_model_details', {
                    id: selectOption,
                    model_classname: 'CashAdvance'
                });
                Livewire.dispatch('amount-updated', {
                    total: null
                });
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
                $('#expense-portion').hide();
                $("#expense-portion").find("input, button, submit, textarea, select").attr("disabled", "disabled");
                $('#expense-portion').prop('disabled', true);
                $('#expense-portion').find('input[required], textarea[required], select[required]').removeAttr(
                    'required');
                $('#purpose-input').prop('required', false);
                $('#requestor-input').prop('required', false);
                var selectOption = $('#pca-select').val();
                Livewire.dispatch('budget_breakdown', {
                    id: selectOption,
                    model_classname: 'ProjectCashAdvance'
                });
                Livewire.dispatch('fetch_model_project_details', {
                    id: selectOption,
                    model_classname: 'ProjectCashAdvance'
                });
                Livewire.dispatch('amount-updated', {
                    total: null
                });
            } else {
                clearform(1);
                $('#ca-widget').hide();
                $('#pca-widget').hide();
                $('#calf-portion').hide();
                $('#ca_requestor_readonly').hide();
                $('#ca_requestor_required').show();
                $('#ca_purpose_readonly').hide();
                $('#ca_purpose_required').show();
                $('#ca_project_readonly').hide();
                $('#ca_project_required').show();
                $('#budget-portion').hide();
                $('#expense-portion').show();
                $("#expense-portion").find("input, button, submit, textarea, select").removeAttr("disabled");
                // $('#expense-portion').find('input, textarea, select').attr('required', 'required');
                $('#expense-portion').find('input[required], textarea[required], select[required]').removeAttr(
                    'required');
                $('#expense-portion').find('input[name="expense_item"]').attr('required', 'required');
                $('#expense-portion').find('input[name="expense_item_amt"]').attr('required', 'required');
                $('#expense-portion').find('input[name="expense_item_file"]').attr('required', 'required');
                $('#purpose-input').prop('required', true);
                $('#requestor-input').prop('required', true);
                Livewire.dispatch('amount-updated', {
                    total: null
                });
            }
        });
    </script>
    <script>
        $('#draft-btn').click(function() {
            addHiddenInput('status', 'draft');
            var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
            // if(total_amt > 0){
            document.getElementById('prf-form').dispatchEvent(new Event('submit'));
            // }
            // else {
            //   flashAlert('Total expense amount must be greater than zero.');
            // }
        });
        // $('#submit-btn').click(function() {
        //   addHiddenInput('status', 'submitted');
        //   var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
        //   if(total_amt > 0){
        //     document.getElementById('prf-form').dispatchEvent(new Event('submit'));
        //   }
        //   else {
        //     flashAlert('Total expense amount must be greater than zero.');
        //   }
        // });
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
            function getQuarterRange(year, quarter) {
                switch (quarter) {
                    case 'Q1':
                        return [moment(`${year}-01-01`), moment(`${year}-03-31`)];
                    case 'Q2':
                        return [moment(`${year}-04-01`), moment(`${year}-06-30`)];
                    case 'Q3':
                        return [moment(`${year}-07-01`), moment(`${year}-09-30`)];
                    case 'Q4':
                        return [moment(`${year}-10-01`), moment(`${year}-12-31`)];
                    default:
                        return [moment(`${year}-01-01`), moment(`${year}-12-31`)];
                }
            }

            function updateDateRangePicker() {
                let selectedYear = $('#select-period').val(); // Get the selected year
                let selectedQuarter = $('#quarter').val(); // Get the selected quarter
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
            // Initialize with the default selected year and Q1
            updateDateRangePicker();
            // Update date range when quarter or year changes
            $('#quarter, #select-period').change(function() {
                updateDateRangePicker();
            });
        });
    </script>
    <script>
        $(document).on('click', '.pr-item-delete', function(e) {
            e.preventDefault();

            const $button = $(this);
            const itemIndex = $button.data('item-index');

            Swal.fire({
                title: 'Confirm removal',
                text: 'Remove this expense item?',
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
@endsection
