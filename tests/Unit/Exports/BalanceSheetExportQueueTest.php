<?php

use App\Exports\Reports\FinancialStatements\BalanceSheetExport;
use App\Http\Controllers\Reports\BalanceSheetReportController;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessPDFExport;
use App\Models\Organization;
use App\Models\User;
use App\Services\Reports\FinancialReportPeriodService;
use App\Services\Reports\FinancialStatements\BalanceSheetService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\PdfBuilder;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $organization = new Organization;
    $organization->id = 12;
    $organization->name = 'Test Organization';

    $user = new User;
    $user->setRelation('organization', $organization);

    $this->actingAs($user);
    $this->withoutMiddleware();
    Queue::fake();

    if (! Schema::hasTable('balance_sheet_report_settings')) {
        Schema::create('balance_sheet_report_settings', function ($table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->unique();
            $table->json('account_orders');
            $table->timestamps();
        });
    }

    DB::table('balance_sheet_report_settings')->where('organization_id', 12)->delete();
});

function balanceSheetExportFilters(array $overrides = []): array
{
    return array_merge([
        'period' => 'yearly',
        'year' => 2025,
        'quarter' => 1,
        'month' => 1,
        'compare_periods' => 1,
        'coa_level' => 2,
        'report' => 'balance-sheet',
    ], $overrides);
}

function assertBalanceSheetPdfOrientation(int $periodCount, bool $useLandscape): void
{
    $periods = array_fill(0, $periodCount, [
        'label' => 'Period',
        'start' => CarbonImmutable::create(2026, 1, 1),
        'end' => CarbonImmutable::create(2026, 12, 31),
    ]);
    $periodService = Mockery::mock(FinancialReportPeriodService::class);
    $periodService->shouldReceive('build')
        ->once()
        ->andReturn([
            'comparisonPeriods' => $periods,
            'coaLevel' => 2,
            'reportDate' => CarbonImmutable::create(2026, 12, 31),
            'periodDescription' => '2026',
        ]);
    app()->instance(FinancialReportPeriodService::class, $periodService);

    $balanceSheetService = Mockery::mock(BalanceSheetService::class);
    $balanceSheetService->shouldReceive('accountOrderOptions')->once()->with(12, 2)->andReturn([]);
    $balanceSheetService->shouldReceive('maxLevel')->once()->with(12)->andReturn(2);
    $balanceSheetService->shouldReceive('generate')
        ->once()
        ->with(12, 2, Mockery::type('array'), [])
        ->andReturn([]);
    app()->instance(BalanceSheetService::class, $balanceSheetService);

    $pdf = Mockery::mock(PdfBuilder::class);
    $pdf->shouldReceive('format')->once()->with('A4')->andReturnSelf();
    if ($useLandscape) {
        $pdf->shouldReceive('landscape')->once()->andReturnSelf();
    } else {
        $pdf->shouldNotReceive('landscape');
    }
    $pdf->shouldReceive('margins')->once()->with(10, 10, 10, 10)->andReturnSelf();
    $pdf->shouldReceive('base64')->once()->andReturn(base64_encode('test-pdf'));
    Pdf::shouldReceive('view')
        ->once()
        ->with('exports.reports.financial-statements.balance-sheet-pdf', Mockery::type('array'))
        ->andReturn($pdf);

    $result = app(BalanceSheetReportController::class)->preparePdf(balanceSheetExportFilters());

    expect($result['pdfContent'])->toBe('test-pdf')
        ->and($result['filename'])->toBe('Balance_Sheet_20261231.pdf');
}

it('queues the Excel export with the requested filename', function () {
    $this->mock(BalanceSheetService::class, function ($mock) {
        $mock->shouldReceive('accountOrderOptions')->once()->with(12, 2)->andReturn([]);
        $mock->shouldReceive('generate')->once()->andReturn([]);
        $mock->shouldReceive('maxLevel')->once()->andReturn(3);
    });

    $this->post(route('portal.financial-reports.balance-sheet.exportExcel'), balanceSheetExportFilters([
        'file_name' => 'Balance Sheet.xlsx',
    ]))->assertRedirect();

    Queue::assertPushed(ProcessExport::class, function (ProcessExport $job) {
        return $job->file_name === 'Balance Sheet'
            && $job->className instanceof BalanceSheetExport
            && $job->connection === 'redis';
    });
});

it('queues the PDF export with the requested filename', function () {
    $this->post(route('portal.financial-reports.balance-sheet.generatePdf'), balanceSheetExportFilters([
        'file_name' => 'Balance Sheet.pdf',
    ]))->assertRedirect();

    Queue::assertPushed(ProcessPDFExport::class, function (ProcessPDFExport $job) {
        return $job->controllerClass === BalanceSheetReportController::class
            && $job->controllerMethod === 'preparePdf'
            && $job->fileName === 'Balance Sheet'
            && $job->organizationId === 12;
    });
});

it('keeps five or fewer PDF periods in portrait orientation', function () {
    assertBalanceSheetPdfOrientation(5, false);
});

it('uses landscape orientation for more than five PDF periods', function () {
    assertBalanceSheetPdfOrientation(6, true);
});

it('rejects unsafe export filenames without dispatching a job', function () {
    $this->withExceptionHandling();

    $this->post(route('portal.financial-reports.balance-sheet.exportExcel'), balanceSheetExportFilters([
        'file_name' => '../Balance Sheet',
    ]))->assertSessionHasErrors('file_name');

    Queue::assertNothingPushed();
});

it('limits report comparisons to five prior periods', function () {
    $this->withExceptionHandling();

    $this->post(route('portal.financial-reports.balance-sheet.exportExcel'), balanceSheetExportFilters([
        'compare_periods' => 6,
        'file_name' => 'Balance Sheet',
    ]))->assertSessionHasErrors('compare_periods');

    Queue::assertNothingPushed();
});

it('routes the financial report entry to the selected report tab', function () {
    $filters = balanceSheetExportFilters([
        'report' => 'income-statement',
        'period' => 'monthly',
        'month' => 11,
    ]);

    $this->get(route('portal.financial-report', $filters))
        ->assertRedirect(route('portal.financial-reports.income-statement', [
            'period' => 'monthly',
            'year' => 2025,
            'quarter' => 1,
            'month' => 11,
            'compare_periods' => 1,
            'coa_level' => 2,
        ]));
});
