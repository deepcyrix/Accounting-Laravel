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
        foreach ($accounts as $account) {
            $latestTransaction = $account->beginning_entry;
            $latestDate = Carbon::parse($latestTransaction->date);
            $currentDate = Carbon::now();
            
            //dd($latestDate,$currentDate,$latestDateFormatted);
            while ($latestDate->lessThanOrEqualTo($currentDate)) {
                
                $latestDateFormatted = $latestDate->format('Y-m-d');
                
                $latestDatebalanceEntry = BankBalance::accountWide($account->id)
                    ->dateWide($latestDateFormatted)->where('status','running')->get();
                if ($latestDatebalanceEntry) {
                    if ($latestDatebalanceEntry->count() > 0) {
                        if ($latestDatebalanceEntry->count() > 1) {
                            foreach($latestDatebalanceEntry as $entry){
                                $entry->delete();
                            }
                        }
                        $bb = BankBalance::create([
                            'organization_id' => $account->organization_id,
                            'bank_account_id' => $account->id,
                            'date' => $latestDateFormatted,
                            'balance' => $latestTransaction->balance,
                            'status' => 'confirmed',
                        ]);
                        //tracelog($bb, 'Bank balance history created for bank account ' . $account->bank_filter . ' on ' . $latestDate);
                        $this->info('Bank balance history created for bank account ' . $account->bank_filter . ' on ' . $latestDate .' status is '. $bb->status);
                    } else {
                        //Don't do anything because it's already confirmed
                    }
                }
                $latestDate->addDay(1); //add day for next iteration
            }
        }
    }
}
