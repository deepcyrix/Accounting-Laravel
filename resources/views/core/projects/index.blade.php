@extends('_layouts.deep')

@section('title', 'Projects')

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
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-tag icon"></i>
        Add Projects
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.projects.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-tag me-1"></i><span id="form-title">Add Project</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
			@csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter Name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter name
          </div>
        </div>
        <div class="mb-3">
          <label for="form-label required">Start Date</label>
          <input type="date" class="form-control
            @error('start') is-invalid @enderror"
            name="start"
            required value="{{ date('Y-m-d') }}" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter start date
            </div>
        </div>
        <div class="mb-3">
          <label for="form-label required">Due Date</label>
          <input type="date" class="form-control
            @error('due') is-invalid @enderror"
            name="due"
            required value="{{ date('Y-m-d') }}" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter due date
            </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Organization</label>
          <select id="orgselect" class="orgselect" name="organization_id" required>
						<option value="">None</option>
						@foreach($organizations as $record)
							<option value="{{$record->id}}">{{$record->name}}</option>
						@endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select Organization
          </div>
        </div>
        <div class="mb-3">
					<label class="form-label">Remarks <span class="text-small">(Optional)</span></label>
					<textarea id="remarks" class="form-control" name="remarks" rows="4" placeholder="Enter Remarks"></textarea>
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
@include('_partials.modals.batch-delete', ['url' => route('core.projects.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Project'])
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
@include('_partials.modals.project-create-js')

<script type="text/javascript">
  $(".orgselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organization..",
    dropdownParent: $('#entity-add')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.projects.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Project');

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
    var url = route('core.projects.update', mod_id);

    $('#form-title').text('Edit Project');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.projects.edit', mod_id), function (data) {
      offcanvas.find('input[name="name"]').val(data.name);
      offcanvas.find('input[name="start"]').val(data.formattedStart);
      offcanvas.find('input[name="due"]').val(data.formattedDue);
      offcanvas.find('#orgselect').val(data.organization_id).trigger('change');
      offcanvas.find('#remarks').val(data.remarks);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
