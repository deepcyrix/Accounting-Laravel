@php
    $reports = [
        ['key' => 'balance-sheet', 'title' => 'Balance Sheet', 'route' => 'portal.financial-reports.balance-sheet', 'icon' => 'ti-scale'],
        ['key' => 'income-statement', 'title' => 'Income Statement', 'route' => 'portal.financial-reports.income-statement', 'icon' => 'ti-chart-bar'],
        ['key' => 'statement-of-cash-flows', 'title' => 'Statement of Cash Flows', 'route' => 'portal.financial-reports.statement-of-cash-flows', 'icon' => 'ti-arrows-exchange'],
        ['key' => 'statement-of-changes-in-equity', 'title' => 'Statement of Changes in Equity', 'route' => 'portal.financial-reports.statement-of-changes-in-equity', 'icon' => 'ti-chart-pie'],
    ];
    $reportFilters = request()->only(['period', 'year', 'quarter', 'month', 'compare_periods', 'coa_level']);
@endphp

<nav class="nav nav-tabs flex-nowrap overflow-auto mb-3" aria-label="Financial reports">
    @foreach ($reports as $report)
        <a
            href="{{ route($report['route'], $reportFilters) }}"
            class="nav-link text-nowrap {{ $activeReport === $report['key'] ? 'active' : '' }}"
            @if ($activeReport === $report['key']) aria-current="page" @endif>
            <i class="ti {{ $report['icon'] }} me-1"></i>{{ $report['title'] }}
        </a>
    @endforeach
</nav>
