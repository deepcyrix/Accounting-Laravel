@extends('_layouts.deep')

@section('title', 'Roles and Permissions')

@section('page-styles')
  @include('deep._partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a href="{{route('core.roles.create')}}"
        class="btn btn-primary store-record">
          <i class="ti ti-plus icon"></i>
        Add Role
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
      @include('core.roles.table')
  </div>
</div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="batch-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('core.roles.batchDelete') }}" method="POST" enctype="multipart/form-data">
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

<!--DELELE MODAL-->
<x-modal.delete id="entity-delete" form="entity-delete-form">
  <!--message variable optional message="message" -->
</x-modal.delete>
@endsection

@section('page-scripts')
@include('deep._partials.checkbox-js')
@include('deep._partials.batch-delete-js')
@include('deep._partials.ajax-table-js')
@endsection