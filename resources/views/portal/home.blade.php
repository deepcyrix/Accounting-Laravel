@extends('_layouts.portal-header')

@section('title', 'Dashboard')

@section('vendor-styles')
  <link href="{{ asset('css/tabler-flags.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-payments.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-vendors.min.css') }}" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/components/table-scroll.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/contents/avatar.css')}}">
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
  <style>
    span.verse {
      font-size: 1.15em;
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
    .dtheader {
      /* background: #fff !important; */
      /* color: #1ea1f1 !important; */
    }
    .alert-container .alert{
      width: 448px;
    }
  </style>
@endsection

@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="dashboard-heading pb-3">
        <div class="d-flex justify-content-between">
          <div>
            <h1 class="greeting mb-0">{{ greetings() }}, {{ auser()->first_name }}</h1>
            <span class="date">{{ date('d F') }},</span> <span class="day">{{ date('l') }}</span>
          </div>
          <div class="time">
            <h1 class="mb-0">
              @livewire('current-time')
            </h1>
            <span class="country float-end">Philippines</span>
          </div>
        </div>
      </div>
      <div class="alert-container d-flex justify-content-end" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>
      <div class="row">
        <div class="col-lg-3">
          {{-- @widget('settings-onboarding') --}}
          @include('widgets.settings-onboarding')
          <div class="card mb-3">
            <div class="card-body py-4">
              <h2 class="greeting mb-3">Welcome to {{ env('APP_NAME') }}, {{ auser()->first_name }}!</h2>
              <span class="verse">{!! quote()  !!}</span>
            </div>
          </div>
          <!-- Modules Summary Carousel Start -->
          <div class="col-lg-12 mb-3">
            @widget('dashboard.approval_carousel_counter_widget')
          </div>
          <!-- Modules Summary Carousel End -->
          <!-- Your Recent Approvals Section Start -->
          <div class="col-lg-12 mb-3">
            {{-- @widget('dashboard.last_approved_entries_widget') --}}
          </div>
          <!-- Your Recent Approvals Section End -->

        </div>
        <div class="col-lg-9">

          {{-- Announcements Component --}}
          <div class="mb-3">
            @livewire('announcement-card', [
              'showDismiss' => true,
              'showRestore' => true
            ])
          </div>

          <div id="overview-widgets" class="row mb-1">
            @widget('dashboard.home_invoice_insights')
            <div class="col-lg-12 mb-3">
              <div class="row">
                <div class="col-lg-12">
                  <!-- Pending Approval Section -->
                  <div class="col-lg-12 mb-3">
                    {{-- @livewire('dashboard.pending-approval-table') --}}
                  </div>
                </div>
                <!-- Recent Approvals Section --> 
                <div class="col-lg-12 mb-3">
                  @widget('dashboard.last_approved_entries_widget')
                </div>
              </div>
              
            </div>
            <!-- <div class="col-lg-12 mb-3">
              <div class="card">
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
            </div> -->
          </div>
        </div>

        @canany([
          'list sales-invoices',
          'list service-invoices',
          'list progress-billing-invoices'
        ])
          <div class="hr-text fs-3 text-success"> Inflows</div>

          <!-- Pending REVIEWER Section -->
          <div class="col-lg-6">
            <div class="row">
              <div class="col-lg-12 mb-3">
                @livewire('dashboard.pending-approval-table', [
                  'selectedModules' => [
                    'sales-invoices',
                    'service-invoices',
                    'progress-billing-invoices',
                  ],
                  'withAssignTrait' => true,
                  'pendingType' => 'reviewer'
                ])
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="col-lg-12">
              <!-- Pending APPROVAL Section -->
              <div class="col-lg-12 mb-3">
                @livewire('dashboard.pending-approval-table', [
                  'selectedModules' => [
                    'sales-invoices',
                    'service-invoices',
                    'progress-billing-invoices',
                  ],
                  'withAssignTrait' => true,
                  'pendingType' => 'approver'
                ])
              </div>
            </div>

          </div>

          <!-- My Created Documents -->
          <div class="col-lg-12">
            <div class="row">
              <!-- Table -->
              <div class="col-lg-12 mb-3">
                <!-- Livewire on Created Documents here -->
                @livewire('dashboard.created-pending-document', [
                  'selectedModules' => [
                    'sales-invoices',
                    'service-invoices',
                    'progress-billing-invoices',
                  ],
                ])
              </div>
            </div>
          </div>
        @endcanany

        @canany([
          'list payment-requests',
          'list cash-advances',
          'list project-cash-advances',
          'list cash-vouchers',
          'list check-vouchers',
          'list petty-cash-vouchers',
          'list telex-vouchers',
          'list vouchers',
        ])
          <div class="hr-text fs-3 text-danger"> Outflows</div>


          <div class="col-lg-6">
            <div id="overview-widgets" class="row mb-1">
              <div class="row">
                <div class="col-lg-12">
                  <!-- Pending REVIEW Section -->
                  <div class="col-lg-12 mb-3">
                    @livewire('dashboard.pending-approval-table', [
                      'selectedModules' => [
                        'payment-requests',
                        'cash-advances',
                        'project-cash-advances',
                        'cash-vouchers',
                        'check-vouchers',
                        'petty-cash-vouchers',
                        'telex-vouchers',
                        'vouchers',
                      ],
                      'withAssignTrait' => true,
                      'pendingType' => 'reviewer'
                    ])
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="row">
              <!-- Pending APPROVAL Section -->
              <div class="col-lg-12 mb-3">
                @livewire('dashboard.pending-approval-table', [
                  'selectedModules' => [
                    'payment-requests',
                    'cash-advances',
                    'project-cash-advances',
                    'cash-vouchers',
                    'check-vouchers',
                    'petty-cash-vouchers',
                    'telex-vouchers',
                    'vouchers',
                  ],
                  'withAssignTrait' => true,
                  'pendingType' => 'approver'
                ])
              </div>
            </div>

          </div>

          <!-- My Created Documents -->
          <div class="col-lg-12">
            <div class="row">
              <!-- Table -->
              <div class="col-lg-12 mb-3">
                <!-- Livewire on Created Documents here -->
                @livewire('dashboard.created-pending-document', [
                  'selectedModules' => [
                    'payment-requests',
                    'cash-advances',
                    'project-cash-advances',
                    'cash-vouchers',
                    'check-vouchers',
                    'petty-cash-vouchers',
                    'telex-vouchers',
                    'vouchers',
                  ],
                ])
              </div>
            </div>
          </div>
        @endcanany

        @canany([
          'list journal-entries',
          'view journal-entries'
        ])
          <div class="hr-text fs-3 text-info"> Accounting</div>

          <div class="col-lg-3">

            <div class="row">
              <!-- My Created Journal Entries -->
              @livewire('dashboard.user-journal-entry')

            </div>

          </div>

          <div class="col-lg-9">
            <div class="row mb-3">

              <div class="row">
                @canany([
                  'review journal-entries',
                  'approver journal-entries',
                ])
                  <!-- Pending Table -->
                  @livewire('dashboard.pending-journal-entry-table')
                @endcanany

              </div>

            </div>
          </div>
        @endcanany


      </div>

      <div class="row mb-3">



      </div>
    </div>
  </div>
@endsection

@section('modals')
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
<script>
  $(document).ready(function(){
    var isAlertClosed = localStorage.getItem('alertClosed');
    if (isAlertClosed) {
      $('#setup-onboarding').hide();
    }
    else{
      $('#setup-onboarding').show();
    }
    $('#btn-close-alert').click(function(){
      localStorage.setItem('alertClosed', 'true');
      $('#setup-onboarding').hide();
    });
  })
</script>
@endsection


