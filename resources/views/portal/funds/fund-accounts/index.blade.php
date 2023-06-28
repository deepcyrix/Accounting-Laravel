@extends('_layouts.portal')

@section('title', 'Fund Accounts')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      @can('create', \App\Models\Funds\FundAccount::class)
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-flag icon"></i>
        Add Fund Account
      </a>
      @endcan
      @canany(['deleteAny', 'export'], \App\Models\Funds\FundAccount::class)
      @include('_partials.drop-actions')
      @endcan
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('portal.funds.fund-accounts.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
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
          @include('_particles.validation', [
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
          @include('_particles.validation', [
            'invalid' => 'select category'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Label</label>
          <input type="text" class="form-control" name="label" placeholder="Enter Label" id="label">
          @include('_particles.validation', [
            'invalid' => 'enter label'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Purpose</label>
          <textarea class="form-control" name="purpose" id="purpose" rows="2" placeholder="purpose" required></textarea>
          @include('_particles.validation', [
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
          @include('_particles.validation', [
            'invalid' => 'select currency'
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
</div>
@endsection

@section('modals')
@include('_partials.batch-delete-modal', ['url' => route('portal.fund-accounts.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Fund'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')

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
    var url = route('portal.fund-accounts.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Fund Account');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');``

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
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.fund-accounts.update', mod_id);

    $('#form-title').text('Edit Fund Account');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.fund-accounts.edit', mod_id), function (data) {
      // console.log(data);
      offcanvas.find('#custodian_id').val(data.custodian_id).trigger('change');
      offcanvas.find('#category').val(data.category).attr('selected', 'selected');
      offcanvas.find('#label').val(data.label);
      offcanvas.find('#purpose').val(data.purpose);
      offcanvas.find('#currency_id').val(data.currency_id).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
