<?php

namespace Database\Seeders;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BankTransactionsSeeder extends Seeder
{
    // public function run()
    // {
    //     $bankAccountIds = range(1, 10);

    //     // Populate Bank Balances
    //     $dates = CarbonPeriod::create(Carbon::now()->subDays(180), Carbon::now());
    //     $firstDate = $dates->getStartDate();
    //     foreach ($bankAccountIds as $bankAccountId) {
    //         $balance1 = [
    //             'organization_id' => 1,
    //             'bank_account_id' => $bankAccountId,
    //             'date' => $firstDate->toDateString(),
    //             'balance' => rand(10000, 1000000),
    //             'status' => 'beginning',
    //             'remarks' => 'Beginning balance',
    //             'created_at' => Carbon::now(),
    //             'updated_at' => Carbon::now(),
    //         ];
    //         $bankBalanceModel = new BankBalance($balance1);
    //         $bankBalanceModel->save();
    //     }

    //     // Populate Bank Transactions
    //     $dates = CarbonPeriod::create(Carbon::now()->subDays(180), Carbon::now()->subDays(2));
    //     foreach ($dates as $date) {
    //         $prevBalance = [];
    //         $prevDate = $date->copy()->subDays(1);
    //         foreach ($bankAccountIds as $bankAccountId) {
    //             for ($i = 1; $i <= rand(2, 5); $i++) {
    //                 if ($i == 1) {
    //                     $prevBalance[$bankAccountId] = DB::table('bank_transactions')
    //                         ->where('bank_account_id', $bankAccountId)
    //                         ->where('date', $prevDate->toDateString())
    //                         ->latest('date')
    //                         ->orderBy('id', 'desc')
    //                         ->first()?->balance ?? 0;
    //                 } else {
    //                     $prevBalance[$bankAccountId] = DB::table('bank_transactions')
    //                         ->where('bank_account_id', $bankAccountId)
    //                         ->where('date', $date->toDateString())
    //                         ->latest('date')
    //                         ->orderBy('id', 'desc')
    //                         ->first()?->balance ?? 0;
    //                 }

    //                 $withdrawal = null;
    //                 $deposit = null;
    //                 // Generate a random number between 0 and the previous balance
    //                 // to ensure that the withdrawal amount doesn't exceed the balance
    //                 if ($prevBalance[$bankAccountId] > 0 && rand(0, 1) == 1) {
    //                     $withdrawal = rand(1, $prevBalance[$bankAccountId]);
    //                 } else {
    //                     $deposit = rand(1, 999999);
    //                 }
    //                 $balance = $prevBalance[$bankAccountId] - $withdrawal + $deposit;
    //                 $bankTransaction = [
    //                     'organization_id' => 1,
    //                     'date' => $date->toDateString(),
    //                     'desc' => 'Transaction',
    //                     'withdrawal' => $withdrawal,
    //                     'deposit' => $deposit,
    //                     'vat_input' => rand(1, 10000),
    //                     'vat_output' => rand(1, 10000),
    //                     'reference' => 'Reference',
    //                     'remarks' => 'Remarks',
    //                     'balance' => $balance,
    //                     'source_doc' => $bankAccountId % 2 == 0 ? Str::random(10) : null,
    //                     'bank_account_id' => $bankAccountId,
    //                     'created_at' => Carbon::now()->addMinutes(rand(1, 4)),
    //                     'updated_at' => Carbon::now()->addMinutes(rand(1, 4)),
    //                     'creator_id' => 2,
    //                 ];
    //                 // Generate transaction code
    //                 $bankTransactionModel = new BankTransaction($bankTransaction);
    //                 $bankTransactionModel->save();

    //                 $confirmedEntry = BankBalance::accountWide($bankAccountId)
    //                     ->dateWide($bankTransactionModel->date) //get runing entry by date
    //                     ->whereStatus('confirmed')->latest()->first();

    //                 $runningEntry = BankBalance::accountWide($bankAccountId)
    //                     ->dateWide($bankTransactionModel->date) //get runing entry by date
    //                     ->whereStatus('running')->latest()->first();

    //                 $balance3 = BankBalance::updateOrCreate(
    //                     ['id' => $runningEntry?->id ?? null], //Where clause conditions here
    //                     [
    //                         'organization_id' => 1,
    //                         'bank_account_id' => $bankAccountId,
    //                         // 'bank_transaction_id' => $bankTransactionModel->id,
    //                         'date' => $date->toDateString(),
    //                         'balance' => $bankTransactionModel->balance,
    //                         'status' => 'running',
    //                         'remarks' => 'Running balance',
    //                         'created_at' => Carbon::now()->addMinutes(rand(1, 4)),
    //                         'updated_at' => Carbon::now()->addMinutes(rand(1, 4)),
    //                     ] // Columns that will be updated/created here
    //                 );

    //                 $balance3x = BankBalance::updateOrCreate(
    //                     ['id' => $confirmedEntry?->id ?? null], //Where clause conditions here
    //                     [
    //                         'organization_id' => 1,
    //                         'bank_account_id' => $bankAccountId,
    //                         // 'bank_transaction_id' => $bankTransactionModel->id,
    //                         'date' => $date->toDateString(),
    //                         'balance' => $bankTransactionModel->balance,
    //                         'status' => 'confirmed',
    //                         'remarks' => 'Ending balance',
    //                         'created_at' => Carbon::now()->addMinutes(rand(1, 4)),
    //                         'updated_at' => Carbon::now()->addMinutes(rand(1, 4)),
    //                     ]
    //                 );
    //             }
    //         }
    //     }
    // }

    public function run()
    {
        $organization = env('SEEDER_ORGANIZATION', 1);

        
        BankAccount::factory()->count(10)->organization($organization)->create();

        $bankAccountIds = BankAccount::select('id')->where('organization_id', $organization)->pluck('id');
        // BankTransaction::factory()->count(10)->organization($organization)->create();
        dump('Done first 10 Bank Account entries');
        
        $dates = CarbonPeriod::create(Carbon::now()->subDays(120), Carbon::now()->subDays(2));
        foreach ($dates as $date) {
            $prevBalance = [];
            $prevDate = $date->copy()->subDays(1);
            foreach ($bankAccountIds as $bankAccountId) {
                for ($i = 1; $i <= rand(2, 5); $i++) {
                    if ($i == 1) {
                        $prevBalance[$bankAccountId] = DB::table('bank_transactions')
                            ->where('bank_account_id', $bankAccountId)
                            ->where('date', $prevDate->toDateString())
                            ->latest('date')
                            ->orderBy('id', 'desc')
                            ->first()?->balance ?? 0;
                    } else {
                        $prevBalance[$bankAccountId] = DB::table('bank_transactions')
                            ->where('bank_account_id', $bankAccountId)
                            ->where('date', $date->toDateString())
                            ->latest('date')
                            ->orderBy('id', 'desc')
                            ->first()?->balance ?? 0;
                    }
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

                    BankTransaction::factory()->count(1)->organization($organization)->create([
                        'date' => $date->toDateString(),
                        'withdrawal' => $withdrawal,
                        'deposit' => $deposit,
                        'vat_input' => rand(1, 10000),
                        'vat_output' => rand(1, 10000),
                        'balance' => $balance,
                    ]);
                }
            }
        }
        dump('Done N entries');
    }
}
