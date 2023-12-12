@extends('_layouts.'.userside())

@section('title', 'Bank Balances')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create bankaccounts')
        <a data-bs-toggle="modal" href="#modal-confirm-beb" role="button"
        href="#" class="btn btn-warning store-record">
        <i class="ti ti-refresh-alert icon"></i>
          Sync
        </a>
      @endcan
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('banking.balances.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="modal modal-blur fade" id="modal-confirm-beb" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-success"></div>
      <div class="modal-body text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><path d="M9 12l2 2l4 -4" /></svg>
        <h3>Are you sure you want to sync date balances?</h3>
        <div class="text-muted">Kindly check and confirm all entries before closing this bank date transactions.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <form id="modal-confirm-form" class="needs-validation" novalidate action="{{ route(userSide(). '.bank-balances.sync', $cipher) }}" method="POST">
            @csrf
            <div class="row">
              <div class="col-auto">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a>
             </div>
              <div class="col">
                <button type="submit" id="modal-confirm-btn" class="btn btn-success w-100">
                Yes, override entries
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-building-bank me-1"></i><span id="form-title">Add Bank Balance</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Status</label>
          <input type="text" class="form-control" maxlength="20" name="label" placeholder="Enter account label" id="account_label" required>
          @include('_partials.validation', [
            'invalid' => 'enter account label'
          ])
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
            <label class="form-label" id="bb-label">Balance</label>
            <input type="text" id="bb_balance" step="0.01" class="maskedInput form-control" name="" placeholder="Balance" value="0.00" data-hidden-input="amount_fieldx">
            <input type="hidden" id="amount_fieldx" name="balance" />
            @include('_partials.validation', [
              'invalid' => 'enter beginning balance'
            ])
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('modals')
{{-- @include('_partials.modals.batch-delete', ['url' => route(userside() . '.bank-balances.batchDelete')]) --}}
@include('_partials.modals.delete', ['entity' => 'Bank Balance'])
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
  $(document).on('click', '.store-record', function () {
    var url = route('{{ userside() }}' + '.bank-accounts.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Bank Account');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#bank_id').val('').trigger('change');
    offcanvas.find('#account_number').val('');
    offcanvas.find('#routing_number').val('');
    offcanvas.find('#account_label').val('');
    offcanvas.find('#account_type_id').val('').trigger('change');
    offcanvas.find('#currency_id').val('').trigger('change');
    offcanvas.find('#bb_date').val('');
    offcanvas.find('#bb_balance').val('');

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('{{ userside() }}' + '.bank-accounts.update', mod_id);

    $('#form-title').text('Edit Bank Account');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('{{ userside() }}' + '.bank-accounts.edit', mod_id), function (data) {
      offcanvas.find('#bank_id').val(data[0].bank_id).trigger('change');
      offcanvas.find('#account_number').val(data[1]);
      offcanvas.find('#routing_number').val(data[0].routing_number);
      offcanvas.find('#account_label').val(data[0].label);
      offcanvas.find('#account_type_id').val(data[0].account_type_id).trigger('change');
      offcanvas.find('#currency_id').val(data[0].currency_id).trigger('change');
      offcanvas.find('#bb_date').val(data[3]);
      offcanvas.find('#bb_balance').val(data[2]);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
