@extends('_layouts.deep')

@section('title', 'Tax Codes')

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
          <i class="ti ti-scale icon"></i>
        Add Tax Code
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.tax-codes.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-atom me-1"></i><span id="form-title">Add Tax Code</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Code</label>
          <input type="text" class="form-control" name="code" maxlength="10" placeholder="Enter tax code" id="validationCode" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter tax code
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Rate (%)</label>
          <input type="number" class="form-control" name="rate" placeholder="Enter tax rate" id="validationRate" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter tax rate
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Description</label>
          <textarea class="form-control" id="description" name="description" placeholder="Write tax code description.." rows="3" required></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter tax code description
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
@include('_partials.forms.search')
@include('_partials.modals.batch-delete', ['url' => route('core.tax-codes.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Tax Code'])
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
    var url = route('core.tax-codes.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Tax Code');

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
    var url = route('core.tax-codes.update', mod_id);

    $('#form-title').text('Edit Tax Code');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.tax-codes.edit', mod_id), function (data) {
      offcanvas.find('input[name="code"]').val(data.code);
      offcanvas.find('input[name="rate"]').val(data.rate);
      offcanvas.find('#description').val(data.description);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
