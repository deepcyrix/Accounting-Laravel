<?php

namespace Database\Seeders;

use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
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
        $firstDate = $dates->getStartDate();
        foreach ($bankAccountIds as $bankAccountId) {
            $balance1 = [
                'organization_id' => 1,
                'bank_account_id' => $bankAccountId,
                'date' => $firstDate->toDateString(),
                'balance' => rand(10000, 1000000),
                'status' => 'beginning',
                'remarks' => 'Beginning balance',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            $bankBalanceModel = new BankBalance($balance1);
            $bankBalanceModel->save();
        }

        // foreach ($dates as $date) {
        //     foreach ($bankAccountIds as $bankAccountId) {
        //         $balance3 = [
        //             'organization_id' => 1,
        //             'bank_account_id' => $bankAccountId,
        //             'date' => $date->toDateString(),
        //             'balance' => rand(10000, 1000000),
        //             'status' => 'confirmed',
        //             'remarks' => 'Ending balance',
        //             'created_at' => Carbon::now(),
        //             'updated_at' => Carbon::now(),
        //         ];
        //         $bankBalanceModel = new BankBalance($balance3);
        //         $bankBalanceModel->save();
        //     }
        // }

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
                    // Generate a random number between 0 and the previous balance
                    // to ensure that the withdrawal amount doesn't exceed the balance
                    if ($prevBalance[$bankAccountId] > 0 && rand(0, 1) == 1) {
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
                        'creator_id' => 2,
                    ];
                    // Generate transaction code
                    $bankTransactionModel = new BankTransaction($bankTransaction);
                    $bankTransactionModel->save();

                    $confirmedEntry = BankBalance::accountWide($bankAccountId)
                        ->dateWide($bankTransactionModel->date) //get runing entry by date
                        ->whereStatus('confirmed')->latest()->first();

                    
                    if(!$confirmedEntry){
                        $balance3 = [
                            'organization_id' => 1,
                            'bank_account_id' => $bankAccountId,
                            // 'bank_transaction_id' => $bankTransactionModel->id,
                            'date' => $date->toDateString(),
                            'balance' => $bankTransactionModel->balance,
                            'status' => 'confirmed',
                            'remarks' => 'Ending balance',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ];
                        
                        $bankBalanceModel = new BankBalance($balance3);
                        $bankBalanceModel->save();
                    }
                    
                }
            }
        }
    }
}
