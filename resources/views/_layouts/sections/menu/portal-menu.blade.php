<header class="navbar navbar-expand-md navbar-light d-print-none">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
      <a href="/">
        <img src="{{ asset('doi/assets/branding/doi-logo.png') }}" height="22" alt="Overflow" {{-- class="navbar-brand-image" --}}>
      </a>
    </h1>
    <div class="navbar-nav flex-row order-md-last">
      {{-- <a href="/lock-screen?url={{ url()->current() }}" class="nav-link px-0" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Lock Screen">
        <i class="ti ti-lock icon"></i>
      </a> --}}
      <a class="nav-link nav-link-expand px-0" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Maximize Screen">
        <i class="ti ti-maximize icon"></i>
      </a>
      {{-- <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enable Dark Mode">
        <i class="ti ti-moon icon"></i>
      </a>
      <a href="?theme=light" class="nav-link px-0 hide-theme-light" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enable light mode">
        <i class="ti ti-sun icon"></i>
      </a> --}}
      <div class="nav-item dropdown d-md-flex">
        @include('_layouts.sections.menu.menu-items.user-notifications', ['notifications' => auser()->unreadNotifications])
      </div>
      {{-- @if(auser()->active_organization_id)
      <div class="nav-item dropdown">
        @include('_layouts.sections.menu.menu-items.user-organizations')
      </div>
      @endif --}}
      <div class="nav-item dropdown">
        @include('_layouts.sections.menu.menu-items.user-dropdown')
      </div>
    </div>
    <div class="collapse navbar-collapse" id="navbar-menu">
      <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
        <ul class="navbar-nav">
          <li class="nav-item {{ activeMenu('portal.home') }}">
            <a class="nav-link" href="{{ route('portal.home') }}">
              <span class="nav-link-title">
                Home
              </span>
            </a>
          </li>
          @canany(['list salesorders', 'list invoices','list acknowledgmentreceipts','list otherinflows'])
          <li class="nav-item dropdown {{ activeInflowMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Inflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('list salesorders')
              <a class="dropdown-item {{ activeMenu('portal.sales-orders.index') }}" href="{{ route('portal.sales-orders.index') }}">
                <span class="nav-link-title">Sales Orders</span>
              </a>
              @endcan
              @can('list salesorders')
              <a class="dropdown-item {{ activeMenu('portal.job-orders.index') }}" href="{{ route('portal.job-orders.index') }}">
                <span class="nav-link-title">Job Orders</span>
              </a>
              @endcan
              @can('list invoices')
              <a class="dropdown-item {{ activeMenu('portal.sales-invoices.index') }}" href="{{ route('portal.sales-invoices.index') }}">
                <span class="nav-link-title">Sales Invoices</span>
              </a>
              @endcan
              @can('list invoices')
              <a class="dropdown-item {{ activeMenu('portal.service-invoices.index') }}" href="{{ route('portal.service-invoices.index') }}">
                <span class="nav-link-title">Service Invoices</span>
              </a>
              @endcan
              @can('list invoices')
              <a class="dropdown-item {{ activeMenu('portal.progress-billing-invoices.index') }}" href="{{ route('portal.progress-billing-invoices.index') }}">
                <span class="nav-link-title">Progress Billing Invoices</span>
              </a>
              @endcan
              @can('list acknowledgmentreceipts')
              <a class="dropdown-item {{ activeMenu('portal.acknowledgement-receipts.index') }}" href="{{ route('portal.acknowledgement-receipts.index') }}">
                <span class="nav-link-title">Acknowledgement Receipts</span>
              </a>
              @endcan
              @can('list otherinflows')
              <a class="dropdown-item {{ activeMenu('portal.other-inflows.index') }}" href="{{ route('portal.other-inflows.index') }}">
                <span class="nav-link-title">Other Inflows</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          @canany(['list paymentrequests', 'list cashadvances','list projectcashadvances','list cashvouchers','list checkvouchers','list pettycashvouchers','list telexvouchers','list budgetallocations'])
          <li class="nav-item dropdown {{ activeOutflowMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Outflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('list paymentrequests')
              <a class="dropdown-item {{ activeMenu('portal.payment-requests.index') }}" href="{{ route('portal.payment-requests.index') }}">
                <span class="nav-link-title">Payment Requests</span>
              </a>
              @endcan
              @can('list cashadvances')
              <a class="dropdown-item {{ activeMenu('portal.cash-advances.index') }}" href="{{ route('portal.cash-advances.index') }}">
                <span class="nav-link-title">Cash Advances</span>
              </a>
              @endcan
              @can('list projectcashadvances')
              <a class="dropdown-item {{ activeMenu('portal.project-cash-advances.index') }}" href="{{ route('portal.project-cash-advances.index') }}">
                <span class="nav-link-title">Project Cash Advances</span>
              </a>
              @endcan
              @can('list cashvouchers')
              <a class="dropdown-item {{ activeMenu('portal.cash-vouchers.index') }}" href="{{ route('portal.cash-vouchers.index') }}">
                <span class="nav-link-title">Cash Vouchers</span>
              </a>
              @endcan
              @can('list checkvouchers')
              <a class="dropdown-item {{ activeMenu('portal.check-vouchers.index') }}" href="{{ route('portal.check-vouchers.index') }}">
                <span class="nav-link-title">Check Vouchers</span>
              </a>
              @endcan
              @can('list pettycashvouchers')
              <a class="dropdown-item {{ activeMenu('portal.petty-cash-vouchers.index') }}" href="{{ route('portal.petty-cash-vouchers.index') }}">
                <span class="nav-link-title">Petty Cash Vouchers</span>
              </a>
              @endcan
              @can('list telexvouchers')
              <a class="dropdown-item {{ activeMenu('portal.telex-vouchers.index') }}" href="{{ route('portal.telex-vouchers.index') }}">
                <span class="nav-link-title">Telex Vouchers</span>
              </a>
              @endcan
              @can('list budgetallocations')
              <a class="dropdown-item {{ activeMenu('portal.budget-allocations.index') }}" href="{{ route('portal.budget-allocations.index') }}">
                <span class="nav-link-title">Budget Allocations</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          @canany(['list banktransactions' , 'list bankaccounts'])
          <li class="nav-item dropdown {{ activeBankingMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Banking
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('view-any', 'BankAccount')
              <a class="dropdown-item {{ activeMenu('portal.bank-accounts.index') }}" href="{{ route('portal.bank-accounts.index') }}">
                <span class="nav-link-title">Bank Accounts</span>
              </a>
              @endcan

              @can('view-any', \App\Models\Banking\BankTransaction::class)
              <a class="dropdown-item {{ activeMenu('portal.bank-transactions.index') }}" href="{{ route('portal.bank-transactions.index') }}">
                <span class="nav-link-title">Bank Transactions</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          @canany(['list custodians', 'list fundtransactions', 'list fundaccounts'])
          <li class="nav-item dropdown {{ activeFundsMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Funds
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('view-any', \App\Models\Funds\Custodian::class)
              <a class="dropdown-item {{ activeMenu('portal.custodians.index') }}" href="{{ route('portal.custodians.index') }}">
                <span class="nav-link-title">Custodians</span>
              </a>
              @endcan

              @can('view-any', \App\Models\Funds\FundAccount::class)
              <a class="dropdown-item {{ activeMenu('portal.fund-accounts.index') }}" href="{{ route('portal.fund-accounts.index') }}">
                <span class="nav-link-title">Fund Accounts</span>
              </a>
              @endcan
              @can('view-any', \App\Models\Funds\FundTransaction::class)
              <a class="dropdown-item {{ activeMenu('portal.fund-transactions.index') }}" href="{{ route('portal.fund-transactions.index') }}">
                <span class="nav-link-title">Fund Transactions</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          {{-- deposits/withdrawals --}}
          @canany(['list rollingcashforecasts', 'list cashpositions'])
          <li class="nav-item dropdown {{ activeReportsMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Reports
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('view-any', \App\Policies\CashPositionPolicy::class)
              <a class="dropdown-item {{ activeMenu('portal.cash-positions.index') }}" href="{{ route('portal.cash-positions.index') }}">
                <span class="nav-link-title">Cash Position</span>
              </a>
              @endcan
              @can('view-any', \App\Policies\RollingCashPolicy::class)
              <a class="dropdown-item {{ activeMenu('portal.reports.rolling-forecast') }}" href="{{ route('portal.reports.rolling-forecast') }}">
                <span class="nav-link-title">Rolling Cash Forecast</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          {{-- <li class="nav-item dropdown {{ activeSettingsMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                <i class="ti ti-settings"></i> Settings
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item {{ activeMenu('portal.settings.dip-list') }}" href="{{ route('portal.settings.dip-list') }}">
                DIP
              </a>
            </div>
          </li> --}}
        </ul>
      </div>
    </div>
  </div>
</header>
