@extends('_layouts.custom-header')

@section('title', 'Organization Roles')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('pages-styles')
@include('_partials.tables.styles.header-dark')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<style>
  .org-logo-widget {
    max-width: 200px;
  }
  .header-menu {
    background-color: #fff;
  }
  ul.header-menu > .nav-item > .nav-link.active {
    border-bottom: 3px solid var(--tblr-blue);
    color: var(--tblr-blue);
  }
</style>
@endsection

@section('content')
<div class="container-fluid">
  @include('_partials.org-header-menu', ['organization' => $organization])

  <div class="row mb-2 mt-0">
    <div class="col-8"></div>
    <div class="col-4">
      <div class="col-auto ms-auto">
        <div class="btn-list">
          <a data-bs-toggle="modal" href="#inviteUsers" role="button"
            class="btn btn-primary">
              <i class="ti ti-plus icon"></i>
            Create Role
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
    </div>
  </div>

  <div id="tag_container">
    @include('deep.organizations.roles.table')
  </div>
</div>
@endsection

@section('modals')
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
{{-- @include('_partials.validation-js') --}}
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@endsection
