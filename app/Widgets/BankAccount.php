<?php

namespace App\Widgets;

use App\Models\Banking\BankAccount as BankingBankAccount;

class BankAccount extends AbstractBaseWidget
{
    protected $config = [];

    public function run()
    {
        $currencySymbol = $this->getCurrencySymbol();

        $totalCount = BankingBankAccount::organizationWide()->count();
        $totalAmt = BankingBankAccount::organizationWide()->get()->sum(function ($bankAccount) {
            return $bankAccount->latest_entry?->balance ?? 0;
        });

        $activeCount = BankingBankAccount::organizationWide()->active()->count();
        $activeAmt = BankingBankAccount::organizationWide()->active()->get()->sum(function ($bankAccount) {
            return $bankAccount->latest_entry?->balance ?? 0;
        });

        $inactiveCount = BankingBankAccount::organizationWide()->inactive()->count();
        $inactiveAmt = BankingBankAccount::organizationWide()->inactive()->get()->sum(function ($bankAccount) {
            return $bankAccount->latest_entry?->balance ?? 0;
        });

        $closedCount = BankingBankAccount::organizationWide()->closed()->count();
        $closedAmt = BankingBankAccount::organizationWide()->closed()->get()->sum(function ($bankAccount) {
            return $bankAccount->latest_entry?->balance ?? 0;
        });

        $this->setLayout([
            [
                'icon' => 'ti-file-text',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Bank Account',
                'content' => monefy($totalAmt, $currencySymbol),
                'subheader' => "{$totalCount} entries",
            ],
            [
                'icon' => 'ti-square-check',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Active',
                'content' => monefy($activeAmt, $currencySymbol),
                'subheader' => "{$activeCount} entries",
            ],
            [
                'icon' => 'ti-zzz',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Inactive',
                'content' => monefy($inactiveAmt, $currencySymbol),
                'subheader' => "{$inactiveCount} entries",
            ],
            [
                'icon' => 'ti-circle-off',
                'iconbg' => 'bg-pink-lt',
                'header' => 'Closed',
                'content' => monefy($closedAmt, $currencySymbol),
                'subheader' => "{$closedCount} entries",
            ],
        ]);

        return view('widgets.bank_account', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
