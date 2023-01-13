@extends('_layouts.deep')

@section('title', 'Addresses')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd" 
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-map icon"></i>
        Add Address
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.addresses.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-map me-1"></i><span id="form-title">Add Address</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Line 1</label>
          <textarea class="form-control" id="line" name="line" placeholder="Write address line 1.." rows="3" required></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 1
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Line 2 (Optional)</label>
          <textarea class="form-control" id="line2" name="line2" placeholder="Write address line 2.." rows="3" required></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 2
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">City</label>
          <input type="text" class="form-control" name="city" placeholder="Enter city name" id="validationCity" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter city name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Region</label>
          <input type="text" class="form-control" name="region" placeholder="Enter region name" id="validationRegion" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter region name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Country</label>
          <input type="text" class="form-control" name="country" placeholder="Enter country name" id="validationCountry" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter country name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Zip/Postal Code</label>
          <input type="number" maxlength="7" class="form-control" name="zip" placeholder="Enter zip code" id="validationZip" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter zip code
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
@include('_partials.batch-delete-modal', ['url' => route('core.addresses.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Address'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.addresses.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Address');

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
    var url = route('core.addresses.update', mod_id);

    $('#form-title').text('Edit Address');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.addresses.edit', mod_id), function (data) {
      offcanvas.find('#line').val(data.line);
      offcanvas.find('#line2').val(data.line2);
      offcanvas.find('input[name="city"]').val(data.city);
      offcanvas.find('input[name="region"]').val(data.region);
      offcanvas.find('input[name="country"]').val(data.country);
      offcanvas.find('input[name="zip"]').val(data.zip);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection