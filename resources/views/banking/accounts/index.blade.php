@extends('_layouts.'.userside())

@section('title', 'Bank Accounts')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create bank-accounts')
        <a href="#" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#entity-add">
          <i class="ti ti-plus me-1 icon"></i>
          New
        </a>
      @endcan
      @canAny(['delete bank-accounts', 'export bank-accounts'])
        @include('_partials.drop-actions', ['xlxs' => '#entity-export'])
      @endcan
      <a id="archive-btn" href="{{ route(userSide().'.bank-accounts.archives') }}"
      class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="left" title="Go to Archived List">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  @include('_partials.error-alert')
  @include('_partials.warning-alert')
  @include('_partials.danger-alert')
  @include('_partials.info-alert')
</div>
  @widget('bank_account')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Status',      'paramName' => 'status'],
  ]])
  {{-- <div id="tag_container">
    @include('banking.accounts.table')
  </div> --}}
  <div class="row mb-2">
    <ul id="bank-views" class="col nav nav-tabs px-1 pt-1" data-bs-toggle="tabs">
      <li class="nav-item ">
        {{-- <a href="#tab-all-tranx" class="nav-link active" data-bs-toggle="tab">All Transactions</a> --}}
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'allBankAccounts']) }}"
          class="nav-link {{ request()->get('tab') !== 'endingBalancePerMonth' ? 'active' : '' }}"
        >
          All Bank Accounts
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'endingBalancePerMonth']) }}"
          class="nav-link {{ request()->get('tab') === 'endingBalancePerMonth' ? 'active' : '' }}"
        >
          Ending balance per month
        </a>
      </li>
    </ul>
  </div>
  <div class="tab-content">
    @include('banking.accounts.table')
    @include('banking.accounts.table-ending-balance')
  </div>
</div>
@endsection

