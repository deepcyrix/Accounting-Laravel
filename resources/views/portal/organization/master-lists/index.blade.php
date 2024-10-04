@extends('_layouts.portal')

@section('title','Manage Masterlist')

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
          <div id="tag_container">
            <style>
              .empty{
                justify-content: right;
              }
            </style>
            <div class="empty">
              <div class="mb-4">
                <h1><i class="ti ti-arrow-big-left-line-filled" style="font-size: 94px"></i></h1>
                {{-- <img src="{{ asset('doi/assets/illustrations/No data-amico.svg') }}" height="128" alt=""> --}}
              </div>
              <p class="empty-title text-muted fs-3">Select a Masterlist on the Left Navigation</p>
              <p class="empty-subtitle text-muted">
                
              </p>
            </div>            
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
@endsection

@section('page-scripts')
@endsection
