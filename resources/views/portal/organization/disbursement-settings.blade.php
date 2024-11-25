@extends('_layouts.portal')

@section('title', auser()->organization?->name . ' Disbursement Settings')

@section('page-styles')
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container p-0" id="alert-con" >
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-4">
            <h2 class="mt-1">Disbursement Settings</h2>
            <p>All information here will be shown in your Organization's Disbursement settings</p>
          </div>
          <div class="px-3">
            <form class="row g-3 mb-3 needs-validation" novalidate action="{{ route('portal.organization.disbursement-settings.update') }}" method="POST">
              @csrf
              @method('PATCH')
              <div class="row px-3">
                <div class="col-6 form-group mb-2">
                  <label class="form-label">
                    Cash Voucher
                    <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Leave this field blank if you do not wish to specify a threshold." data-bs-html="true" data-bs-trigger="hover focus">?</span>
                  </label>
                  <input type="hidden" name="cav_type" value="cav">
                  <input class="maskedInput form-control" data-hidden-input="cash-max-amount" max="100" min="0" value="{{ $cavAmount }}" placeholder="Max Amount" />
                  <input type="hidden" id="cash-max-amount" name="cav_amount" value={{ $cavAmount }} />
                  @include('_partials.validation', [
                    'invalid' => 'Enter Cash Voucher max disbursement amount'
                  ])
                </div>
                <div class="col-6 form-group mb-2">
                  <label class="form-label">
                    Check Voucher
                    <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Leave this field blank if you do not wish to specify a threshold." data-bs-html="true" data-bs-trigger="hover focus">?</span>
                  </label>
                  <input type="hidden" name="chv_type" value="chv">
                  <input class="maskedInput form-control" data-hidden-input="check-max-amount" max="100" min="0" value="{{ $chvAmount }}" placeholder="Max Amount" />
                  <input type="hidden" id="check-max-amount" name="chv_amount" value="{{ $chvAmount }}" />
                  @include('_partials.validation', [
                    'invalid' => 'Enter Check Voucher max disbursement amount'
                  ])
                </div>
                <div class="col-6 form-group mb-2">
                  <label class="form-label">
                    Petty Cash Voucher
                    <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Leave this field blank if you do not wish to specify a threshold." data-bs-html="true" data-bs-trigger="hover focus">?</span>
                  </label>
                  <input type="hidden" name="pcv_type" value="pcv">
                  <input class="maskedInput form-control" data-hidden-input="pcash-max-amount" max="100" min="0" value="{{ $pcvAmount }}" placeholder="Max Amount" />
                  <input type="hidden" id="pcash-max-amount" name="pcv_amount" value="{{ $pcvAmount }}" />
                  @include('_partials.validation', [
                    'invalid' => 'Enter Petty Cash Voucher max disbursement amount'
                  ])
                </div>
                <div class="col-6 form-group mb-2">
                  <label class="form-label">
                    Telex Voucher
                    <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Leave this field blank if you do not wish to specify a threshold." data-bs-html="true" data-bs-trigger="hover focus">?</span>
                  </label>
                  <input type="hidden" name="txv_type" value="txv">
                  <input class="maskedInput form-control" data-hidden-input="telex-max-amount" max="100" min="0" value="{{ $txvAmount }}" placeholder="Max Amount" />
                  <input type="hidden" id="telex-max-amount" name="txv_amount" value="{{ $txvAmount }}" />
                  @include('_partials.validation', [
                    'invalid' => 'Enter Telex Voucher max disbursement amount'
                  ])
                </div>
                <div class="col-6 form-group mb-2">
                  <label class="form-label">
                    Disbursement Voucher
                    <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Leave this field blank if you do not wish to specify a threshold." data-bs-html="true" data-bs-trigger="hover focus">?</span>
                  </label>
                  <input type="hidden" name="dbv_type" value="dbv">
                  <input class="maskedInput form-control" data-hidden-input="disb-max-amount" max="100" min="0" value="{{ $dbvAmount }}" placeholder="Max Amount" />
                  <input type="hidden" id="disb-max-amount" name="dbv_amount" value="{{ $dbvAmount }}" />
                  @include('_partials.validation', [
                    'invalid' => 'Enter Disbursement Voucher max disbursement amount'
                  ])
                </div>
              </div>
              <div class="col-12 col-md-12 px-3">
                @can('update organizations')
                <div class="bg-transparent mt-auto">
                  <div class="btn-list justify-content-end">
                    <input type="submit" value="Update" class="btn btn-primary">
                  </div>
                </div>
                @endcan
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('_partials.validation-js')
@include('_partials.amount-masking-js')
@endsection

@section('page-scripts')
<script type="text/javascript">
  $("#currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select primary currency",
  });
  $("#secondary_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select secondary currency",
  });
  $("#third_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select third currency",
  });
  $("#fourth_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select fourth currency",
  });
</script>
@endsection
