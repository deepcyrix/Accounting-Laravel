<?php

use App\Exports\Outflows\CashAdvanceExport;
use App\Exports\Outflows\PaymentRequestExport;
use App\Exports\Outflows\Zip\PaymentRequestZipExport;
use App\Jobs\ProcessExport;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectCashAdvance;
use Illuminate\Support\Facades\Queue;

const REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID = 9;

beforeEach(function () {
    config(['database.default' => 'mysql']);
});

test('payment request export applies the requirements satisfied filter', function () {
    $this->signIn();

    $expected = PaymentRequest::query()
        ->where('organization_id', REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID)
        ->requirementsSatisfied()
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($expected)->not->toBeEmpty();

    $export = new PaymentRequestExport(
        REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID,
        '',
        null,
        null,
        'all',
        null,
        '',
        '',
        null,
        null,
        'true',
    );

    $actual = collect($export->view()->getData()['rows'])
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($actual)->toBe($expected);
});

test('payment request export applies the requirements not satisfied filter to approved requests only', function () {
    $this->signIn();

    $expected = PaymentRequest::query()
        ->where('organization_id', REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID)
        ->requirementsNotSatisfied()
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($expected)->not->toBeEmpty();

    $export = new PaymentRequestExport(
        REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID,
        '',
        null,
        null,
        'all',
        null,
        '',
        '',
        null,
        null,
        'false',
    );

    $actual = collect($export->view()->getData()['rows'])
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($actual)->toBe($expected);
});

test('payment request zip export applies the requirements filter when selecting by filters', function () {
    $this->signIn();

    $expected = PaymentRequest::query()
        ->where('organization_id', REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID)
        ->requirementsSatisfied()
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($expected)->not->toBeEmpty();

    $export = new PaymentRequestZipExport(
        REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID,
        '',
        null,
        null,
        'all',
        null,
        '',
        '',
        null,
        null,
        [],
        [],
        'true',
    );

    $method = new ReflectionMethod($export, 'getPaymentRequests');
    $method->setAccessible(true);

    $actual = $method->invoke($export)
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($actual)->toBe($expected);
});

test('cash advance export applies the requirements filter to both sheets', function (string $moduleClass, string $filter) {
    $this->signIn();

    $query = $moduleClass::query()
        ->where('organization_id', REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID);

    if ($filter === 'true') {
        $query->requirementsSatisfied();
    } else {
        $query->requirementsNotSatisfied();
    }

    $expected = $query->pluck('id')->sort()->values()->all();
    $expectedLiquidations = $moduleClass::query()
        ->where('organization_id', REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID)
        ->whereIn('id', $expected)
        ->whereHas('liquidations')
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($expected)->not->toBeEmpty()
        ->and($expectedLiquidations)->not->toBeEmpty();

    $export = new CashAdvanceExport(
        REQUIREMENTS_FILTER_TEST_ORGANIZATION_ID,
        '',
        null,
        null,
        $moduleClass,
        'all',
        null,
        '',
        '',
        $filter,
    );

    $sheets = $export->sheets();

    $actualTransactions = collect($sheets['Cash Advance Transactions']->view()->getData()['rows'])
        ->pluck('id')
        ->sort()
        ->values()
        ->all();
    $actualLiquidations = collect($sheets['Liquidation Breakdowns']->view()->getData()['rows'])
        ->pluck('id')
        ->sort()
        ->values()
        ->all();

    expect($actualTransactions)->toBe($expected)
        ->and($actualLiquidations)->toBe($expectedLiquidations);
})->with([
    'cash advances satisfied' => [CashAdvance::class, 'true'],
    'cash advances not satisfied' => [CashAdvance::class, 'false'],
    'project cash advances satisfied' => [ProjectCashAdvance::class, 'true'],
    'project cash advances not satisfied' => [ProjectCashAdvance::class, 'false'],
]);

test('export controllers forward the requirements filter to the export classes', function (string $routeName, string $exportClass, string $filter) {
    $this->withoutMiddleware();
    $this->signIn();
    Queue::fake();

    $this->post(route($routeName), [
        'file_name' => 'requirements-filter-test',
        'requirements_satisfied' => $filter,
    ])->assertRedirect();

    Queue::assertPushed(ProcessExport::class, function (ProcessExport $job) use ($exportClass, $filter) {
        return $job->className instanceof $exportClass
            && $job->className->requirements_satisfied === $filter;
    });
})->with([
    'payment requests satisfied' => ['portal.payment-requests.export', PaymentRequestExport::class, 'true'],
    'payment requests not satisfied' => ['portal.payment-requests.export', PaymentRequestExport::class, 'false'],
    'cash advances satisfied' => ['portal.cash-advances.export', CashAdvanceExport::class, 'true'],
    'cash advances not satisfied' => ['portal.cash-advances.export', CashAdvanceExport::class, 'false'],
    'project cash advances satisfied' => ['portal.project-cash-advances.export', CashAdvanceExport::class, 'true'],
    'project cash advances not satisfied' => ['portal.project-cash-advances.export', CashAdvanceExport::class, 'false'],
]);
