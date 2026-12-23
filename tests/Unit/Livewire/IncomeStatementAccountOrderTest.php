<?php

use App\Livewire\Reports\FinancialStatements\IncomeStatementAccountOrder;
use App\Models\Organization;
use App\Models\Reports\IncomeStatementReportSetting;
use App\Models\User;
use App\Services\Reports\FinancialStatements\IncomeStatementService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $organization = new Organization;
    $organization->id = 12;

    $user = new User;
    $user->setRelation('organization', $organization);
    $this->actingAs($user);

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

function incomeStatementAccountOrderOptions(): array
{
    return [
        ['id' => 2, 'label' => 'Product Sales', 'account_code' => '4100', 'section' => 'revenue'],
        ['id' => 12, 'label' => 'Other Revenue', 'account_code' => '4200', 'section' => 'revenue'],
        ['id' => 6, 'label' => 'Cost of Sales', 'account_code' => '5100', 'section' => 'expenses'],
    ];
}

function mountIncomeStatementAccountOrderComponent()
{
    $options = incomeStatementAccountOrderOptions();

    return Livewire::test(IncomeStatementAccountOrder::class, [
        'coaLevel' => 2,
        'accountOptions' => $options,
        'accountOrder' => array_column($options, 'id'),
        'reportUrl' => '/portal/reports/financial-reports/income-statement?coa_level=2',
    ]);
}

it('stages income statement account order changes without changing the saved order', function () {
    mountIncomeStatementAccountOrderComponent()
        ->assertSee('Sales / Revenue')
        ->assertSee('Expenses')
        ->assertSee('draggable="true"', false)
        ->call('moveAccount', 'revenue', 2, 12, true)
        ->assertSet('stagedOrderBySection.revenue', [12, 2])
        ->assertSet('savedOrderBySection.revenue', [2, 12])
        ->call('discardChanges')
        ->assertSet('stagedOrderBySection.revenue', [2, 12]);

    expect(IncomeStatementReportSetting::query()->exists())->toBeFalse();
});

it('saves staged income statement order for the level and organization', function () {
    IncomeStatementReportSetting::create([
        'organization_id' => 12,
        'account_orders' => ['3' => [91, 92]],
    ]);
    $options = incomeStatementAccountOrderOptions();
    $this->mock(IncomeStatementService::class, function ($mock) use ($options) {
        $mock->shouldReceive('accountOrderOptions')
            ->once()
            ->with(12, 2)
            ->andReturn($options);
    });

    mountIncomeStatementAccountOrderComponent()
        ->call('moveAccount', 'revenue', 2, 12, true)
        ->call('save')
        ->assertRedirect('/portal/reports/financial-reports/income-statement?coa_level=2');

    expect(IncomeStatementReportSetting::query()->where('organization_id', 12)->first()->account_orders)
        ->toBe(['3' => [91, 92], '2' => [12, 2, 6]]);
});
