@extends('_layouts.portal')

@section('title', 'Dashboard')

@section('vendor-styles')
  <link href="{{ asset('css/tabler-flags.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-payments.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-vendors.min.css') }}" rel="stylesheet"/>
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/contents/avatar.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style>
  .cc-widget {
    position: relative;
  }
  .cc-widget > i {
    font-size: 4rem;
    position: absolute;
    bottom: 0px;
    right: 0px;
  }
  a.app-item:hover {
    border: 1px solid var(--tblr-primary);
  }
</style>
@endsection

@section('content')
  <div class="container-fluid">
    <div id="widgets" class="row row-deck row-cards">
      <div class="col-sm-3 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="subheader">Users</div>
              <div class="ms-auto lh-1">
                <div class="dropdown">
                  <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 30 days</a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item active" href="#">Last 30 days</a>
                    <a class="dropdown-item" href="#">Last 3 months</a>
                    <a class="dropdown-item" href="#">Last 6 months</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-baseline">
              <div class="h1 mb-0 me-2">1,224</div>
              <div class="me-auto">
                <span class="text-green d-inline-flex align-items-center lh-1">
                  8% 
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="3 17 9 11 13 15 21 7" /><polyline points="14 7 21 7 21 14" /></svg>
                </span>
              </div>
            </div>
          </div>
          <div class="d-flex mx-3 mb-3">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inviteUser">
              Invite User
            </a>
            <div class="cc-widget ms-auto"><i class="ti ti-users text-muted"></i></div>
          </div>
        </div>
      </div>

      <div class="col-sm-3 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="subheader">Organizations</div>
              <div class="ms-auto lh-1">
                <div class="dropdown">
                  <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 30 days</a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item active" href="#">Last 30 days</a>
                    <a class="dropdown-item" href="#">Last 3 months</a>
                    <a class="dropdown-item" href="#">Last 6 months</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-baseline">
              <div class="h1 mb-0 me-2">103</div>
              <div class="me-auto">
                <span class="text-green d-inline-flex align-items-center lh-1">
                  3%
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="3 17 9 11 13 15 21 7" /><polyline points="14 7 21 7 21 14" /></svg>
                </span>
              </div>
            </div>
          </div>
          <div class="d-flex mx-3 mb-3">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOrg">
              Add Organization
            </a>
            <div class="cc-widget ms-auto"><i class="ti ti-building-bank text-muted"></i></div>
          </div>
        </div>       
      </div>

      <div class="col-sm-3 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="subheader">Platforms</div>
              <div class="ms-auto lh-1">
                <div class="dropdown">
                  <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 30 days</a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item active" href="#">Last 30 days</a>
                    <a class="dropdown-item" href="#">Last 3 months</a>
                    <a class="dropdown-item" href="#">Last 6 months</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-baseline">
              <div class="h1 mb-0 me-2">5</div>
            </div>
          </div>
          <div class="d-flex mx-3 mb-3">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPlatform">
              </i>Add Platform
            </a>
            <div class="cc-widget ms-auto"><i class="ti ti-apps{{-- app-window --}} text-muted"></i></div>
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



