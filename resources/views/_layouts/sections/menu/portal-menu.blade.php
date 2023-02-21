<header class="navbar navbar-expand-md navbar-light d-print-none">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
      <a href="/">
        <img src="{{ asset('doi/assets/branding/fw-logo.png') }}" width="110" height="32" alt="Overflow" class="navbar-brand-image">
      </a>
    </h1>
    <div class="navbar-nav flex-row order-md-last">
      <a class="nav-link nav-link-expand px-0" title="Maximize">
        <i class="ti ti-maximize icon"></i>
      </a>
      <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
        <i class="ti ti-moon icon"></i>
      </a>
      <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
        <i class="ti ti-sun icon"></i>
      </a>
      <div class="nav-item dropdown d-md-flex me-3">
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
                <i class="ti ti-home"></i> Home
              </span>
            </a>
          </li>
          <li class="nav-item dropdown {{ activeInflowMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                <i class="ti ti-transfer-in"></i> Inflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item {{ activeMenu('portal.sales-orders.index') }}" href="{{ route('portal.sales-orders.index') }}">
                Job Orders
              </a>
              <a class="dropdown-item {{ activeMenu('portal.invoices.index') }}" href="{{ route('portal.invoices.index') }}">
                Invoices
              </a>
              <a class="dropdown-item {{ activeMenu('portal.acknowledgement-receipts.index') }}" href="{{ route('portal.acknowledgement-receipts.index') }}">
                Acknowledgement Receipts
              </a>
              <a class="dropdown-item {{ activeMenu('portal.other-inflows.index') }}" href="{{ route('portal.other-inflows.index') }}">
                Other Inflow
              </a>
            </div>
          </li>
          <li class="nav-item dropdown {{ activeOutflowMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                <i class="ti ti-transfer-out"></i> Outflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item {{ activeMenu('portal.payment-requests.index') }}" href="{{ route('portal.payment-requests.index') }}">
                Payment Requests
              </a>
              <a class="dropdown-item {{ activeMenu('portal.cash-advances.index') }}" href="{{ route('portal.cash-advances.index') }}">
                Cash Advances
              </a>
              <a class="dropdown-item {{ activeMenu('portal.project-cash-advances.index') }}" href="{{ route('portal.project-cash-advances.index') }}">
                Project Cash Advances
              </a>
              <a class="dropdown-item {{ activeMenu('portal.cash-vouchers.index') }}" href="{{ route('portal.cash-vouchers.index') }}">
                Cash Vouchers
              </a>
              <a class="dropdown-item {{ activeMenu('portal.check-vouchers.index') }}" href="{{ route('portal.check-vouchers.index') }}">
                Check Vouchers
              </a>
              <a class="dropdown-item {{ activeMenu('portal.petty-cash-vouchers.index') }}" href="{{ route('portal.petty-cash-vouchers.index') }}">
                Petty Cash Vouchers
              </a>
              <a class="dropdown-item {{ activeMenu('portal.budget-allocations.index') }}" href="{{ route('portal.budget-allocations.index') }}">
                Budget Allocations
              </a>
            </div>
          </li>
          <li class="nav-item dropdown {{ activeBankingMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                <i class="ti ti-building-bank"></i> Banking
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item {{ activeMenu('portal.bank-accounts.index') }}" href="{{ route('portal.bank-accounts.index') }}">
                Bank Accounts
              </a>
              <a class="dropdown-item {{ activeMenu('portal.bank-transactions.index') }}" href="{{ route('portal.bank-transactions.index') }}">
                Bank Transactions
              </a>
            </div>
          </li>
          {{-- deposits/withdrawals --}}
          <li class="nav-item dropdown {{ activeReportsMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                <i class="ti ti-report"></i> Reports
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item {{ activeMenu('portal.cash-positions.index') }}" href="{{ route('portal.cash-positions.index') }}">
                Cash Position
              </a>
              <a class="dropdown-item " href="">
                Rolling Forecast
              </a>
              <a class="dropdown-item" href="">
                Scenario Analysis
              </a>
            </div>
          </li>
          <li class="nav-item dropdown {{ activeSettingsMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                <i class="ti ti-settings"></i> Settings
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item {{ activeMenu('portal.settings.dip-list') }}" href="{{ route('portal.settings.dip-list') }}">
                DIP
              </a>
              {{-- <a class="dropdown-item {{ activeMenu('portal.reports.calf') }}" href="{{ route('portal.reports.calf') }}">
                Rolling Forecast
              </a> --}}
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</header>