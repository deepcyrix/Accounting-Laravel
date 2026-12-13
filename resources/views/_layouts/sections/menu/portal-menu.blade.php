<header class="navbar navbar-expand-md fixed-top navbar-light d-print-none">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
      <a href="/">
        <img src="{{ asset(env('FILE_BRANDING_PATH') . 'horizontal_branding.png') }}" height="30" alt="{{ env('APP_NAME') }}">
      </a>
    </h1>
    <div class="navbar-nav flex-row order-md-last">
      @php
        $larecipe_version = config('larecipe.versions.default');
      @endphp
      <a href="{{ url("/docs/{$larecipe_version}/welcome") }}" target="_blank" class="nav-link px-0" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Documentation Guide">
        <i class="ti ti-vocabulary icon" style="cursor:pointer"></i>
      </a>
      <a class="nav-link nav-link-expand px-0" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Maximize Screen">
        <i class="ti ti-maximize icon" style="cursor:pointer"></i>
      </a>
      <div class="nav-item dropdown d-md-flex">
        <livewire:notification.user-notif />
      </div>
      <div class="nav-item dropdown">
        @include('_layouts.sections.menu.menu-items.org-dropdown')
      </div>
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
          @canany([
            'list sales-orders',
            'list sales-invoices',
            'list service-invoices',
            'list progress-billing-invoices',
            'list acknowledgment-receipts',
            'list other-inflows'
          ])
          <li class="nav-item dropdown {{ activeInflowMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Inflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('list sales-orders')
              <a class="dropdown-item {{ activeMenu('portal.sales-orders.index') }}" href="{{ route('portal.sales-orders.index') }}">
                <span class="nav-link-title">Sales Orders</span>
              </a>
              @endcan
              @can('list job-orders')
              <a class="dropdown-item {{ activeMenu('portal.job-orders.index') }}" href="{{ route('portal.job-orders.index') }}">
                <span class="nav-link-title">Job Orders</span>
              </a>
              @endcan
              @can('list sales-invoices')
              <a class="dropdown-item {{ activeMenu('portal.sales-invoices.index') }}" href="{{ route('portal.sales-invoices.index') }}">
                <span class="nav-link-title">Sales Invoices</span>
              </a>
              @endcan
              @can('list service-invoices')
              <a class="dropdown-item {{ activeMenu('portal.service-invoices.index') }}" href="{{ route('portal.service-invoices.index') }}">
                <span class="nav-link-title">Service Billing</span>
              </a>
              @endcan
              @can('list progress-billing-invoices')
              <a class="dropdown-item {{ activeMenu('portal.progress-billing-invoices.index') }}" href="{{ route('portal.progress-billing-invoices.index') }}">
                <span class="nav-link-title">Progress Billing Invoices</span>
              </a>
              @endcan
              @can('list acknowledgment-receipts')
              <a class="dropdown-item {{ activeMenu('portal.acknowledgement-receipts.index') }}" href="{{ route('portal.acknowledgement-receipts.index') }}">
                <span class="nav-link-title">Acknowledgement Receipts</span>
              </a>
              @endcan
              @can('list other-inflows')
              <a class="dropdown-item {{ activeMenu('portal.other-inflows.index') }}" href="{{ route('portal.other-inflows.index') }}">
                <span class="nav-link-title">Other Inflows</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          @canany(['list payment-requests', 'list cash-advances','list project-cash-advances','list cash-vouchers','list check-vouchers','list petty-cash-vouchers','list telex-vouchers','list budget-allocations'])
          <li class="nav-item dropdown {{ activeOutflowMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Outflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('list payment-requests')
              <a class="dropdown-item {{ activeMenu('portal.payment-requests.index') }}" href="{{ route('portal.payment-requests.index') }}">
                <span class="nav-link-title">Payment Requests</span>
              </a>
              @endcan
              @can('list cash-advances')
              <a class="dropdown-item {{ activeMenu('portal.cash-advances.index') }}" href="{{ route('portal.cash-advances.index') }}">
                <span class="nav-link-title">Cash Advances</span>
              </a>
              @endcan
              @can('list project-cash-advances')
              <a class="dropdown-item {{ activeMenu('portal.project-cash-advances.index') }}" href="{{ route('portal.project-cash-advances.index') }}">
                <span class="nav-link-title">Project Cash Advances</span>
              </a>
              @endcan
              @can('list cash-vouchers')
              <a class="dropdown-item {{ activeMenu('portal.cash-vouchers.index') }}" href="{{ route('portal.cash-vouchers.index') }}">
                <span class="nav-link-title">Cash Vouchers</span>
              </a>
              @endcan
              @can('list check-vouchers')
              <a class="dropdown-item {{ activeMenu('portal.check-vouchers.index') }}" href="{{ route('portal.check-vouchers.index') }}">
                <span class="nav-link-title">Check Vouchers</span>
              </a>
              @endcan
              @can('list petty-cash-vouchers')
              <a class="dropdown-item {{ activeMenu('portal.petty-cash-vouchers.index') }}" href="{{ route('portal.petty-cash-vouchers.index') }}">
                <span class="nav-link-title">Petty Cash Vouchers</span>
              </a>
              @endcan
              @can('list telex-vouchers')
              <a class="dropdown-item {{ activeMenu('portal.telex-vouchers.index') }}" href="{{ route('portal.telex-vouchers.index') }}">
                <span class="nav-link-title">Telex Vouchers</span>
              </a>
              @endcan
              @can('list vouchers')
              <a class="dropdown-item {{ activeMenu('portal.vouchers.index') }}" href="{{ route('portal.vouchers.index') }}">
                <span class="nav-link-title">Disbursement Vouchers</span>
              </a>
              @endcan
              @can('list budget-allocations')
              <a class="dropdown-item {{ activeMenu('portal.budget-allocations.index') }}" href="{{ route('portal.budget-allocations.index') }}">
                <span class="nav-link-title">Budget Allocations</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          @canany(['list bank-transactions' , 'list bank-accounts'])
          <li class="nav-item dropdown {{ activeBankingMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Banking
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('list bank-accounts')
              <a class="dropdown-item {{ activeMenu('portal.bank-accounts.index') }}" href="{{ route('portal.bank-accounts.index') }}">
                <span class="nav-link-title">Bank Accounts</span>
              </a>
              @endcan
              @can('list bank-transactions')
              <a class="dropdown-item {{ activeMenu('portal.bank-transactions.index') }}" href="{{ route('portal.bank-transactions.index') }}">
                <span class="nav-link-title">Bank Transactions</span>
              </a>
              @endcan
              @can('list bank-transactions')
              <a class="dropdown-item {{ activeMenu('portal.bank-recons.index') }}" href="{{ route('portal.bank-recons.index') }}">
                <span class="nav-link-title">Bank Recons</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          @canany(['list custodians', 'list fund-transactions', 'list fund-accounts'])
          <li class="nav-item dropdown {{ activeFundsMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Funds
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              @can('list custodians')
              <a class="dropdown-item {{ activeMenu('portal.custodians.index') }}" href="{{ route('portal.custodians.index') }}">
                <span class="nav-link-title">Custodians</span>
              </a>
              @endcan
              @can('list fund-accounts')
              <a class="dropdown-item {{ activeMenu('portal.fund-accounts.index') }}" href="{{ route('portal.fund-accounts.index') }}">
                <span class="nav-link-title">Fund Accounts</span>
              </a>
              @endcan
              @can('list fund-transactions')
              <a class="dropdown-item {{ activeMenu('portal.fund-transactions.index') }}" href="{{ route('portal.fund-transactions.index') }}">
                <span class="nav-link-title">Fund Transactions</span>
              </a>
              @endcan
            </div>
          </li>
          @endcanany
          @canany([
            'list aging-reports',
            'list accounts-payable-aging-reports',
            'list arc-reports',
            'list cash-flow-summaries',
            'list overpayments',
            'list rolling-cash-forecasts',
            'list cash-positions',
            'list collection-summaries',
            'list payment-listings',
            'list cwt-summaries',
          ])
          <li class="nav-item dropdown {{ activeReportsMenu() }}">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Reports
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <div class="dropdown-menu-columns">
                @canany([
                  'list aging-reports',
                  'list arc-reports',
                  'list collection-summaries',
                  'list overpayments',
                  'list sales-summaries'
                ])
                  <div class="dropdown-menu-column">
                    <div class="topnavheader">
                      Inflows
                    </div>
                    @can('list aging-reports')
                      <a class="dropdown-item {{ activeMenu('portal.aging-reports.index') }}" href="{{ route('portal.aging-reports.index') }}">
                        <span class="nav-link-title">AR Aging Report</span>
                      </a>
                    @endcan
                    @can('list arc-reports')
                      <a class="dropdown-item {{ activeMenu('portal.arc-reports.index') }}" href="{{ route('portal.arc-reports.index') }}">
                        <span class="nav-link-title">ARC Report</span>
                      </a>
                    @endcan
                    @can('list collection-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.collection-summaries.index') }}" href="{{ route('portal.collection-summaries.index') }}">
                        <span class="nav-link-title">Collection Summary</span>
                      </a>
                    @endcan
                    @can('list sales-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.sales-summaries.index') }}" href="{{ route('portal.sales-summaries.index') }}">
                        <span class="nav-link-title">Sales Summary Report</span>
                      </a>
                    @endcan
                    @can('list sales-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.sales-purchase-summaries.sls') }}" href="{{ route('portal.sales-purchase-summaries.sls') }}">
                        <span class="nav-link-title">Summary of Sales (SLS)</span>
                      </a>
                    @endcan
                    @can('list sales-recons')
                      <a class="dropdown-item {{ activeMenu('portal.sales-recons.index') }}" href="{{ route('portal.sales-recons.index') }}">
                        <span class="nav-link-title">Sales Recon Report</span>
                      </a>
                    @endcan
                    @can('list sales-details')
                      <a class="dropdown-item {{ activeMenu('portal.sales-details.index') }}" href="{{ route('portal.sales-details.index') }}">
                        <span class="nav-link-title">Sales Detail Report</span>
                      </a>
                    @endcan
                  </div>
                @endcanany
                @canany([
                  'list accounts-payable-aging-reports',
                  'list payment-listings',
                  'list expense-summaries',
                ])
                  <div class="dropdown-menu-column">
                    <div class="topnavheader">
                      Outflows
                    </div>
                    @can('list accounts-payable-aging-reports')
                      <a class="dropdown-item {{ activeMenu('portal.accounts-payable-aging-reports.index') }}" href="{{ route('portal.accounts-payable-aging-reports.index') }}">
                        <span class="nav-link-title">AP Aging Report</span>
                      </a>
                    @endcan
                    @can('list payment-listings')
                      <a class="dropdown-item {{ activeMenu('portal.payment-listings.index') }}" href="{{ route('portal.payment-listings.index') }}">
                        <span class="nav-link-title">Payment Listing Report</span>
                      </a>
                    @endcan
                    @can('list payment-listings')
                      <a class="dropdown-item {{ activeMenu('portal.sales-purchase-summaries.slp') }}" href="{{ route('portal.sales-purchase-summaries.slp') }}">
                        <span class="nav-link-title">Summary of Purchases (SLP)</span>
                      </a>
                    @endcan
                    @can('list expense-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.expense-summaries.index') }}" href="{{ route('portal.expense-summaries.index') }}">
                        <span class="nav-link-title">Expense Summary Report</span>
                      </a>
                    @endcan
                  </div>
                @endcanany
                @canany([
                  'list cash-flow-summaries',
                  'list cash-positions',
                  'list rolling-cash-forecasts',
                  'list cwt-summaries',
                ])
                  <div class="dropdown-menu-column">
                    <div class="topnavheader">
                      Cash Flow
                    </div>
                    @can('list cash-flow-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.cashflow.summary') }}" href="{{ route('portal.cashflow.summary') }}">
                        <span class="nav-link-title">Cash Flow Summary</span>
                      </a>
                    @endcan
                    @can('list cash-positions')
                      <a class="dropdown-item {{ activeMenu('portal.cash-positions.index') }}" href="{{ route('portal.cash-positions.index') }}">
                        <span class="nav-link-title">Cash Position</span>
                      </a>
                    @endcan
                    @can('list rolling-cash-forecasts')
                      <a class="dropdown-item {{ activeMenu('portal.rolling-cashflow.forecast') }}" href="{{ route('portal.rolling-cashflow.forecast') }}">
                        <span class="nav-link-title">Rolling Cashflow Forecast</span>
                      </a>
                    @endcan
                    @can('list scenario-analyses')
                      <a class="dropdown-item {{ activeMenu('portal.scenario-analysis.index') }}" href="{{ route('portal.scenario-analysis.index') }}">
                        <span class="nav-link-title">Scenario Analysis Report</span>
                      </a>
                    @endcan
                    @can('list cwt-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.cwt-summaries.index') }}" href="{{ route('portal.cwt-summaries.index') }}">
                        <span class="nav-link-title">CWT 2307 Summary</span>
                      </a>
                    @endcan
                  </div>
                @endcanany
                @canany([
                  'list trial-balances',
                  'list general-ledger-summaries',
                  'list sales-journals',
                  'list cash-receipts-journals',
                  'list purchase-journals',
                  'list cash-disbursements-journals',
                  'list manual-journals',
                ])
                  <div class="dropdown-menu-column">
                    <div class="topnavheader">
                      Accounting
                    </div>
                    @can('list trial-balances')
                      <a class="dropdown-item {{ activeMenu('portal.trial-balances.index') }}" href="{{ route('portal.trial-balances.index') }}">
                        <span class="nav-link-title">Trial Balance</span>
                      </a>
                    @endcan
                    @can('list general-ledger-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.general-ledger-summaries.index') }}" href="{{ route('portal.general-ledger-summaries.index') }}">
                        <span class="nav-link-title">General Ledger Summary</span>
                      </a>
                    @endcan
                    <a class="dropdown-item {{ activeMenu('portal.general-ledger-details.index') }}" href="{{ route('portal.general-ledger-details.index') }}">
                      <span class="nav-link-title">General Ledger Detail</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.journal-entry-summaries.index') }}" href="{{ route('portal.journal-entry-summaries.index') }}">
                      <span class="nav-link-title">Journal Entry Summary List</span>
                    </a>
                    @can('list sales-journals')
                      <a class="dropdown-item {{ activeMenu('portal.journal-reports.sales') }}" href="{{ route('portal.journal-reports.sales') }}">
                        <span class="nav-link-title">Sales Journal</span>
                      </a>
                    @endcan
                    @can('list cash-receipt-journals')
                      <a class="dropdown-item {{ activeMenu('portal.journal-reports.cash-receipts') }}" href="{{ route('portal.journal-reports.cash-receipts') }}">
                        <span class="nav-link-title">Cash Receipts Journal</span>
                      </a>
                    @endcan
                    @can('list purchase-journals')
                      <a class="dropdown-item {{ activeMenu('portal.journal-reports.purchases') }}" href="{{ route('portal.journal-reports.purchases') }}">
                        <span class="nav-link-title">Purchase Journal</span>
                      </a>
                    @endcan
                    @can('list cash-disbursement-journals')
                      <a class="dropdown-item {{ activeMenu('portal.journal-reports.cash-disbursements') }}" href="{{ route('portal.journal-reports.cash-disbursements') }}">
                        <span class="nav-link-title">Cash Disbursement Journal</span>
                      </a>
                    @endcan
                    @can('list manual-journals')
                      <a class="dropdown-item {{ activeMenu('portal.journal-reports.manual') }}" href="{{ route('portal.journal-reports.manual') }}">
                        <span class="nav-link-title">Manual Journal</span>
                      </a>
                    @endcan
                  </div>
                @endcanany
                @if (
                  auser()->email == 'p.esquivel@deepofficegroup.com' ||
                  auser()->type == 'backoffice' ||
                  auser()->email == 'esqprc@gmail.com'
                )
                  <div class="dropdown-menu-column">
                    <div class="topnavheader">
                      Reports
                    </div>
                    <a class="dropdown-item {{ activeMenu('portal.financial-report') }}" href="{{ route('portal.financial-report') }}">
                      <span class="nav-link-title">Financial Reports</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.tax-report') }}" href="{{ route('portal.tax-report') }}">
                      <span class="nav-link-title">Tax Reports</span>
                    </a>
                    @can('list general-ledger-summaries')
                      <a class="dropdown-item {{ activeMenu('portal.management-report') }}" href="{{ route('portal.management-report') }}">
                        <span class="nav-link-title">Management Reports</span>
                      </a>
                    @endcan
                    <a class="dropdown-item {{ activeMenu('portal.reconciliation-report') }}" href="{{ route('portal.reconciliation-report') }}">
                      <span class="nav-link-title">Reconciliation Reports</span>
                    </a>
                  </div>
                @endif
              </div>
            </div>
          </li>
          @endcanany
          @can("list bir-form-2307s")
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                BIR Forms
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item {{ activeMenu('portal.bir-forms.form-2307') }}" href="{{ route('portal.bir-forms.form-2307') }}">
                <span class="nav-link-title">Form 2307</span>
              </a>
            </div>
          </li>
          @endcan
          @if(auth()->user()->type === 'backoffice')
            <li class="nav-item dropdown {{ activeBackofficeMenu() }}">
              <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
                <span class="nav-link-title">
                  Backoffice
                </span>
              </a>
              <div class="dropdown-menu" data-bs-popper="static">
                <div class="dropdown-menu-columns">
                  {{-- Inflows Column --}}
                  <div class="dropdown-menu-column">
                    <div class="topnavheader">
                      Inflows
                    </div>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.sales-orders.index') }}" href="{{ route('portal.backoffice.sales-orders.index') }}">
                      <span class="nav-link-title">Sales Orders</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.job-orders.index') }}" href="{{ route('portal.backoffice.job-orders.index') }}">
                      <span class="nav-link-title">Job Orders</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.sales-invoices.index') }}" href="{{ route('portal.backoffice.sales-invoices.index') }}">
                      <span class="nav-link-title">Sales Invoices</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.service-invoices.index') }}" href="{{ route('portal.backoffice.service-invoices.index') }}">
                      <span class="nav-link-title">Service Billing</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.progress-billing-invoices.index') }}" href="{{ route('portal.backoffice.progress-billing-invoices.index') }}">
                      <span class="nav-link-title">Progress Billing Invoices</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.acknowledgement-receipts.index') }}" href="{{ route('portal.backoffice.acknowledgement-receipts.index') }}">
                      <span class="nav-link-title">Acknowledgement Receipts</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.other-inflows.index') }}" href="{{ route('portal.backoffice.other-inflows.index') }}">
                      <span class="nav-link-title">Other Inflows</span>
                    </a>
                  </div>
                  {{-- Outflows Column --}}
                  <div class="dropdown-menu-column">
                    <div class="topnavheader">
                      Outflows
                    </div>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.payment-requests.index') }}" href="{{ route('portal.backoffice.payment-requests.index') }}">
                      <span class="nav-link-title">Payment Requests</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.cash-advances.index') }}" href="{{ route('portal.backoffice.cash-advances.index') }}">
                      <span class="nav-link-title">Cash Advances</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.project-cash-advances.index') }}" href="{{ route('portal.backoffice.project-cash-advances.index') }}">
                      <span class="nav-link-title">Project Cash Advances</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.cash-vouchers.index') }}" href="{{ route('portal.backoffice.cash-vouchers.index') }}">
                      <span class="nav-link-title">Cash Vouchers</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.check-vouchers.index') }}" href="{{ route('portal.backoffice.check-vouchers.index') }}">
                      <span class="nav-link-title">Check Vouchers</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.petty-cash-vouchers.index') }}" href="{{ route('portal.backoffice.petty-cash-vouchers.index') }}">
                      <span class="nav-link-title">Petty Cash Vouchers</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.telex-vouchers.index') }}" href="{{ route('portal.backoffice.telex-vouchers.index') }}">
                      <span class="nav-link-title">Telex Vouchers</span>
                    </a>
                    <a class="dropdown-item {{ activeMenu('portal.backoffice.vouchers.index') }}" href="{{ route('portal.backoffice.vouchers.index') }}">
                      <span class="nav-link-title">Disbursement Vouchers</span>
                    </a>
                  </div>
                </div>
              </div>
            </li>
          @endif
        </ul>
      </div>
    </div>
  </div>
</header>
