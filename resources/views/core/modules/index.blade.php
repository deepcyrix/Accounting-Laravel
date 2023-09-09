@extends('_layouts.deep')

@section('title', 'Modules')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      <a data-bs-toggle="offcanvas" href="#add-module" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-battery-automotive icon"></i>
        Add Module
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.modules.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('deep.organizations.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Module'])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="add-module" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-battery-automotive me-1"></i><span id="form-title">Add Module</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Module Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter module name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter module name
          </div>
        </div>
      </div>
      <div class="row">
        <div class="mb-3">
          <label for="form-label required">Verbs</label>
          <select id="verbselect" class="verbselect" name="verbs[]" multiple required>
            @foreach($verbs as $verb)
              <option value="{{ $verb->id }}">{{ $verb->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label required">Type</label>
        <select class="basic tblr-input-round" name="type" id="module-type" required>
          <option>None</option>
          <option value="inflows">Inflows</option>
          <option value="outflows">Outflows</option>
        </select>
        <div class="valid-feedback">
          Looks good!
        </div>
        <div class="invalid-feedback">
          Please select module type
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
<script>
  $(".verbselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Verbs..",
    dropdownParent: $('#add-module')
  });
  $("#module-type").select2({
    placeholder: "Select Type",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-module')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.modules.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Module');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#module-type').val('').trigger('change');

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
    var url = route('core.modules.update', mod_id);

    $('#form-title').text('Edit Module');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.modules.edit', mod_id), function (data) {
      offcanvas.find('input[name="name"]').val(data.module.name);
      offcanvas.find('#verbselect').val(data.verbs).trigger('change');
      offcanvas.find('#module-type').val(data.module.type).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
