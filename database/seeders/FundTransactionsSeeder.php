<?php

namespace Database\Seeders;

use App\Models\Funds\FundAccount;
use App\Models\Funds\FundTransaction;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class FundTransactionsSeeder extends Seeder
{
    public function run()
    {
        $organization = env('SEEDER_ORGANIZATION', 1);

        $fundAccounts = FundAccount::factory()
            ->count(10)
            ->organization($organization)
            ->withFundBalance()
            ->create();

        $this->command->info('Done creating fund accounts');

        $dates = CarbonPeriod::create(Carbon::now()->subDays(120), Carbon::now()->subDays(2));

        foreach ($fundAccounts as $fundAccount) {
            foreach ($dates as $date) {
                $prevBalance = (new FundTransaction())->getPreviousBalance($date, $fundAccount->id, 0, 0);

                $withdrawal = null;
                $deposit = null;
                if ($prevBalance > 0 && rand(0, 1) == 1) {
                    $withdrawal = app(Generator::class)->numberDivisibleBy100(max: $prevBalance);
                } else {
                    $deposit = app(Generator::class)->numberDivisibleBy100();
                }

                $balance = $prevBalance - $withdrawal + $deposit;

                FundTransaction::factory()
                    ->organization($organization)
                    ->create([
                        'fund_account_id' => $fundAccount->id,
                        'date' => $date->toDateString(),
                        'balance' => $balance,
                        'withdrawal' => $withdrawal,
                        'deposit' => $deposit,
                    ]);
            }
        }
    }
}
