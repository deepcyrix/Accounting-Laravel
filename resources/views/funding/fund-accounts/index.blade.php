@extends('_layouts.'.userside())

@section('title', 'Fund Accounts')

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
      @can('create fund-accounts')
      <!-- <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
        <i class="ti ti-plus me-1 icon"></i>
        New
      </a> -->
      <a href="#" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#entity-add">
        <i class="ti ti-plus me-1 icon"></i>
        New
      </a>
      @endcan
      @canany(['batch-delete fund-accounts', 'export fund-accounts'])
      @include('_partials.drop-actions')
      @endcan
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
  @widget('fund_account')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Category', 'paramName' => 'status'],
  ], 'includesListedStatus' => true])
  <div id="tag_container">
    @include('funding.fund-accounts.table')
  </div>
</div>
@endsection

@section('offcanvas')
<!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-flag me-1"></i><span id="form-title">Add Fund Account</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Custodian</label>
          <select class="basic form-select" name="custodian_id" id="custodian_id" required>
            <option value="" selected disabled>Select custodian</option>
            @foreach ($custodians as $item)
              <option value="{{$item->id}}">
                {{$item->name}}
              </option>
            @endforeach
          </select>
          @include('_partials.validation', [
            'invalid' => 'select custodian'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Category</label>
          <select class="form-select" name="category" id="category" required>
            <option value="" selected disabled>--</option>
            <option value="revolving">Revolving</option>
            <option value="petty-cash">Petty Cash</option>
          </select>
          @include('_partials.validation', [
            'invalid' => 'select category'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Label</label>
          <input type="text" class="form-control" name="label" placeholder="Enter Label" id="label">
          @include('_partials.validation', [
            'invalid' => 'enter label'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Purpose</label>
          <textarea class="form-control" name="purpose" id="purpose" rows="2" placeholder="purpose" required></textarea>
          @include('_partials.validation', [
            'invalid' => 'enter purpose'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Currency</label>
          <select class="basic form-select" name="currency_id" id="currency_id" required>
            <option value="" selected disabled>Select Currency</option>
            @foreach ($currencies as $item)
              <option value="{{$item->id}}">
                {{$item->name}}
              </option>
            @endforeach
          </select>
          @include('_partials.validation', [
            'invalid' => 'select currency'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Balance Date</label>
          <input type="date" id="bb_date" class="form-control" name="date" value="{{ date('Y-m-d') }}">
          @include('_partials.validation', [
            'invalid' => 'select balance date'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label" id="bb-label">Balance</label>
          <input type="number" id="bb_balance" step="0.1" class="form-control" name="balance" placeholder="Balance" value="0.00">
          @include('_partials.validation', [
            'invalid' => 'enter beginning balance'
          ])
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div> -->
<div class="modal modal-right fade" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="ti ti-flag me-1"></i><span id="form-title">Add Fund Account</span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <div class="modal-body">
            <form action="" class="needs-validation" id="modal-form" novalidate method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="row">
                <div class="mb-3">
                  <label class="form-label required">Custodian</label>
                  <select class="basic form-select" name="custodian_id" id="custodian_id" required>
                    <option value="" selected disabled>Select custodian</option>
                    @foreach ($custodians as $item)
                      <option value="{{$item->id}}">
                        {{$item->name}}
                      </option>
                    @endforeach
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select custodian'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label required">Category</label>
                  <select class="form-select" name="category" id="category" required>
                    <option value="" selected disabled>--</option>
                    <option value="revolving">Revolving</option>
                    <option value="petty-cash">Petty Cash</option>
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select category'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Label</label>
                  <input type="text" class="form-control" name="label" placeholder="Enter Label" id="label">
                  @include('_partials.validation', [
                    'invalid' => 'enter label'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Purpose</label>
                  <textarea class="form-control" name="purpose" id="purpose" rows="2" placeholder="purpose" required></textarea>
                  @include('_partials.validation', [
                    'invalid' => 'enter purpose'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label required">Currency</label>
                  <select class="basic form-select" name="currency_id" id="currency_id" required>
                    <option value="" selected disabled>Select Currency</option>
                    @foreach ($currencies as $item)
                      <option value="{{$item->id}}">
                        {{$item->name}}
                      </option>
                    @endforeach
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select currency'
                  ])
                </div>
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
              <div class="modal-footer">
                <button class="btn ms-auto" type="button">
                  Cancel
                </button>
                <button class="btn btn-primary me-auto" type="submit">
                  Save
                </button>
              </div>
            </form>
          </div>
      </div>
    </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route(userside().'.fund-accounts.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Fund'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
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
    var url = route('{{ userside() }}' + '.fund-accounts.store');
    var offcanvas = $('#modal-form');

    $('#form-title').text('Add Fund Account');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    $('#entity-add').find('input[name=_method]').val('POST');
    offcanvas.find('#bb_date').val('{{ date('Y-m-d')}}');
    offcanvas.find('#bb_balance').val('');

    //Clears out the whole inputs in the form
    offcanvas.find('#custodian_id').val('').trigger('change');
    offcanvas.find('#currency_id').val('').trigger('change');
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
    var offcanvas = $('#modal-form');
    var url = route('{{ userside() }}' + '.fund-accounts.update', mod_id);

    $('#form-title').text('Edit Fund Account');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('{{ userside() }}' + '.fund-accounts.edit', mod_id), function (data) {
      offcanvas.find('#custodian_id').val(data[0].custodian_id).trigger('change');
      offcanvas.find('#category').val(data[0].category).attr('selected', 'selected');
      offcanvas.find('#label').val(data[0].label);
      offcanvas.find('#purpose').val(data[0].purpose);
      offcanvas.find('#currency_id').val(data[0].currency_id).trigger('change');
      offcanvas.find('#bb_date').val(data[2]);
      offcanvas.find('#bb_balance').val(data[1]);
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
@endsection
