<?php

use App\Services\Reports\RollingForecast\AllProjectsService;

it('sorts projects by cash flow forecast descending by default', function () {
    $service = new AllProjectsService();

    $low = makeStubRollingProject('PRJ-001', 'Low', ['cash_flow_forecast' => 100]);
    $high = makeStubRollingProject('PRJ-002', 'High', ['cash_flow_forecast' => 900]);

    $sorted = $service->sortRows(collect([$low, $high]), 'getCashFlowForecast', 'desc');

    expect($sorted->first()->code)->toBe('PRJ-002');
});

it('sorts projects by actual disbursement using actual_disbursements', function () {
    $service = new AllProjectsService();

    $low = makeStubRollingProject('PRJ-001', 'Low', ['actual_disbursements' => 100]);
    $high = makeStubRollingProject('PRJ-002', 'High', ['actual_disbursements' => 900]);

    $sorted = $service->sortRows(collect([$low, $high]), 'getActualDisbursement', 'desc');

    expect($sorted->first()->code)->toBe('PRJ-002');
});

it('falls back to defaultSort for unknown keys', function () {
    $service = new AllProjectsService();

    $sorted = $service->sortRows(collect([
        makeStubRollingProject('PRJ-002', 'Zebra', ['cash_flow_forecast' => 900]),
        makeStubRollingProject('PRJ-001', 'Alpha', ['cash_flow_forecast' => 100]),
    ]), 'bogus', 'asc');

    expect($sorted->first()->name)->toBe('Alpha');
});

function makeStubRollingProject(string $code, string $name, array $attrs = [])
{
    return (object) array_merge([
        'code' => $code,
        'name' => $name,
        'total_invoice_actuals' => 0,
        'total_other_inflow_actuals' => 0,
        'actual_cash_inflows' => 0,
        'actual_disbursements' => 0,
        'total_payment_request_actuals' => 0,
        'net_flow' => 0,
        'expected_inflows' => 0,
        'expected_outflows' => 0,
        'cash_flow_forecast' => 0,
    ], $attrs);
}