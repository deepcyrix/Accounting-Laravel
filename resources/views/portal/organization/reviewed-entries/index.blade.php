@extends('_layouts.' . userside())

@section('title', "$organization->name Reviewed Entries")

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/timeline.css') }}">
@include('_partials.tables.styles.header-dark')
<style>
  .alert-container .alert {
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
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
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>

      <div class="col d-flex flex-column">
        <div class="card-body">

          <h2 class="mt-1 mb-4">Reviewed Entries</h2>
          <p class="text-muted mb-4">These are the organization's reviewed records across different modules.</p>

          @livewire('masterlist.reviewed-log.reviewed-log-table', ['table_type' => 'organization_based'])

        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
{{-- Additional JavaScript if needed --}}
@endsection
