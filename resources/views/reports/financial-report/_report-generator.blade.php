@php
    $reportRoutes = [
        'balance-sheet' => 'portal.financial-reports.balance-sheet',
        'income-statement' => 'portal.financial-reports.income-statement',
        'statement-of-cash-flows' => 'portal.financial-reports.statement-of-cash-flows',
        'statement-of-changes-in-equity' => 'portal.financial-reports.statement-of-changes-in-equity',
    ];
    $reportGeneratorId = 'financial-report-generator-'.$activeReport;
@endphp

<div class="card border-primary mb-3">
    <div class="card-header p-0" id="{{ $reportGeneratorId }}-heading" style="background-color: #e2effb;">
        <button
            class="btn btn-link d-flex align-items-center w-100 p-3 text-start text-decoration-none"
            style="color: #5183ad;"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#{{ $reportGeneratorId }}-panel"
            aria-expanded="false"
            aria-controls="{{ $reportGeneratorId }}-panel">
            <i class="ti ti-report-analytics me-2" aria-hidden="true"></i>
            <span class="fw-bold">Report Generator</span>
            <span class="ms-2 text-muted small">Choose the COA level and reporting period</span>
            <i class="ti ti-chevron-down ms-auto" aria-hidden="true"></i>
        </button>
    </div>
    <div
        id="{{ $reportGeneratorId }}-panel"
        class="collapse"
        aria-labelledby="{{ $reportGeneratorId }}-heading">
        <div class="card-body">
            <form method="GET" action="{{ route($reportRoutes[$activeReport]) }}">
                <input type="hidden" name="report" value="{{ $activeReport }}">

                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-xl-2">
                        <label class="form-label" for="coa_level">COA display level</label>
                        <select class="form-select" id="coa_level" name="coa_level" required>
                            @foreach ($coaLevels as $level)
                                <option value="{{ $level }}" @selected((int) $filters['coa_level'] === $level)>
                                    Level {{ $level }}
                                </option>
                            @endforeach
                        </select>
                        @error('coa_level')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6 col-xl-2">
                        <label class="form-label" for="period">Period</label>
                        <select class="form-select" id="period" name="period" required>
                            <option value="yearly" @selected($filters['period'] === 'yearly')>Yearly</option>
                            <option value="quarterly" @selected($filters['period'] === 'quarterly')>Quarterly</option>
                            <option value="monthly" @selected($filters['period'] === 'monthly')>Monthly</option>
                        </select>
                        @error('period')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6 col-xl-2">
                        <label class="form-label" for="year">Year</label>
                        <input
                            class="form-control"
                            id="year"
                            name="year"
                            type="number"
                            min="1900"
                            max="2100"
                            value="{{ $filters['year'] }}"
                            required>
                        @error('year')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6 col-xl-2 d-none" data-period-field="quarterly">
                        <label class="form-label" for="quarter">Quarter</label>
                        <select class="form-select" id="quarter" name="quarter">
                            @foreach (range(1, 4) as $quarter)
                                <option value="{{ $quarter }}" @selected((int) $filters['quarter'] === $quarter)>
                                    Q{{ $quarter }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-xl-2 d-none" data-period-field="monthly">
                        <label class="form-label" for="month">Month</label>
                        <select class="form-select" id="month" name="month">
                            @foreach (range(1, 12) as $month)
                                <option value="{{ $month }}" @selected((int) $filters['month'] === $month)>
                                    {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-xl-2">
                        <label class="form-label" for="compare_periods">Compare periods</label>
                        <input
                            class="form-control"
                            id="compare_periods"
                            name="compare_periods"
                            type="number"
                            min="1"
                            max="5"
                            value="{{ $filters['compare_periods'] }}"
                            required>
                        @error('compare_periods')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6 col-xl-2">
                        <button class="btn btn-primary w-100" type="submit">
                            <i class="ti ti-report-analytics me-1"></i> Generate Report
                        </button>
                    </div>
                </div>

                <small class="form-hint d-block mt-2">Previous periods to include (maximum 5).</small>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const period = document.getElementById('period');
            const periodFields = document.querySelectorAll('[data-period-field]');

            function updatePeriodFields() {
                periodFields.forEach(function (field) {
                    field.classList.toggle('d-none', field.dataset.periodField !== period.value);
                });
            }

            period.addEventListener('change', updatePeriodFields);
            updatePeriodFields();
        });
    </script>
@endpush
