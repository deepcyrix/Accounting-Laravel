@extends('_layouts.portal-header')

@section('title', 'Dashboard')

@section('vendor-styles')
  <link href="{{ asset('css/tabler-flags.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-payments.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-vendors.min.css') }}" rel="stylesheet"/>
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/contents/avatar.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style>
  span.verse {
    font-size: 1.15em;
  }
  table.table thead tr th {
    background: #f4f6fa!important;
  }
  table#ar-overview tr th,
  table#ar-overview tr td {
    text-align: center;
  }
  table#ar-overview td:first-child > div.amount {
    font-weight: 500;
  }
  table#ar-overview .amount {
    font-size: 1.15em;
    font-weight: 400;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="dashboard-heading pb-3">
        <div class="d-flex justify-content-between">
          <div>
            <h1 class="greeting mb-0">Good Afternoon, {{ auser()->first_name }}</h1>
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
      <div class="row"> 
        <div class="col-lg-3">
          <div class="card mb-3">
            <div class="card-body py-4">
              <h2 class="greeting mb-3">Welcome to Maxima, {{ auser()->first_name }}!</h2>
              <span class="verse">John 15:13 "Greater love has no one than this: to lay down one's life for one's friends."</span>
              <!--div class="pt-4 text-center">
                <img src="{{ asset('doi/images/illustrations/welcome-hello.png') }}" height="230" alt="">
              </div-->
            </div>
          </div>

          <!--div class="card">
            <div class="card-body py-2">
              <div class="empty">
                <div class="mb-2">
                  <img src="{{ asset('doi/images/illustrations/coming-soon.png') }}" height="150" alt="">
                </div>
                <p class="empty-title {{-- text-primary --}}">Coming Soon</p>
                <p class="empty-subtitle">
                  Stay tuned for upcoming features!
                </p>
              </div>
            </div>
          </div-->
        </div>
        <div class="col-lg-9">
          <div id="overview-widgets" class="row mb-1">
            <div class="col-lg-4 mb-3">
              <a href="#" class="card card-sm border-0 p-0">
                <div class="card-body p-2">
                  <div class="row align-items-center">
                    <div class="col-auto ps-3">
                      <span class="avatar avatar-sm bg-azure-lt fs-3"><i class="ti ti-cash icon"></i></span>
                    </div>
                    <div class="col">
                      <div class="subheader">Total Invoiced Amount</div>
                      <div class="fw-bold fs-3">₱17,400,300,200</div>
                      <div class="text-muted fs-5">8000 entries</div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-lg-4 mb-3">
              <a href="#" class="card card-sm border-0 p-0">
                <div class="card-body p-2">
                  <div class="row align-items-center">
                    <div class="col-auto ps-3">
                      <span class="avatar avatar-sm bg-lime-lt fs-3"><i class="ti ti-checkbox icon"></i></span>
                    </div>
                    <div class="col">
                      <div class="subheader">Total Collected Amount</div>
                      <div class="fw-bold fs-3">₱11,030,300,200</div>
                      <div class="text-muted fs-5">5000 entries</div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-lg-4 mb-3">
              <a href="#" class="card card-sm border-0 p-0">
                <div class="card-body p-2">
                  <div class="row align-items-center">
                    <div class="col-auto ps-3">
                      <span class="avatar avatar-sm bg-yellow-lt fs-3"><i class="ti ti-rotate-clockwise-2 icon"></i></span>
                    </div>
                    <div class="col">
                      <div class="subheader">Total Outstanding Balance</div>
                      <div class="fw-bold fs-3">₱6,370,000,000</div>
                      <div class="text-muted fs-5">3000 entries</div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-lg-12 mb-3">
              <div class="card">
                <div class="card-header d-flex align-items-center p-2">
                  <span class="form-label py-1 ps-1 mb-0">Total Receivables</span>
                <div class="ms-auto text-muted py-1 pe-1">
                  <a href="{{ route('portal.aging-reports.detailedReport') }}" class="btn btn-sm-new-variation btn-outline-primary" type="button">
                    <span class="btn-title">View Aging Report</span>
                    <i class="ti ti-circle-chevron-right icon"></i>
                  </a>
                </div>
                </div>
                <div class="table-responsive">
                  <table id="ar-overview" class="table table-vcenter card-table">
                    <thead>
                      <tr>
                        <th>Total Outstanding Balance</th>
                        <th>0-30 DAYS</th>
                        <th>31-60 DAYS</th>
                        <th>61-90 DAYS</th>
                        <th>OVER 90 DAYS</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <div class="amount">100,000,000</div>
                          <div class="fs-5">100%</div>
                        </td>
                        <td>
                          <div class="amount">25,000,000</div>
                          <div class="entries text-muted fs-5">25%</div>
                        </td>
                        <td>
                          <div class="amount">55,000,000</div>
                          <div class="entries text-muted fs-5">55%</div>
                        </td>
                        <td>
                          <div class="amount">15,000,000</div>
                          <div class="entries text-muted fs-5">15%</div>
                        </td>
                        <td>
                          <div class="amount">5,000,000</div>
                          <div class="entries text-muted fs-5">5%</div>
                        </td>
                      </tr>
                      <!--tr>
                        <td colspan="5"{{--  class="d-flex justify-content-center text-center" --}}>
                          <button class="btn btn-sm-new-variation btn-primary" type="button">
                            <span class="btn-title">View Aging Report</span>
                            <i class="ti ti-circle-chevron-right icon"></i>
                          </button>
                        </td>
                      </tr-->
                    </tbody>
                    {{-- <tfoot><td></td></tfoot> --}}
                  </table>
                </div>
              </div>
            </div>
            <div class="col-lg-12 mb-3">
              <div class="card">
                <div class="card-body">
                  <div class="empty">
                    <div class="mb-2">
                      <img src="{{ asset('doi/assets/illustrations/coming-soon.png') }}" height="150" alt="">
                    </div>
                    <p class="empty-title {{-- text-primary --}}">Coming Soon</p>
                    <p class="empty-subtitle">
                      Stay tuned for upcoming features!
                    </p>
                  </div>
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


