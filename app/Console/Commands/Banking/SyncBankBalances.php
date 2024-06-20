<?php

namespace App\Console\Commands\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SyncBankBalances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:banking:sync-balances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create bank balance entries for all bank accounts';

    public function handle()
    {
        $accounts = BankAccount::all();

        foreach ($accounts as $account) {
            $this->updateAccountBalances($account);
        }

        $this->info('Bank balances updated successfully.');
    }

    private function updateAccountBalances($account)
    {
        $startTransaction = $account->beginning_entry;
        $latestDate = Carbon::parse($startTransaction->date);
        $currentDate = Carbon::now();

        while ($latestDate->lessThanOrEqualTo($currentDate)) {
            $latestDateFormatted = $latestDate->format('Y-m-d');
            $latestTransaction = $account->transactions()->where('date', '<=', $latestDateFormatted)
                ->latest('date')
                ->orderBy('level', 'desc')
                ->first();

            if (! $latestTransaction) {
                $latestTransaction = $account->balances()->where('date', '<=', $latestDateFormatted)
                    ->latest('date')->first();
            }

            $latestDatebalanceEntry = BankBalance::accountWide($account->id)
                ->dateWide($latestDateFormatted)->get();

            $countEntries = $latestDatebalanceEntry->where('status', 'running')->count();

            if ($countEntries >= 1) {
                foreach ($latestDatebalanceEntry->where('status', 'running') as $entry) {
                    $entry->delete();
                    $countEntries -= 1;
                }
            }

            if ($countEntries == 0) {
                $bb = BankBalance::create([
                    'organization_id' => $account->organization_id,
                    'bank_account_id' => $account->id,
                    'date' => $latestDateFormatted,
                    'balance' => $latestTransaction->balance,
                    'status' => 'running',
                ]);
            }

            $latestDate->addDays(1);
        }
    }
}
