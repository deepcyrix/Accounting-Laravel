@extends('_layouts.portal')

@section('title','Categories')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container p-0" id="alert-con" >
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">

    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          {{-- @cannot('list customers')
            <div id="error-section">
              <div class="empty">
                <div class="mb-4">
                  <img src="{{ asset('doi/images/illustrations/403.png') }}" height="128" alt="Restricted Access">
                </div>
                <p class="empty-title">Access Denied</p>
                <p class="empty-subtitle text-muted">
                    Your account has restricted access to this page. <br>Please contact your organization admin or customer support for assistance.
                </p>
              </div>
            </div>
          @endcannot --}}
          {{-- @can('list customers') --}}
            <div class="row mb-3">
              <div class="col-4">
                @include('_partials.forms.search')
              </div>
              <div class="col-auto ms-auto">
                <div class="d-flex align-items-center">
                  {{-- @can('create customers') --}}
                    <a class="btn btn-primary store-record me-2"
                      data-url="{{ route('portal.categories.store', array_merge(['organization_id' => auser()->organization->id])) }}"
                      data-bs-toggle="modal" 
                      data-bs-target="#modal-category-form">
                      <i class="ti ti-plus icon"></i>
                      New
                    </a>
                    <a data-bs-toggle="modal" data-bs-target="#entity-import"
                    class="btn btn-outline-primary me-2">
                      Import
                    </a>
                    @include('_partials.drop-actions', [
                      'can_delete' => true,
                      'xlxs' => '#entity-export'
                    ])
                  {{-- @endcan --}}
                  {{-- @can('import customers')
                    <a data-bs-toggle="modal" data-bs-target="#entity-import"
                    class="btn btn-outline-primary me-2">
                      Import
                    </a>
                  @endcan
                  @canany(['delete customers','export customers'])
                    @include('_partials.drop-actions', [
                      'xlxs' => '#entity-export'
                    ])
                  @endcanany --}}
                </div>
              </div>
            </div>
            <div id="tag_container">
              {{-- @livewire('core.category.list-table') --}}
              @include('portal.organization.master-lists.categories.table')
            </div>
          {{-- @endcan --}}
        </div>
      </div>

    </div>
  </div>
</div>
@endsection


@section('modals')

  @include('_partials.modals.batch-delete', ['url' => route('portal.categories.batchDelete')])
  @include('_partials.modals.export', ['url' => route('portal.categories.export')])

  <div class="modal modal-blur fade" id="modal-category-form" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title category-title">New Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" id="category-form" novalidate class="needs-validation" method="POST" enctype="multipart/form-data">
          @csrf
          @method("PATCH")
          <div class="modal-body">
            @livewire('core.category.form-input')
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Save</button>
          </div>
        </form>

      </div>
    </div>
  </div>

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('portal.categories.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Import to Category Setting </h4>
          <div class="modal-body py-0 mt-3">
            <h4 class="text-start">Import Guidelines:</h4>
            <div class="d-flex guide-1 text-start mt-3">
              <span class="me-1">1.</span>
              <span>Ensure that your import file adheres to the correct format. To assist you, you may download our sample import file for comparison or directly input your data into the provided template.</span>
            </div>
            <div class="alert alert-important bg-warning-lt mt-3">
              <div class="d-flex">
                <div class="me-1">
                <i class="ti ti-alert-triangle icon text-yellow"></i>

                </div>
                <div class="text-start text-muted">
                  Note: If the import file is in incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.
                </div>
              </div>
            </div>
            <a class="btn btn-primary w-50 my-3" href="{{ asset('doi/import-templates/Sample-Category-Setting-Template.xlsx') }}" download="Sample-Category-Setting-Template.xlsx">Download Template</a>
            <div class="input-group custom-file-button py-3 px-4">
              <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
              <input type="file" class="form-control rounded-end" name="importfile" id="inputGroupFile">
              <small class="text-muted form-text text-center w-100">Please upload a file less than 30 MB. Supported File Formats: XLS, XLSX</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-file-import me-1"></i> Upload
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

@include('_partials.modals.delete', ['entity' => 'Category'])
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('doi/js/vendors/regex.js') }}"></script>
@endsection

@section('page-scripts')

@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
  // $('.select2').select2({
  //   dropdownParent: $('#modal-category-form'),
  //   dropdownAutoWidth: true,
  //   width: '100%',
  //   placeholder: "Select Parent Category",
  // });
</script>

<script>
  $(document).on('click', ".store-record", function() {
    var url =  $(this).data('url');
    var form = $("#category-form");
    form.attr('action', url);
    form.find('input[name=_method]').val('POST');
    $('.category-title').html('New Category');

    Livewire.dispatch(`loadForm`,  ['create']);
  });
  $(document).on('click', ".update-record", function () {
    var url =  $(this).data('url');
    var form = $("#category-form");
    var category_id = $(this).data('id');
    $('.category-title').html('Update Category');

    form.attr('action', url);
    form.find('input[name=_method]').val('PATCH');
    Livewire.dispatch(`loadForm`,  ['update',category_id]);
  });
</script>

@endsection
