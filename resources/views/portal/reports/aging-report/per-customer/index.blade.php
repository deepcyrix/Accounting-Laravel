@extends('_layouts.portal')

@section('title', $organization->name. ' Aging Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header-actions')
@endsection

@section('content')
{{-- <div class="container-fluid">
  My  {{ auser()->organization->name }} permissions:<br><br>
  @foreach(auser()->getAllPermissions() as $perm)
    <li>{{ $perm->name }}</li>
  @endforeach
</div> --}}
<div class="container-xl">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.reports._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4">Per Customer Aging Report</h2>
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
            </div>
          </div>
          @widget('per_customer')
          <div id="tag_container">
            @include('portal.reports.aging-report.per-customer.table')
          </div>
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
@endsection
