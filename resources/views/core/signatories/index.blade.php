@extends('_layouts.deep')

@section('title', 'Signatories')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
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
          <i class="ti ti-rubber-stamp icon"></i>
        Add Signatory
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.signatories.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-rubber-stamp me-1"></i><span id="form-title">Add Signatory</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="row">
          <div class="mb-3">
            <label class="form-label required">Module</label>
            <select class="module-select" name="module" id="mod-type" required>
              <option></option>
              @foreach($modelsWithSignatories as $index => $model)
                <option value="{{ $index }}">{{ $model['name'] }}</option>
              @endforeach
            </select>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please select module type
            </div>
          </div>
          
          <div class="mb-3" id="cust-div" style="display: none;">
            <label class="form-label required labeled">Model <i>(can select multiple)</i></label>
            <select class="cust-select" id="custselect" name="selentries[]" multiple>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label required">Title</label>
            <input type="text" class="form-control" name="title" placeholder="Enter title (e.g Liquidated by, Received by..)" id="validationTitle" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter title
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Name</label>
            <input type="text" class="form-control" name="name" placeholder="Enter name of the person" id="validationName" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter name
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Position</label>
            <input type="text" class="form-control" name="position" placeholder="Enter position of the person" id="validationPosition" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter position name
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Level</label>
            <input type="number" class="form-control" name="level" placeholder="Enter level" id="validationLevel" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter level name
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
@include('_partials.batch-delete-modal', ['url' => route('core.signatories.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Signatory'])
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

<script type="text/javascript">
  $(".org-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#entity-add')
  });
  $(".cust-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    dropdownParent: $('#entity-add')
  });
  $(".module-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module..",
    dropdownParent: $('#entity-add')
  });

</script>
<script>
  $(document).ready(function() {
    // Event listener for module select change
    $('#mod-type').on('change', function() {
      var selectedModel = $(this).val();
      var selectedModelText = $(this).find('option:selected').text();
      var relatedData = {!! json_encode($modelsWithSignatories) !!};
      
      // Clear previous options
      $('#custselect').empty();
      $('.labeled').html(selectedModelText);
      
      // Populate options based on selected model
      relatedData[selectedModel].data.forEach(function(item) {
        $('#custselect').append('<option value="' + item.id + '">' + item.code + '</option>');
      });
      
      // Show the second select div
      $('#cust-div').show();
    });
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.signatories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Signatory');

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
{{-- 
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
</script> --}}
@endsection