@section('offcanvas')
  <div class="modal modal-right fade scroll-out" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable long modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><span id="form-title">Add Bank Account</span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <div class="modal-body">
            <form action="" class="needs-validation" id="modal-form" novalidate method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="row">
              <div class="mb-3">
                <label class="form-label required">Bank</label>
                <select class="basic form-select" name="bank_id" id="bank_id" required>
                  <option selected></option>
                  @foreach ($banks as $bank)
                    <option value="{{$bank->id}}">{{$bank->name}}</option>
                  @endforeach
                </select>
                @include('_partials.validation', [
                  'invalid' => 'select bank'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label required">Account Number</label>
                <input type="text" minlength="10" maxlength="12" pattern="[0-9]{10,12}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control" name="account_number" placeholder="Enter account number" id="account_number" required>
                @include('_partials.validation', [
                  'invalid' => 'enter account number'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label">Routing Number</label>
                <input type="text" minlength="9" maxlength="10" pattern="[0-9]{9,10}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control" name="routing_number" placeholder="Enter routing number" id="routing_number">
                @include('_partials.validation', [
                  'invalid' => 'enter routing number'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label required">Account Label</label>
                <input type="text" class="form-control" maxlength="20" name="label" placeholder="Enter account label" id="account_label" required>
                @include('_partials.validation', [
                  'invalid' => 'enter account label'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label required">Account Purpose</label>
                <input type="text" class="form-control" maxlength="255" name="description" placeholder="Enter account purpose" id="account_purpose" required>
                @include('_partials.validation', [
                  'invalid' => 'enter account purpose'
                ])
              </div>
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label required">Account Type</label>
                  <select class="basic form-select" name="account_type_id" id="account_type_id" required>
                    <option value="" selected disabled>Select account type</option>
                    @foreach ($accountTypes as $type)
                      <option value="{{ $type->id }}">
                        {{ $type->name }}
                      </option>
                    @endforeach
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select account type'
                  ])
                </div>
              </div>
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label required">Currency</label>
                  <select class="basic form-select" name="currency_id" id="currency_id" required>
                    <option value="" selected disabled>Select currency</option>
                    @foreach ($currencies as $currency)
                      <option value="{{$currency->id}}" {{ $currency->iso_code == 'PHP'? 'selected':'' }} data-iso_code="{{ $currency->iso_code }}">
                        {{$currency->name}} ({{ $currency->iso_code }})
                      </option>
                    @endforeach
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select currency'
                  ])
                </div>
              </div>
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label">Balance Date</label>
                  <input type="date" id="bb_date" class="form-control" name="date" value="{{ date('Y-m-d') }}">
                  @include('_partials.validation', [
                    'invalid' => 'select balance date'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label" id="bb-label">Opening Balance</label>
                  <input type="text" id="bb_balance" step="0.01" class="maskedInput form-control" name="" placeholder="Balance" value="0.00" data-hidden-input="amount_fieldx">
                  <input type="hidden" id="amount_fieldx" name="balance" />
                  @include('_partials.validation', [
                    'invalid' => 'enter beginning balance'
                  ])
                </div>
                <div class="mb-3" id="exchange_rate_input" style="display: none;">
                  <label class="form-label required">Exchange Rate (in PHP)</label>
                  <input type="text" step="0.01" class="maskedInput form-control" name="conversion_rate" id="conversion_rate" placeholder="Exchange Rate">
                  @include('_partials.validation', [
                    'invalid' => 'enter exchange rate'
                  ])
                </div>
              </div>
            </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1 ms-auto" data-bs-dismiss="modal">
              Cancel
            </button>
            <button id="form-submit-btn" class="btn btn-primary flex-grow-1 me-auto" type="submit">
              Save
            </button>
          </div>
      </div>
    </div>
  </div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route(userside() . '.bank-accounts.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Bank'])
@include('_partials.modals.export', ['url' => route(userside(). '.bank-accounts.export', array_merge(request()->all()))])

<div class="modal modal-blur fade" id="entity-activity-logs" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="entity-activity-logs">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title">Activity Log</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="scroll-track-visible ms-3">
          @livewire('activity-log.activity-logs')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.amount-masking-js')
<script>
  $(document).on('change', '#currency_id', function () {
    var selectedCurrency = $(this).val();
    var selectedOption = $(this).find('option:selected');
    var isoCode = selectedOption.data('iso_code') || 'PHP';
    $('#bb-label').text('Opening Balance (' + isoCode + ')');
  });
</script>
<script>
  $(".basic").select2({
    placeholder: "Select",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#entity-add')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('{{ userside() }}' + '.bank-accounts.store');
    var offcanvas = $('#modal-form');

    $('#form-title').text('Add Bank Account');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#bank_id').val('').trigger('change');
    offcanvas.find('#account_number').val('');
    offcanvas.find('#routing_number').val('');
    offcanvas.find('#account_label').val('');
    offcanvas.find('#account_purpose').val('');
    offcanvas.find('#account_type_id').val('').trigger('change');
    offcanvas.find('#currency_id').val('').trigger('change');
    offcanvas.find('#bb_date').val('{{date('Y-m-d')}}');
    offcanvas.find('#bb_balance').val('');

    $(':input','#modal-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#modal-form');
    var url = route('{{ userside() }}' + '.bank-accounts.update', mod_id);

    $('#form-title').text('Edit Bank Account');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('{{ userside() }}' + '.bank-accounts.edit', mod_id), function (data) {
      offcanvas.find('#bank_id').val(data[0].bank_id).trigger('change');
      offcanvas.find('#account_number').val(data[1]);
      offcanvas.find('#routing_number').val(data[0].routing_number);
      offcanvas.find('#account_label').val(data[0].label);
      offcanvas.find('#account_purpose').val(data[0].description);
      offcanvas.find('#account_type_id').val(data[0].account_type_id).trigger('change');
      offcanvas.find('#currency_id').val(data[0].currency_id).trigger('select2:select');
      offcanvas.find('#bb_date').val(data[0].opening_date);
      offcanvas.find('#bb_balance').val(data[0].opening_balance).trigger('input');
      offcanvas.find('#conversion_rate').val(data[0].conversion_rate).trigger('input');
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>

<script>
$(document).ready(function () {
  $('#currency_id').on('select2:select', function () {
    const selectedCurrencyId = $(this).val();
    if (selectedCurrencyId !== '111') {
      // Show and require the conversion rate input
      $('[name="conversion_rate"]').closest('.mb-3').show();
      $('[name="conversion_rate"]').prop('required', true);
    } else {
      // Hide and remove requirement
      $('[name="conversion_rate"]').closest('.mb-3').hide();
      $('[name="conversion_rate"]').prop('required', false);
    }
  });

  // Trigger on page load in case a currency is already selected
  $('#currency_id').trigger('change');
});

$(document).ready(function() {
  $('#form-submit-btn').on('click', function(e) {
    e.preventDefault();
    $('#modal-form').submit();
  });
});
</script>
@endsection
