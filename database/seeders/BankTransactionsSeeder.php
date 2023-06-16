<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Str;

class BankTransactionsSeeder extends Seeder
{
    public function run()
    {
        $bankAccountIds = range(1, 10);

        // Populate Bank Balances
        $dates = CarbonPeriod::create(Carbon::now()->subDays(180), Carbon::now());
        foreach ($dates as $date) {
            foreach ($bankAccountIds as $bankAccountId) {
                $balance = rand(10000, 1000000);
                // $balance1 = [
                //     'organization_id' => 1,
                //     'bank_account_id' => $bankAccountId,
                //     'date' => $date->toDateString(),
                //     'balance' => $balance,
                //     'status' => 'beginning',
                //     'remarks' => 'Beginning balance',
                //     'created_at' => Carbon::now(),
                //     'updated_at' => Carbon::now(),
                // ];
                // $balance2 = [
                //     'organization_id' => 1,
                //     'bank_account_id' => $bankAccountId,
                //     'date' => $date->toDateString(),
                //     'balance' => $balance,
                //     'status' => 'running',
                //     'remarks' => 'Running balance',
                //     'created_at' => Carbon::now(),
                //     'updated_at' => Carbon::now(),
                // ];
                $balance3 = [
                    'organization_id' => 1,
                    'bank_account_id' => $bankAccountId,
                    'date' => $date->toDateString(),
                    'balance' => $balance,
                    'status' => 'confirmed',
                    'remarks' => 'Ending balance',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];

                // Generate transaction code
                // $bankBalanceModel = new \App\Models\Banking\BankBalance($balance1);
                // $bankBalanceModel->save();
                // $bankBalanceModel = new \App\Models\Banking\BankBalance($balance2);
                // $bankBalanceModel->save();
                $bankBalanceModel = new \App\Models\Banking\BankBalance($balance3);
                $bankBalanceModel->save();
            }
        }

        // Populate Bank Transactions
        $dates = CarbonPeriod::create(Carbon::now()->subDays(180), Carbon::now());
        foreach ($dates as $date) {
            $prevBalance = [];
            foreach ($bankAccountIds as $bankAccountId) {
                for ($i = 1; $i <= rand(2, 5); $i++) {
                    $prevBalance[$bankAccountId] = DB::table('bank_balances')
                        ->where('bank_account_id', $bankAccountId)
                        ->where('date', $date->toDateString())
                        ->orderBy('id', 'desc')
                        ->first()->balance ?? 0;
                    $withdrawal = null;
                    $deposit = null;
                    if (rand(0, 1)) {
                        $withdrawal = rand(1, $prevBalance[$bankAccountId]);
                    } else {
                        $deposit = rand(1, 999999);
                    }
                    $balance = $prevBalance[$bankAccountId] - $withdrawal + $deposit;
                    $bankTransaction = [
                        'organization_id' => 1,
                        'date' => $date->toDateString(),
                        'desc' => 'Transaction',
                        'withdrawal' => $withdrawal,
                        'deposit' => $deposit,
                        'vat_input' => rand(1, 10000),
                        'vat_output' => rand(1, 10000),
                        'reference' => 'Reference',
                        'remarks' => 'Remarks',
                        'balance' => $balance,
                        'source_doc' => $bankAccountId % 2 == 0 ? Str::random(10) : null,
                        'bank_account_id' => $bankAccountId,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                    // Generate transaction code
                    $bankTransactionModel = new \App\Models\Banking\BankTransaction($bankTransaction);
                    $bankTransactionModel->save();
                }
            }
        }
    }
}
