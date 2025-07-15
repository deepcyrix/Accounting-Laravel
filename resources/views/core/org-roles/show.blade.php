@extends('_layouts.portal')

@section('title', 'Organization Roles Management')

@section('vendor-styles')
@endsection

@section('page-styles')
<style>
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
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
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
      @include('_partials.error-alert')
      @include('_partials.warning-alert')
      @include('_partials.danger-alert')
      @include('_partials.info-alert')
    </div>
  </div>
  <div class="row">
    <div class="col-lg-3 mb-3">
      <div class="card">
        <div class="card-body">
          <div class="text-center">
            @if($user->avatar)
              <img class="avatar-xl mb-3 rounded" height="113" width="auto"
              src="{{ getSftpStaticFile($user->avatar) }}" 
              alt="{{ "{$user->full_name}-image" }}"/>
            @else
              <span class="avatar avatar-xl mb-3 rounded"
              id="attachment-span-tag">{{ ucfirst($user->initialName()) }}</span>
            @endif
            <h2 class="m-0 mb-1">{{ $user->full_name }}</h2>
            <div class="text-secondary"> {{ $user->email ?? '' }} </div>
          </div>
          <hr>
          <h3 class="text-muted">Details</h3>
          <div class="d-flex justify-content-between">
            <h5>Phone:</h5>
            <span>{{ $user->phone ?? 'None' }}</span>
          </div>
          <div class="d-flex justify-content-between">
            <h5>Last Activity:</h5>
            <span>{{ lastLoggedIn($user) }}</span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-9">
      <div class="card">
        <div class="card-body">
          @livewire('core.organization-roles.organization-tab', [encrypt($user->id)])
        </div>
      </div>
    </div>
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
