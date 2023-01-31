@extends('_layouts.deep')

@section('title', 'Service Items')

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
          <i class="ti ti-tag icon"></i>
        Add Service Item
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.service-items.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-tag me-1"></i><span id="form-title">Add Service Item</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
			@csrf
      @method('PATCH')
      <div class="row">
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
          <label class="form-label required">Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter name
          </div>
        </div>
				<div class="mb-3">
          <label class="form-label required">Amount</label>
          <input type="number" class="form-control" name="amount" placeholder="Enter amount" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter amount
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Kind</label>
          <select id="kind" class="form-control" name="kind">
            <option value="">None</option>
						<option value="incvat">incvat</option>
						<option value="exvat">exvat</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select Kind
          </div>
        </div>
				<div class="mb-3">
          <label class="form-label">Vat Type</label>
          <select id="vat_type" class="form-control" name="vat_type">
            <option value="">None</option>
						<option value="VATable">VATable</option>
						<option value="VAT Zero_Rated">VAT Zero rated</option>
						<option value="VAT Exempt">VAT Exempt</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select Vat Type
          </div>
        </div>
				<div class="mb-3">
					<label class="form-label">Description <span class="text-small">(Optional)</span></label>
					<textarea id="desc" class="form-control" name="description" rows="4" placeholder="Enter description"></textarea>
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
@include('_partials.batch-delete-modal', ['url' => route('core.service-items.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Service Item'])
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
  $(".orgselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organization..",
    dropdownParent: $('#entity-add')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.service-items.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Service Item');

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
    var url = route('core.service-items.update', mod_id);

    $('#form-title').text('Edit Service Item');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.service-items.edit', mod_id), function (data) {
      offcanvas.find('input[name="name"]').val(data.name);
			offcanvas.find('input[name="amount"]').val(data.amount);
			offcanvas.find('#desc').val(data.description);
      offcanvas.find('#orgselect').val(data.organization_id).trigger('change');
			offcanvas.find('#kind').val(data.kind).trigger('change');
			offcanvas.find('#vat_type').val(data.vat_type).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection