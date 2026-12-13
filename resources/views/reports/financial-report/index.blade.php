@extends('_layouts.'.userside())

@section('title', 'Financial Reports')

@section('content')
<div class="container-fluid">
    <div class="row g-3">
        @foreach ([
            ['title' => 'Management Report', 'description' => 'Management reporting is coming soon.', 'route' => 'portal.management-report', 'icon' => 'ti-chart-pie'],
            ['title' => 'Balance Sheet', 'description' => 'Draft format. Figures are pending account mapping.', 'route' => 'portal.financial-reports.balance-sheet', 'icon' => 'ti-scale'],
            ['title' => 'Income Statement', 'description' => 'Draft format. Figures are pending account mapping.', 'route' => 'portal.financial-reports.income-statement', 'icon' => 'ti-chart-bar'],
            ['title' => 'Statement of Cash Flows', 'description' => 'Draft format. Figures are pending account mapping.', 'route' => 'portal.financial-reports.statement-of-cash-flows', 'icon' => 'ti-arrows-exchange'],
            ['title' => 'Statement of Changes in Equity', 'description' => 'Draft format. Figures are pending account mapping.', 'route' => 'portal.financial-reports.statement-of-changes-in-equity', 'icon' => 'ti-chart-pie'],
        ] as $report)
            <div class="col-sm-6 col-xl-4">
                <a href="{{ route($report['route']) }}" class="card card-link h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar avatar-sm bg-primary-lt me-2">
                                <i class="ti {{ $report['icon'] }}"></i>
                            </span>
                            <h2 class="h3 mb-0">{{ $report['title'] }}</h2>
                        </div>
                        <p class="text-muted mb-0">{{ $report['description'] }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
