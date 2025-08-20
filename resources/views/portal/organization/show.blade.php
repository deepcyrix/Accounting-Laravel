@extends('_layouts.portal')

@section('title', "$organization->name's Profile")

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
  .ck-editor__main .ck-editor__editable{
    height: 180px;
  }
  .text-muted-sub { color: #7e8592; }

  .logs-datetime { font-size: 0.865em; }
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

  <!-- Organization Overview -->
  <div class="card mb-4 shadow-sm border-0">
    <div class="card-body d-flex align-items-center">
      <div class="me-3">
        @if($organization->icon_logo)
          <img src="{{ getSftpStaticFile($organization->icon_logo) }}" height="73" alt="{{ ucfirst($organization->name) }}" class="me-2">
        @else
          <span class="avatar avatar-lg bg-primary-lt">
            <i class="ti ti-building icon fs-2"></i>
          </span>
        @endif
      </div>
      <div class="flex-grow-1">
        <h3 class="mb-1">{{ $organization->name ?? 'Missing Organization Name' }}</h3>
        {{-- <p class="text-muted mb-0">"Empowering Logistics and Supply Chain Efficiency"</p> --}}
      </div>
      <div>
        @if (auser()->organization->code == $organization->code)
          <strong class="text-primary">
            Current Active Organization
          </strong>
        @else
          <a class="btn btn-outline-success" 
            href="{{ route('portal.organization.activate', encrypt($organization->code)) }}">
            <i class="ti ti-check me-1"></i> Set As Active
          </a>
        @endif
      </div>
    </div>
  </div>

  <!-- Two Column Layout -->
  <div class="row">

    <!-- Left Column -->
    <div class="col-md-8">

      <!-- General Info -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">General Information</h5>
        </div>
        <div class="card-body">
          <span class="row mb-0">
            <dt class="col-sm-4">Organization Code</dt>
            <dd class="col-sm-8">{{ $organization->code }}</dd>

            @if($organization->profile)

              @if($organization->profile->tin)
                <dt class="col-sm-4">TIN</dt>
                <dd class="col-sm-8">{{ $organization->profile->tin }}</dd>
              @endif

              @if($organization->profile->website)
                <dt class="col-sm-4">Website</dt>
                <dd class="col-sm-8">{{ $organization->profile->website }}</dd>
              @endif
              
              @if($organization->profile->email)
                <dt class="col-sm-4">Email</dt>
                <dd class="col-sm-8">{{ $organization->profile->email }}</dd>
              @endif

              @if($organization->profile->telephone)
                <dt class="col-sm-4">Telephone</dt>
                <dd class="col-sm-8">{{ $organization->profile->telephone }}</dd>
              @endif

            @endif

            {{-- <dt class="col-sm-4">Industry</dt>
            <dd class="col-sm-8">Logistics & Supply Chain</dd> --}}

            @if($organization->primary)
              <dt class="col-sm-4">Address</dt>
              <dd class="col-sm-8">{!! $organization->primary->form_address !!}</dd>
            @endif

            {{-- <dt class="col-sm-4">Date Joined</dt>
            <dd class="col-sm-8">March 15, 2022</dd> --}}
          </span>
        </div>
      </div>

      <!-- Your Roles -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Your Roles</h5>
        </div>
        <div class="card-body">
          <div class="d-flex flex-wrap gap-2">
            @foreach ($roles as $role)
              <span class="badge badge-outline text-info">{{ $role }}</span>
            @endforeach
          </div>
        </div>
      </div>

    </div>

    <!-- Right Column -->
    <div class="col-md-4">

      <!-- Quick Stats -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Quick Stats</h5>
        </div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            @if ($organization->projects->count() > 0)
              <li class="list-group-item d-flex justify-content-between">
                Active Projects <span class="fw-bold">{{ $organization->projects->count() }}</span>
              </li>
            @endif

            @if ($organization->customers->count() > 0)
              <li class="list-group-item d-flex justify-content-between">
                Customers <span class="fw-bold">{{ $organization->customers->count() }}</span>
              </li>
            @endif

            @if ($organization->vendors->count() > 0)
              <li class="list-group-item d-flex justify-content-between">
                Vendors <span class="fw-bold">{{ $organization->vendors->count() }}</span>
              </li>
            @endif
          </ul>
        </div>
      </div>

      <!-- Key Contacts -->
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">Key Contacts</h5>
        </div>
        <div class="card-body">
          <div class="empty">
            <div class="mb-2">
              <img src="{{ asset('doi/assets/illustrations/coming-soon.png') }}" height="150" alt="">
            </div>
            <p class="empty-title">Coming Soon</p>
            <p class="empty-subtitle">
              Stay tuned for upcoming features!
            </p>
          </div>
        </div>
      </div>

    </div>

  </div>
</div>

@endsection

@section('modals')

@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
@include('_partials.validation-js')
@endsection

@section('page-scripts')

@endsection
