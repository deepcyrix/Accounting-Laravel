@extends('_layouts.portal-header')

@section('title', 'Dashboard')

@section('vendor-styles')
  <link href="{{ asset('css/tabler-flags.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-payments.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-vendors.min.css') }}" rel="stylesheet"/>
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/contents/avatar.css')}}">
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
    <div class="row">
      <!--div class="col-3">
        {{-- <div class="card"> --}}
          {{-- <div class="card-body"> --}
            <h2>Hi, <b>{{ auser()->first_name }}!</b></h2>
            @include('portal.timezone')
          {{-- </div> --}}
        {{-- </div> --}}
      </div-->
      <div class="dashboard-heading pb-3">
        <div class="d-flex justify-content-between">
          <div>
              <h1 class="greeting mb-0">Good Afternoon, Elyon</h1>
              <span class="date">20 July,</span> <span class="day">Wednesday</span>
          </div>
          <div class="time">
            <h1 class="mb-0">
              12:01 PM
            </h1>
            <span class="country float-end">Philippines</span>
          </div>
        </div>
      </div> 
      <div class="dashboard-tabs">
        <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
          <li class="nav-item ">
            <a href="#tab-view-all" class="nav-link nav-link-title active" data-bs-toggle="tab">View All</a>
          </li>
          <li class="nav-item ">
            <a href="#tab-client-queries" class="nav-link nav-link-title" data-bs-toggle="tab">
              Client Queries
              <span class="badge badge-pill bg-red-lt text-capitalize fw-normal fs-6">17</span>
              <span class="badge badge-pill bg-orange-lt text-capitalize fw-normal fs-6">22</span>
              <span class="badge badge-pill bg-yellow-lt text-capitalize fw-normal fs-6">9</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#tab-deep-queries" class="nav-link nav-link-title" data-bs-toggle="tab">
              Deep Queries
              <span class="badge badge-pill bg-red-lt text-capitalize fw-normal fs-6">7</span>
              <span class="badge badge-pill bg-orange-lt text-capitalize fw-normal fs-6">12</span>
              <span class="badge badge-pill bg-yellow-lt text-capitalize fw-normal fs-6">3</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#tab-emails" class="nav-link nav-link-title" data-bs-toggle="tab">
              Emails
              <span class="badge badge-pill bg-orange-lt text-capitalize fw-normal fs-6">2</span>
              <span class="badge badge-pill bg-yellow-lt text-capitalize fw-normal fs-6">61</span>
            </a>
          </li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active show" id="tab-view-all">
            {{-- @include('Deep.dashboard-views.view-all-tab') --}}
            <div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-3">
              <div class="col-sm-6 col-lg-2">
                <a href="#" class="card card-sm border-0 p-0">
                  <div class="card-body p-2">
                    <div class="row align-items-center">
                      <div class="col-auto ps-3">
                        <span class="avatar avatar-sm bg-blue-lt fs-3">SO</span>
                      </div>
                      <div class="col">
                        <div class="subheader">Total Entries</div>
                        <div class="fw-bold fs-2">12000</div>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 col-lg-2">
                <a href="#" class="card card-sm border-0 p-0">
                  <div class="card-body p-2">
                    <div class="row align-items-center">
                      <div class="col-auto ps-3">
                        <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-file-text icon"></i></span>
                      </div>
                      <div class="col">
                        <div class="subheader">Draft</div>
                        <div class="fw-bold fs-2">20</div>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 col-lg-2">
                <a href="#" class="card card-sm border-0 p-0">
                  <div class="card-body p-2">
                    <div class="row align-items-center">
                      <div class="col-auto ps-3">
                        <span class="avatar avatar-sm bg-cyan-lt"><i class="ti ti-send icon"></i></span>
                      </div>
                      <div class="col">
                        <div class="subheader">Sent to Client</div>
                        <div class="fw-bold fs-2">101</div>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 col-lg-2">
                <a href="#" class="card card-sm border-0 p-0">
                  <div class="card-body p-2">
                    <div class="row align-items-center">
                      <div class="col-auto ps-3">
                        <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-user-check icon"></i></span>
                      </div>
                      <div class="col">
                        <div class="subheader">Approved By Client</div>
                        <div class="fw-bold fs-2">332</div>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 col-lg-2">
                <a href="#" class="card card-sm border-0 p-0">
                  <div class="card-body p-2">
                    <div class="row align-items-center">
                      <div class="col-auto ps-3">
                        <span class="avatar avatar-sm bg-azure-lt"><i class="ti ti-files icon"></i></span>
                      </div>
                      <div class="col">
                        <div class="subheader">With Sales Invoice</div>
                        <div class="fw-bold fs-2">5000</div>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 col-lg-2">
                <a href="#" class="card card-sm border-0 p-0">
                  <div class="card-body p-2">
                    <div class="row align-items-center">
                      <div class="col-auto ps-3">
                        <span class="avatar avatar-sm bg-green-lt"><i class="ti ti-checkbox icon"></i></span>
                      </div>
                      <div class="col">
                        <div class="subheader">Fulfilled</div>
                        <div class="fw-bold fs-2">1900</div>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="tab-client-queries">
            {{-- @include('Deep.dashboard-views.client-queries-tab') --}}
          </div>
          <div class="tab-pane" id="tab-deep-queries">
            {{-- @include('Deep.dashboard-views.deep-queries-tab') --}}
          </div>
          <div class="tab-pane" id="tab-emails">
            {{-- @include('Deep.dashboard-views.emails-tab') --}}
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



