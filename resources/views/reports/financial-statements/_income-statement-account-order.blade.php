@if ((int) $filters['coa_level'] > 1 && count($incomeStatementAccountOrderOptions) > 1)
    @php
        $accountOrderAccordionId = 'income-statement-account-order-'.$filters['coa_level'];
    @endphp

    <div class="card border-primary mb-3" id="{{ $accountOrderAccordionId }}-accordion">
        <div class="card-header p-0" id="{{ $accountOrderAccordionId }}-heading" style="background-color: #e2effb;">
            <button
                class="btn btn-link d-flex align-items-center w-100 p-3 text-start text-decoration-none"
                style="color: #5183ad;"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $accountOrderAccordionId }}-panel"
                aria-expanded="false"
                aria-controls="{{ $accountOrderAccordionId }}-panel">
                <i class="ti ti-arrows-move me-2" aria-hidden="true"></i>
                <span class="fw-bold">Account Display Order</span>
                <span class="ms-2 text-muted small">Customize the COA order shown in this report</span>
                <i class="ti ti-chevron-down ms-auto" aria-hidden="true"></i>
            </button>
        </div>
        <div
            id="{{ $accountOrderAccordionId }}-panel"
            class="collapse"
            aria-labelledby="{{ $accountOrderAccordionId }}-heading">
            <div class="card-body">
                @livewire('reports.financial-statements.income-statement-account-order', [
                    'coaLevel' => (int) $filters['coa_level'],
                    'accountOptions' => $incomeStatementAccountOrderOptions,
                    'accountOrder' => $incomeStatementAccountOrder,
                    'reportUrl' => route('portal.financial-reports.income-statement', request()->only([
                        'period',
                        'year',
                        'quarter',
                        'month',
                        'compare_periods',
                        'coa_level',
                    ])),
                ])
            </div>
        </div>
    </div>
@endif
