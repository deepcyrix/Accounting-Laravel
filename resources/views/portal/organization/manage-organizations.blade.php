@extends('_layouts.portal')

@section('title', "$user->full_name's All Organizations")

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
  {{-- <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column">

        <div class="card-body">
          <div class="d-flex mb-4">
            <div>
              <h2 class="mt-1">{{ $user->full_name }}'s All Organizations</h2>
              <p>All information here will be shown in your Organization's Invoice as headings</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div> --}}

  <a 
    href="{{ route('portal.organization.show', encrypt($user->organization->code)) }}" 
    class="flex-grow-1 text-reset text-decoration-none"
    style="cursor: pointer;"
  >
    <div class="card mb-4 border border-primary shadow-sm">
      <div class="card-body">
        <h4 class="card-title text-primary mb-2">Current Active Organization</h4>
        @if ($user->organization)
          <div>
            <h5 class="fw-bold mb-1">{{ $user->organization->name }}</h5>
            {{-- <p class="mb-0 text-muted">{{ $user->organization->description ?? 'No description provided.' }}</p> --}}
          </div>
        @else
          <p class="text-muted">No active organization selected.</p>
        @endif
      </div>
    </div>
  </a>

  <div class="card">
    <div class="card-body">
      <h4 class="card-title mb-3">Organizations Assigned to {{ $user->full_name }}</h4>

      @if ($organizations->isNotEmpty())
        <ul class="list-group list-group-flush">
          @foreach ($organizations as $organization)
            <li class="list-group-item p-0">
              <div class="d-flex justify-content-between align-items-start hover-bg-light">
                
                {{-- Anchor covers left side --}}
                <a 
                  href="{{ route('portal.organization.show', encrypt($organization->code)) }}" 
                  class="flex-grow-1 text-reset text-decoration-none p-3 d-block"
                  style="cursor: pointer;"
                >
                  <strong>{{ $organization->name }}</strong>
                  <div class="text-muted small">{{ $organization->description ?? 'No description.' }}</div>
                </a>

                {{-- Dropdown stays on the right --}}
                <div class="dropdown pe-2 pt-2">
                  <a class="icon" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="{{ route('portal.organization.activate', encrypt($organization->code)) }}">
                        <i class="ti ti-building-skyscraper me-1"></i> Set as Active
                      </a>
                    </li>
                  </ul>
                </div>

              </div>
            </li>
          @endforeach
        </ul>
      @else
        <p class="text-muted">No organizations assigned.</p>
      @endif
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
