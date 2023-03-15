<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;

class createBalanceEntryWithDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bank-balances:create-wd {date : The date for which to create the bank balance entry (YYYY-MM-DD)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an entry in the bank_balances table for the specified date if one does not exist';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $date = $this->argument('date');

        $accounts = BankAccount::all();
        foreach ($accounts as $account) {
            $previousBalance = BankBalance::where('bank_account_id', $account->id)
                ->where('date', $date)
                ->value('balance');

            if ($previousBalance === null) {
                $history = BankBalance::create([
                    'bank_account_id' => $account->id,
                    'date' => $date,
                    'balance' => $account->balance,
                    'status' => 'running',
                ]);

                if ($history->wasRecentlyCreated) {
                    $this->info('Bank balance history created for bank account #' . $account->code . ' on ' . $history->date);
                }
            }
        }
    }
}
