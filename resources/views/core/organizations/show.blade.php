@extends('_layouts.portal')

@section('title', "$organization->name Profile")

@section('vendor-styles')
@endsection

@section('page-styles')
<style>
  .table-responsive {
    border-radius: 5px;
  }
  .table thead th, .markdown > table thead th {
    color: var(--tblr-primary);
    background: #fff;
    padding: 0.7rem;
  }
  table#users-table tbody > tr > td:last-child {
    width: 10px;
  }
  .theme-dark .dropdown-menu-end > .dropdown-item {
    color: #fff !important;
  }
  .theme-dark .dropdown-menu-end > .dropdown-item.text-danger{
    color: red !important;
  }
  .form-check-input:checked {
    background-color: var(--tblr-azure);
  }
  .form-check-input:disabled {
    opacity: 1;
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
  {{-- <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
    </div>
  </div> --}}
@endsection

@section('content')

  <div class="container-fluid">
    <div class="col-auto ms-auto">

      @include('core.organizations._partial.profile-header')

    </div>
  </div>

@endsection

@section('modals')
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.modals.delete-js')

@endsection

@section('page-scripts')
@endsection
