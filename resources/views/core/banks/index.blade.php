@extends('_layouts.deep')

@section('title', 'Banks')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-building-bank icon"></i>
        Add Bank
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.banks.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-building-bank me-1"></i><span id="form-title">Add Bank</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Bank Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter bank name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter bank name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Bank Alias</label>
          <input type="text" class="form-control" min="3" max="10" maxlength="10" name="alias" placeholder="Enter bank alias" id="validationAlias" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter bank alias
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
@include('_partials.modals.batch-delete', ['url' => route('core.banks.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Bank'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.banks.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Bank');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');``

    //Clears out the whole inputs in the form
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
    var url = route('core.banks.update', mod_id);

    $('#form-title').text('Edit Bank');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.banks.edit', mod_id), function (data) {
      offcanvas.find('input[name="name"]').val(data.name);
      offcanvas.find('input[name="alias"]').val(data.alias);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
