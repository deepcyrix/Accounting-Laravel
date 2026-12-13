@extends('_layouts.'.userside())

@section('title', 'Management Report')

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
    <a
        class="btn btn-outline-primary"
        data-bs-toggle="offcanvas"
        href="#management-report-filters"
        role="button"
        aria-controls="management-report-filters"
    >
        <i class="ti ti-filter icon me-1"></i>
        Filters
        @if (count($selectedCategories))
            <span class="badge bg-primary ms-1">{{ count($selectedCategories) }}</span>
        @endif
    </a>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h2 mb-1">Management Report</h1>
            <div class="text-muted">{{ $organization->name }}</div>
        </div>
        <div class="text-muted small">
            {{ $startDate->format('M j, Y') }} – {{ $endDate->format('M j, Y') }}
            <span class="mx-1">·</span>
            Posted entries only
        </div>
    </div>

    @if ($report['unclassifiedAccounts']->isNotEmpty())
        <div class="alert alert-warning" role="alert">
            Some chart-of-account roots are not recognized as Asset, Liability, Equity, Sales/Revenue, or Expenses.
            Those accounts are excluded from the statements and balance check.
        </div>
    @endif

    <ul class="nav nav-tabs-primary tabs-line mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" href="#management-overview" data-bs-toggle="tab" role="tab" aria-selected="true">
                Overview
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" href="#management-profit-loss" data-bs-toggle="tab" role="tab" aria-selected="false">
                Profit and Loss
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" href="#management-balance-sheet" data-bs-toggle="tab" role="tab" aria-selected="false">
                Balance Sheet
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <section class="tab-pane active show" id="management-overview" role="tabpanel">
            <div class="row row-deck row-cards mb-3">
                @foreach ([
                    ['label' => 'Revenue', 'amount' => $report['totalRevenue']],
                    ['label' => 'Expenses', 'amount' => $report['totalExpenses']],
                    ['label' => 'Net Profit / (Loss)', 'amount' => $report['netIncome']],
                    ['label' => 'Total Assets', 'amount' => $report['totalAssets']],
                ] as $summary)
                    <div class="col-sm-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="subheader">{{ $summary['label'] }}</div>
                                <div class="h2 mb-0">{{ number_format($summary['amount'], 2) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Financial Position</h2>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <tbody>
                            <tr>
                                <td>Total Assets</td>
                                <td class="text-end">{{ number_format($report['totalAssets'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Total Liabilities</td>
                                <td class="text-end">{{ number_format($report['totalLiabilities'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Total Equity Including Current-Year Profit / (Loss)</td>
                                <td class="text-end">{{ number_format($report['totalEquity'], 2) }}</td>
                            </tr>
                            <tr class="{{ $report['isBalanced'] ? 'table-success' : 'table-danger' }} fw-bold">
                                <td>{{ $report['isBalanced'] ? 'Balance Sheet balances' : 'Balance Sheet difference' }}</td>
                                <td class="text-end">{{ number_format($report['balanceDifference'], 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="tab-pane" id="management-profit-loss" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Profit and Loss</h2>
                    <div class="card-subtitle">
                        {{ $startDate->format('M j, Y') }} – {{ $endDate->format('M j, Y') }}
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <tbody>
                            <tr class="table-light">
                                <th colspan="2">Revenue</th>
                                <th class="text-end">Amount</th>
                            </tr>
                            @forelse ($report['incomeStatement']['revenue'] as $account)
                                <tr>
                                    <td class="text-muted">{{ $account['code'] }}</td>
                                    <td>{{ $account['name'] }}</td>
                                    <td class="text-end">{{ number_format($account['amount'], 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">No revenue posted for this period.</td></tr>
                            @endforelse
                            <tr class="fw-bold">
                                <td colspan="2">Total Revenue</td>
                                <td class="text-end">{{ number_format($report['totalRevenue'], 2) }}</td>
                            </tr>
                            <tr class="table-light">
                                <th colspan="2">Expenses</th>
                                <th class="text-end">Amount</th>
                            </tr>
                            @forelse ($report['incomeStatement']['expenses'] as $account)
                                <tr>
                                    <td class="text-muted">{{ $account['code'] }}</td>
                                    <td>{{ $account['name'] }}</td>
                                    <td class="text-end">{{ number_format($account['amount'], 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">No expenses posted for this period.</td></tr>
                            @endforelse
                            <tr class="fw-bold">
                                <td colspan="2">Total Expenses</td>
                                <td class="text-end">{{ number_format($report['totalExpenses'], 2) }}</td>
                            </tr>
                            <tr class="table-primary fw-bold">
                                <td colspan="2">Net Profit / (Loss)</td>
                                <td class="text-end">{{ number_format($report['netIncome'], 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="tab-pane" id="management-balance-sheet" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Balance Sheet</h2>
                    <div class="card-subtitle">As of {{ $endDate->format('M j, Y') }}</div>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <tbody>
                            @foreach ([
                                'assets' => 'Assets',
                                'liabilities' => 'Liabilities',
                                'equity' => 'Equity',
                            ] as $section => $label)
                                <tr class="table-light">
                                    <th>{{ $label }}</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                                @forelse ($report['balanceSheet'][$section] as $account)
                                    <tr>
                                        <td>
                                            <span class="text-muted me-2">{{ $account['code'] }}</span>
                                            {{ $account['name'] }}
                                        </td>
                                        <td class="text-end">{{ number_format($account['amount'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-muted">No balances to report.</td></tr>
                                @endforelse
                                <tr class="fw-bold">
                                    <td>Total {{ $label }}</td>
                                    <td class="text-end">
                                        {{ number_format($section === 'assets'
                                            ? $report['totalAssets']
                                            : ($section === 'liabilities' ? $report['totalLiabilities'] : $report['reportedEquity']), 2) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td>Current-Year Profit / (Loss)</td>
                                <td class="text-end">{{ number_format($report['currentYearIncome'], 2) }}</td>
                            </tr>
                            <tr class="fw-bold">
                                <td>Total Equity Including Current-Year Profit / (Loss)</td>
                                <td class="text-end">{{ number_format($report['totalEquity'], 2) }}</td>
                            </tr>
                            <tr class="fw-bold">
                                <td>Total Liabilities and Equity</td>
                                <td class="text-end">{{ number_format($report['totalLiabilitiesAndEquity'], 2) }}</td>
                            </tr>
                            <tr class="{{ $report['isBalanced'] ? 'table-success' : 'table-danger' }} fw-bold">
                                <td>
                                    {{ $report['isBalanced'] ? 'Balance Sheet balances' : 'Balance Sheet difference' }}
                                </td>
                                <td class="text-end">{{ number_format($report['balanceDifference'], 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted">
                    Total assets should equal total liabilities plus equity. Current-year profit / (loss) is included in
                    equity when it has not yet been closed to retained earnings.
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" id="management-report-filters" tabindex="-1">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title">Management Report Filters</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="{{ route('portal.management-report') }}" method="GET">
            <div class="mb-3">
                <label class="form-label" for="start_date">Date range start</label>
                <input
                    class="form-control"
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate->toDateString() }}"
                    required
                >
            </div>
            <div class="mb-3">
                <label class="form-label" for="end_date">Date range end</label>
                <input
                    class="form-control"
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate->toDateString() }}"
                    required
                >
            </div>

            @livewire('reports.filter-components.category-filter', [
                'isDisablingChild' => true
            ])

            <div class="alert alert-info py-2 mt-3 mb-0">
                Only journal entries with <strong>Posted</strong> status are included.
            </div>
            <div class="offcanvas-footer border-top mt-3 pt-3">
                <button class="btn btn-outline-secondary" type="reset" data-bs-dismiss="offcanvas">
                    Cancel
                </button>
                <button class="btn btn-primary float-end" type="submit">
                    Apply Filters
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
