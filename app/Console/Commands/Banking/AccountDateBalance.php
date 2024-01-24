<?php

namespace App\Console\Commands\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AccountDateBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:banking:create-balance {bank_account_id} {date : The date for which to create the bank balance entry (YYYY-MM-DD)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a bank balance entry for a bank account in a certain date';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $bankAccountId = $this->argument('bank_account_id');
        $date = $this->argument('date');

        $bankAccount = BankAccount::find($bankAccountId);
        if ($bankAccount) {
            $latestTransaction = $bankAccount->latest_transaction_entry;
            $latestDate = Carbon::parse($latestTransaction->date);
            $currentDate = Carbon::now();

            while ($latestDate->lessThanOrEqualTo($currentDate)) {
                $latestDatebalanceEntry = BankBalance::accountWide($bankAccountId)
                    ->dateWide($latestDate)->first();
                if ($latestDatebalanceEntry) {
                    $latestDatebalanceEntry->delete();
                }
                $bb = BankBalance::create([
                    'organization_id' => $bankAccount->organization_id,
                    'bank_account_id' => $bankAccountId,
                    'date' => $latestDate->format('Y-m-d'),
                    'balance' => $latestTransaction->balance,
                    'status' => 'running',
                ]);
                $latestDate->addDay();

                tracelog($bb, 'Bank balance history created for bank account ' . $bankAccount->bank_filter . ' on ' . $latestDate);
            }
        } else {
            $this->info('No bank account found.');
        }
    }
}
