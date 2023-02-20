<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;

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
            $previousDay = BankBalance::where('bank_account_id', $account->id)
                ->orderBy('date', 'desc')
                ->value('date');

            if ($previousDay === null) {
                // If there is no confirmed balance history for this account, use yesterday's date as the previous day
                $previousDay = Carbon::yesterday()->toDateString();
            }

            $previousBalance = BankBalance::where('bank_account_id', $account->id)
                ->where('date', $previousDay)
                ->value('balance');

            if ($previousBalance !== null) {
                $history = BankBalance::create([
                    'bank_account_id' => $account->id,
                    'date' => $previousDay,
                    'balance' => $previousBalance,
                    'status' => 'running',
                ]);

                if ($history->wasRecentlyCreated) {
                    Log::notice('Bank balance history created for bank account #' . $account->code . ' on ' . $history->date);
                }
            }
        }
    }
}
