<?php

namespace App\Widgets;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Arrilot\Widgets\AbstractWidget;

class CashPositionWidgets extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $bankAccounts = BankAccount::organizationWide()->get();
        $bankAccounts_cnt = BankAccount::organizationWide()->count();
        $balances = 0;
        $withoutConfirmed = 0;
        foreach ($bankAccounts as $bankAccount) {
            $balances += $bankAccount->latest_entry->balance;
            if($bankAccount->latest_entry->status != 'confirmed') {
                $withoutConfirmed += 1;
            }
        }

        return view('widgets.cash_position_widgets', [
            'config' => $this->config,
            'bankAccounts_cnt' => $bankAccounts_cnt,
            'balances' => $balances,
            'withoutConfirmed' => $withoutConfirmed,
        ]);
    }
}
