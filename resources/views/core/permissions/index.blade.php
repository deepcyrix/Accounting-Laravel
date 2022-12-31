@extends('_layouts.deep')

@section('title', 'Module Permissions')

@section('page-styles')
@include('deep._partials.table-header-dark')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a data-bs-toggle="offcanvas" href="#add-record" role="button" aria-controls="offcanvasEnd" 
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-plus icon"></i>
        Add Module Permission
      </a>
      <div class="dropdown">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-command me-1"></i> Bulk Actions
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
            <i class="ti ti-trash me-2"></i> Delete Selected
          </a>
        </div>
      </div>
    </div>
  </div>     
@endsection

@section('content')
<div class="container-xl">
  @include('_layouts.sections.misc.notif-alerts')
  <div class="search-categories mb-3">
    <form id="search-model">
      <span class="input-icon">
        <input id="indexSearch" type="text" class="form-control" placeholder="Search…" name="search" value="{{ $search ?? '' }}">
        <span class="input-icon-addon me-3">
          <!-- Download SVG icon from http://tabler-icons.io/i/search -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
        </span>
      </span>
    </form>
  </div>
  <div id="tag_container">
    @include('core.permissions.table')
  </div>
</div>
@endsection 

@section('modals')
<div class="modal modal-blur fade" id="batch-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('core.permissions.batchDelete') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <div class="text-muted">Be careful!<br> Do you really want to remove <span class="idLength"></span> items?<br> This action can be undone in archive if you have permission.</div>
          <input type="hidden" name="bulkids" id="bulkids" required>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-danger w-100" data-bs-dismiss="modal">
                  <i class="ti ti-trash me-1"></i>Delete <span class="idLength mx-1"></span> items
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<!--DELETE MODAL -->
<x-modal.delete id="entity-delete" form="entity-delete-form">
  <!--message variable optional message="message" -->
</x-modal.delete>

@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="add-record" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-building-skyscraper me-1"></i><span id="form-title">Add Organization</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter module name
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

@section('page-scripts')
@include('deep._partials.validation-js')
@include('deep._partials.checkbox-js')
@include('deep._partials.ajax-table-js')
@include('deep._partials.batch-delete-js')
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.permissions.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Module');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    offcanvas.find('#form-submit-btn').text('SAVE');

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
    var id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('core.permissions.update', id);

    $('#form-title').text('Edit Module');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.permissions.edit', id), function (data) {
      offcanvas.find('input[name="name"]').val(data.name);

      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
