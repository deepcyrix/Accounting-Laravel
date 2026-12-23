<?php

use App\Livewire\Reports\FinancialStatements\BalanceSheetAccountOrder;
use App\Models\Organization;
use App\Models\Reports\BalanceSheetReportSetting;
use App\Models\User;
use App\Services\Reports\FinancialStatements\BalanceSheetService;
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

    if (! Schema::hasTable('balance_sheet_report_settings')) {
        Schema::create('balance_sheet_report_settings', function ($table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->unique();
            $table->json('account_orders');
            $table->timestamps();
        });
    }

    DB::table('balance_sheet_report_settings')->delete();
});

function balanceSheetAccountOrderOptions(): array
{
    return [
        ['id' => 2, 'label' => 'Current Assets', 'account_code' => '1100', 'section' => 'assets'],
        ['id' => 3, 'label' => 'Non-current Assets', 'account_code' => '1200', 'section' => 'assets'],
        ['id' => 7, 'label' => 'Current Liabilities', 'account_code' => '2100', 'section' => 'liabilities'],
    ];
}

function mountBalanceSheetAccountOrderComponent()
{
    $options = balanceSheetAccountOrderOptions();

    return Livewire::test(BalanceSheetAccountOrder::class, [
        'coaLevel' => 2,
        'accountOptions' => $options,
        'accountOrder' => array_column($options, 'id'),
        'reportUrl' => '/portal/reports/financial-reports/balance-sheet?coa_level=2',
    ]);
}

it('stages drag reorder operations without changing the saved order', function () {
    $component = mountBalanceSheetAccountOrderComponent()
        ->assertSee('draggable="true"', false)
        ->call('moveAccount', 'assets', 2, 3, true)
        ->assertSet('stagedOrderBySection.assets', [3, 2])
        ->assertSet('savedOrderBySection.assets', [2, 3]);

    expect(BalanceSheetReportSetting::query()->exists())->toBeFalse();

    $component->call('discardChanges')
        ->assertSet('stagedOrderBySection.assets', [2, 3]);
});

it('saves staged order for the level and organization and refreshes the report', function () {
    BalanceSheetReportSetting::create([
        'organization_id' => 12,
        'account_orders' => ['3' => [91, 92]],
    ]);
    $options = balanceSheetAccountOrderOptions();
    $this->mock(BalanceSheetService::class, function ($mock) use ($options) {
        $mock->shouldReceive('accountOrderOptions')
            ->once()
            ->with(12, 2)
            ->andReturn($options);
    });

    mountBalanceSheetAccountOrderComponent()
        ->call('moveAccount', 'assets', 2, 3, true)
        ->call('save')
        ->assertRedirect('/portal/reports/financial-reports/balance-sheet?coa_level=2');

    expect(BalanceSheetReportSetting::query()->where('organization_id', 12)->first()->account_orders)
        ->toBe(['3' => [91, 92], '2' => [3, 2, 7]]);
});

it('rejects moving an account into a different section', function () {
    mountBalanceSheetAccountOrderComponent()
        ->call('moveAccount', 'liabilities', 2, 7)
        ->assertHasErrors('stagedOrderBySection');
});
