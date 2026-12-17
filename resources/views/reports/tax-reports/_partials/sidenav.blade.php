@php
    $currentReport = $activeReport ?? request()->query('report', '');
    $currentRoute = request()->route() ? request()->route()->getName() : '';

    $isActive = function (string $reportKey, ?string $routeName = null) use ($currentReport, $currentRoute) {
        if ($currentReport !== '') {
            return $currentReport === $reportKey;
        }

        return $routeName !== null && $currentRoute === $routeName;
    };

    $linkClass = function (bool $active) {
        return 'tax-sidenav-link list-group-item list-group-item-action d-flex align-items-center'.($active ? ' active' : '');
    };
@endphp

<style>
    .tax-sidenav {
        border: 1px solid #e9ecef;
        box-shadow: none;
    }
    .tax-sidenav .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e9ecef;
        padding: 0.6rem 0.85rem;
    }
    .tax-sidenav .card-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin: 0;
        color: #1f2937;
    }
    .tax-sidenav-group + .tax-sidenav-group {
        border-top: 1px solid #eef1f4;
    }
    .tax-sidenav-group {
        padding: 0.45rem 0;
    }
    .tax-sidenav-group-label {
        padding: 0 0.85rem 0.3rem 0.85rem;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #6c757d;
    }
    .tax-sidenav .list-group-item {
        border: 0;
        border-radius: 0;
        padding: 0.35rem 0.85rem 0.35rem 1rem;
        font-size: 0.82rem;
        color: #495057;
        background: transparent;
    }
    .tax-sidenav .list-group-item:hover {
        background: #f8f9fa;
        color: #1f2937;
    }
    .tax-sidenav .list-group-item.active {
        background: #eef4fb;
        color: #1f4b7a;
        font-weight: 600;
        box-shadow: inset 3px 0 0 #4a6fa5;
    }
    .tax-sidenav .list-group-item .ti {
        font-size: 0.95rem;
        margin-right: 0.55rem;
        color: #6c757d;
        flex-shrink: 0;
    }
    .tax-sidenav .list-group-item.active .ti {
        color: #4a6fa5;
    }
</style>

<div class="card tax-sidenav" style="position: sticky; top: 1rem;">
    <div class="card-header">
        <h3 class="card-title">Tax Reports</h3>
    </div>
    <div class="card-body p-0">
        <div class="tax-sidenav-group">
            <div class="tax-sidenav-group-label">BIR Form 2550-Q</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('portal.tax-reports.form-2550q') }}" class="{{ $linkClass($isActive('form-2550q', 'portal.tax-reports.form-2550q')) }}">
                    <i class="ti ti-file-text"></i><span>2550-Q</span>
                </a>
                @can('view-any', \App\Policies\SalesSummaryReportPolicy::class)
                    <a href="{{ route('portal.tax-reports.summary-of-sales') }}" class="{{ $linkClass($isActive('summary-of-sales', 'portal.tax-reports.summary-of-sales')) }}">
                        <i class="ti ti-list-details"></i><span>Summary of Sales (SLS)</span>
                    </a>
                @endcan
                @can('view-any', \App\Policies\PaymentListingReportPolicy::class)
                    <a href="{{ route('portal.tax-reports.summary-of-purchases') }}" class="{{ $linkClass($isActive('summary-of-purchases', 'portal.tax-reports.summary-of-purchases')) }}">
                        <i class="ti ti-list-details"></i><span>Summary of Purchases (SLP)</span>
                    </a>
                @endcan
            </div>
        </div>

        <div class="tax-sidenav-group">
            <div class="tax-sidenav-group-label">BIR Form 1702</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('portal.tax-reports.form-1702q') }}" class="{{ $linkClass($isActive('form-1702q', 'portal.tax-reports.form-1702q')) }}">
                    <i class="ti ti-file-text"></i><span>1702-Q</span>
                </a>
                <a href="{{ route('portal.tax-reports.form-1702rt') }}" class="{{ $linkClass($isActive('form-1702rt', 'portal.tax-reports.form-1702rt')) }}">
                    <i class="ti ti-file-text"></i><span>1702-RT</span>
                </a>
                <a href="{{ route('portal.tax-reports.summary-alphalist-of-withholding-taxes') }}" class="{{ $linkClass($isActive('summary-alphalist-of-withholding-taxes', 'portal.tax-reports.summary-alphalist-of-withholding-taxes')) }}">
                    <i class="ti ti-list-details"></i><span>Summary Alphalist of Withholding Taxes (SAWT)</span>
                </a>
            </div>
        </div>

        <div class="tax-sidenav-group">
            <div class="tax-sidenav-group-label">BIR Form 1601-EQ</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('portal.tax-reports.form-1601eq') }}" class="{{ $linkClass($isActive('form-1601eq', 'portal.tax-reports.form-1601eq')) }}">
                    <i class="ti ti-file-text"></i><span>1601-EQ</span>
                </a>
                @if (Route::has('portal.tax-reports.quarterly-alphalist-of-payees'))
                    <a href="{{ route('portal.tax-reports.quarterly-alphalist-of-payees') }}" class="{{ $linkClass($isActive('quarterly-alphalist-of-payees', 'portal.tax-reports.quarterly-alphalist-of-payees')) }}">
                        <i class="ti ti-list-details"></i><span>Quarterly Alphalist of Payees (QAP)</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
