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
            $latestDate = Carbon::parse($startTransaction->date);
            $currentDate = Carbon::now();

            while($latestDate->lessThanOrEqualTo($currentDate)){
                $latestDateFormatted = $latestDate->format('Y-m-d');
                $latestTransaction = $account->balances()->where('date','<=',$latestDateFormatted)
                ->orderBy('status','desc')
                ->latest('date')->first();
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
                            'status' => 'running',
                        ]);
                        $this->info('Bank balance history created for bank account ' . $account->bank_filter . ' on ' . $latestDate .' status is '. $bb->status);
                }
                $latestDate->addDays(1);
            }
        }
    }
}
