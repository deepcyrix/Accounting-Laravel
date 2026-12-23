<?php

use App\Exports\Reports\FinancialStatements\IncomeStatementExport;
use App\Http\Controllers\Reports\IncomeStatementReportController;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessPDFExport;
use App\Models\Organization;
use App\Models\Reports\IncomeStatementReportSetting;
use App\Models\User;
use App\Services\Reports\FinancialStatements\BalanceSheetService;
use App\Services\Reports\FinancialStatements\IncomeStatementService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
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

    if (! Schema::hasTable('income_statement_report_settings')) {
        Schema::create('income_statement_report_settings', function ($table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->unique();
            $table->json('account_orders');
            $table->timestamps();
        });
    }

    DB::table('income_statement_report_settings')->delete();
});

function incomeStatementExportFilters(array $overrides = []): array
{
    return array_merge([
        'period' => 'yearly',
        'year' => 2025,
        'quarter' => 1,
        'month' => 1,
        'compare_periods' => 1,
        'coa_level' => 2,
        'report' => 'income-statement',
    ], $overrides);
}

it('queues the Excel export with the requested filename', function () {
    IncomeStatementReportSetting::create([
        'organization_id' => 12,
        'account_orders' => ['2' => [12, 2, 6]],
    ]);
    $accountOrderOptions = [
        ['id' => 2, 'label' => 'Product Sales', 'account_code' => '4100', 'section' => 'revenue'],
        ['id' => 12, 'label' => 'Other Revenue', 'account_code' => '4200', 'section' => 'revenue'],
        ['id' => 6, 'label' => 'Cost of Sales', 'account_code' => '5100', 'section' => 'expenses'],
    ];
    $this->mock(IncomeStatementService::class, function ($mock) use ($accountOrderOptions) {
        $mock->shouldReceive('accountOrderOptions')
            ->once()
            ->with(12, 2)
            ->andReturn($accountOrderOptions);
        $mock->shouldReceive('generate')
            ->once()
            ->with(12, 2, Mockery::type('array'), [12, 2, 6])
            ->andReturn([]);
    });
    $this->mock(BalanceSheetService::class, function ($mock) {
        $mock->shouldReceive('maxLevel')->once()->andReturn(3);
    });

    $this->post(route('portal.financial-reports.income-statement.exportExcel'), incomeStatementExportFilters([
        'file_name' => 'Income Statement.xlsx',
    ]))->assertRedirect();

    Queue::assertPushed(ProcessExport::class, function (ProcessExport $job) {
        return $job->file_name === 'Income Statement'
            && $job->className instanceof IncomeStatementExport
            && $job->connection === 'redis';
    });
});

it('queues the PDF export with the requested filename', function () {
    $this->post(route('portal.financial-reports.income-statement.generatePdf'), incomeStatementExportFilters([
        'file_name' => 'Income Statement.pdf',
    ]))->assertRedirect();

    Queue::assertPushed(ProcessPDFExport::class, function (ProcessPDFExport $job) {
        return $job->controllerClass === IncomeStatementReportController::class
            && $job->controllerMethod === 'preparePdf'
            && $job->fileName === 'Income Statement'
            && $job->organizationId === 12;
    });
});

it('rejects unsafe export filenames without dispatching a job', function () {
    $this->withExceptionHandling();

    $this->post(route('portal.financial-reports.income-statement.exportExcel'), incomeStatementExportFilters([
        'file_name' => '../Income Statement',
    ]))->assertSessionHasErrors('file_name');

    Queue::assertNothingPushed();
});
