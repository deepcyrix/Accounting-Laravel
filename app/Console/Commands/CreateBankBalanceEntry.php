<?php

namespace App\Console\Commands;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CreateBankBalanceEntry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bank-balances:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an entry in the bank_balances table if one does not exist for the previous day';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $accounts = BankAccount::all();
        foreach($accounts as $account){
            $startTransaction = $account->beginning_entry;
            $latestTransaction = $account->latest_entry;
            $latestDate = Carbon::parse($startTransaction->date);
            $currentDate = Carbon::now();

            while($latestDate->lessThanOrEqualTo($currentDate)){
                $latestDateFormatted = $latestDate->format('Y-m-d');

                $latestDatebalanceEntry = BankBalance::accountWide($account->id)
                    ->dateWide($latestDateFormatted)->get();
                if ($latestDatebalanceEntry->where('status','running')->count() > 1) {
                    foreach($latestDatebalanceEntry as $entry){
                        $entry->delete();
                    }
                }
                if ($latestDatebalanceEntry->count() == 0) {
                    $bb = BankBalance::create([
                            'organization_id' => $account->organization_id,
                            'bank_account_id' => $account->id,
                            'date' => $latestDateFormatted,
                            'balance' => $latestTransaction->balance,
                            'status' => 'confirmed',
                        ]);
                    $this->info('Bank balance history created for bank account ' . $account->bank_filter . ' on ' . $latestDate .' status is '. $bb->status);
                }
                $latestDate->addDays(1);
            }
        }
        // $accounts = BankAccount::all();
        // foreach ($accounts as $account) {
        //     $latestTransaction = $account->latest_transaction_entry;
        //     $latestDate = Carbon::parse($latestTransaction->date);
        //     $currentDate = Carbon::now();
        //     $latestDateFormatted = $latestDate->format('Y-m-d');

        //     while ($latestDate->lessThanOrEqualTo($currentDate)) {
        //         $latestDatebalanceEntry = BankBalance::accountWide($account->id)
        //             ->dateWide($latestDateFormatted)->first();
        //         if ($latestDatebalanceEntry) {
        //             if ($latestDatebalanceEntry->status == 'running') {
        //                 $latestDatebalanceEntry->delete();
        //                 $bb = BankBalance::create([
        //                     'organization_id' => $account->organization_id,
        //                     'bank_account_id' => $account->id,
        //                     'date' => $latestDateFormatted,
        //                     'balance' => $latestTransaction->balance,
        //                     'status' => 'running',
        //                 ]);
        //                 tracelog($bb, 'Bank balance history created for bank account ' . $account->bank_filter . ' on ' . $latestDate);
        //             } else {
        //                 //Don't do anything because it's already confirmed
        //             }
        //         }
        //         $latestDate->addDay(); //add day for next iteration
        //     }
        // }
    }
}
