
<header class="navbar navbar-expand-md fixed-top navbar-light d-print-none">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
      <a href="/">
        <img src="<?php echo e(asset('doi/assets/branding/maxima.png')); ?>" height="30" alt="<?php echo e(env('APP_NAME')); ?>">
      </a>
    </h1>
    <div class="navbar-nav flex-row order-md-last">
      
      <a href="<?php echo e(url("/docs/1.0/welcome")); ?>" target="_blank" class="nav-link px-0" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Documentation Guide">
        <i class="ti ti-vocabulary icon" style="cursor:pointer"></i>
      </a>
      <a class="nav-link nav-link-expand px-0" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Maximize Screen">
        <i class="ti ti-maximize icon" style="cursor:pointer"></i>
      </a>
      
       <div class="nav-item dropdown d-md-flex">
        <?php echo $__env->make('_layouts.sections.menu.menu-items.user-notifications', 
        [
          'notifications' => auser()->notifications->filter(function ($notification){
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
          }),
          'unread_notifications' => auser()->unreadNotifications->filter(function ($notification){
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
          })
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="nav-item dropdown">
        <?php echo $__env->make('_layouts.sections.menu.menu-items.org-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="nav-item dropdown">
        <?php echo $__env->make('_layouts.sections.menu.menu-items.user-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
    <div class="collapse navbar-collapse" id="navbar-menu">
      <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
        <ul class="navbar-nav">
          <li class="nav-item <?php echo e(activeMenu('portal.home')); ?>">
            <a class="nav-link" href="<?php echo e(route('portal.home')); ?>">
              <span class="nav-link-title">
                Home
              </span>
            </a>
          </li>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['list sales-orders', 'list invoices','list acknowledgment-receipts','list other-inflows'])): ?>
          <li class="nav-item dropdown <?php echo e(activeInflowMenu()); ?>">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Inflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list sales-orders')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.sales-orders.index')); ?>" href="<?php echo e(route('portal.sales-orders.index')); ?>">
                <span class="nav-link-title">Sales Orders</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list job-orders')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.job-orders.index')); ?>" href="<?php echo e(route('portal.job-orders.index')); ?>">
                <span class="nav-link-title">Job Orders</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list sales-invoices')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.sales-invoices.index')); ?>" href="<?php echo e(route('portal.sales-invoices.index')); ?>">
                <span class="nav-link-title">Sales Invoices</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list service-invoices')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.service-invoices.index')); ?>" href="<?php echo e(route('portal.service-invoices.index')); ?>">
                <span class="nav-link-title">Service Invoices</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list progress-billing-invoices')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.progress-billing-invoices.index')); ?>" href="<?php echo e(route('portal.progress-billing-invoices.index')); ?>">
                <span class="nav-link-title">Progress Billing Invoices</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list acknowledgment-receipts')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.acknowledgement-receipts.index')); ?>" href="<?php echo e(route('portal.acknowledgement-receipts.index')); ?>">
                <span class="nav-link-title">Acknowledgement Receipts</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list other-inflows')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.other-inflows.index')); ?>" href="<?php echo e(route('portal.other-inflows.index')); ?>">
                <span class="nav-link-title">Other Inflows</span>
              </a>
              <?php endif; ?>
            </div>
          </li>
          <?php endif; ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['list payment-requests', 'list cash-advances','list project-cash-advances','list cash-vouchers','list check-vouchers','list petty-cash-vouchers','list telex-vouchers','list budget-allocations'])): ?>
          <li class="nav-item dropdown <?php echo e(activeOutflowMenu()); ?>">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Outflows
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list payment-requests')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.payment-requests.index')); ?>" href="<?php echo e(route('portal.payment-requests.index')); ?>">
                <span class="nav-link-title">Payment Requests</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list cash-advances')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.cash-advances.index')); ?>" href="<?php echo e(route('portal.cash-advances.index')); ?>">
                <span class="nav-link-title">Cash Advances</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list project-cash-advances')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.project-cash-advances.index')); ?>" href="<?php echo e(route('portal.project-cash-advances.index')); ?>">
                <span class="nav-link-title">Project Cash Advances</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list cash-vouchers')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.cash-vouchers.index')); ?>" href="<?php echo e(route('portal.cash-vouchers.index')); ?>">
                <span class="nav-link-title">Cash Vouchers</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list check-vouchers')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.check-vouchers.index')); ?>" href="<?php echo e(route('portal.check-vouchers.index')); ?>">
                <span class="nav-link-title">Check Vouchers</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list petty-cash-vouchers')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.petty-cash-vouchers.index')); ?>" href="<?php echo e(route('portal.petty-cash-vouchers.index')); ?>">
                <span class="nav-link-title">Petty Cash Vouchers</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list telex-vouchers')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.telex-vouchers.index')); ?>" href="<?php echo e(route('portal.telex-vouchers.index')); ?>">
                <span class="nav-link-title">Telex Vouchers</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list budget-allocations')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.budget-allocations.index')); ?>" href="<?php echo e(route('portal.budget-allocations.index')); ?>">
                <span class="nav-link-title">Budget Allocations</span>
              </a>
              <?php endif; ?>
            </div>
          </li>
          <?php endif; ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['list bank-transactions' , 'list bank-accounts'])): ?>
          <li class="nav-item dropdown <?php echo e(activeBankingMenu()); ?>">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Banking
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list bank-accounts')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.bank-accounts.index')); ?>" href="<?php echo e(route('portal.bank-accounts.index')); ?>">
                <span class="nav-link-title">Bank Accounts</span>
              </a>
              <?php endif; ?>

              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list bank-transactions')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.bank-transactions.index')); ?>" href="<?php echo e(route('portal.bank-transactions.index')); ?>">
                <span class="nav-link-title">Bank Transactions</span>
              </a>
              <?php endif; ?>
            </div>
          </li>
          <?php endif; ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['list custodians', 'list fund-transactions', 'list fund-accounts'])): ?>
          <li class="nav-item dropdown <?php echo e(activeFundsMenu()); ?>">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Funds
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list custodians')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.custodians.index')); ?>" href="<?php echo e(route('portal.custodians.index')); ?>">
                <span class="nav-link-title">Custodians</span>
              </a>
              <?php endif; ?>

              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list fund-accounts')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.fund-accounts.index')); ?>" href="<?php echo e(route('portal.fund-accounts.index')); ?>">
                <span class="nav-link-title">Fund Accounts</span>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list fund-transactions')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.fund-transactions.index')); ?>" href="<?php echo e(route('portal.fund-transactions.index')); ?>">
                <span class="nav-link-title">Fund Transactions</span>
              </a>
              <?php endif; ?>
            </div>
          </li>
          <?php endif; ?>
          
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['list rolling-cash-forecasts', 'list cash-positions'])): ?>
          <li class="nav-item dropdown <?php echo e(activeReportsMenu()); ?>">
            <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              <span class="nav-link-title">
                Reports
              </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
              <a class="dropdown-item <?php echo e(activeMenu('portal.aging-reports.index')); ?>" href="<?php echo e(route('portal.aging-reports.index')); ?>">
                <span class="nav-link-title">Aging Report</span>
              </a>
              <a class="dropdown-item <?php echo e(activeMenu('portal.arc-reports.index')); ?>" href="<?php echo e(route('portal.arc-reports.index')); ?>">
                <span class="nav-link-title">ARC Report</span>
              </a>
              <a class="dropdown-item <?php echo e(activeMenu('portal.cashflow-summary')); ?>" href="<?php echo e(route('portal.cashflow-summary')); ?>">
                <span class="nav-link-title">Cash Flow Summary</span>
              </a>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list cash-positions')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.cash-positions.index')); ?>" href="<?php echo e(route('portal.cash-positions.index')); ?>">
                <span class="nav-link-title">Cash Position</span>
              </a>
              <?php endif; ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.overpayments.customer')); ?>" href="<?php echo e(route('portal.overpayments.index')); ?>">
                <span class="nav-link-title">Overpayments</span>
              </a>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list rolling-cash-forecasts')): ?>
              <a class="dropdown-item <?php echo e(activeMenu('portal.reports.rolling-forecast')); ?>" href="<?php echo e(route('portal.reports.rolling-forecast')); ?>">
                <span class="nav-link-title">Rolling Cash Forecast</span>
              </a>
              <?php endif; ?>
            </div>
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</header>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/portal-menu.blade.php ENDPATH**/ ?>