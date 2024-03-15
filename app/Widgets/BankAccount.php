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
                'header' => 'Total Accounts',
                'content' => $this->formatNumber($totalAmt, $currencySymbol),
                'subheader' => "$totalCount account" . ($totalCount > 1 ? 's' : ''),
                'url' => appendQueryParams(['status' => null]),
            ],
            [
                'icon' => 'ti-square-check',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Active',
                'content' => $this->formatNumber($activeAmt, $currencySymbol),
                'subheader' => "$activeCount account" . ($activeCount > 1 ? 's' : ''),
                'url' => appendQueryParams(['status' => 'active']),
            ],
            [
                'icon' => 'ti-zzz',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Inactive',
                'content' => $this->formatNumber($inactiveAmt, $currencySymbol),
                'subheader' => "$inactiveCount account" . ($inactiveCount > 1 ? 's' : ''),
                'url' => appendQueryParams(['status' => 'inactive']),
            ],
            [
                'icon' => 'ti-circle-off',
                'iconbg' => 'bg-danger-lt',
                'header' => 'Closed',
                'content' => $this->formatNumber($closedAmt, $currencySymbol),
                'subheader' => "$closedCount account" . ($closedCount > 1 ? 's' : ''),
                'url' => appendQueryParams(['status' => 'closed']),
            ],
        ]);

        return view('widgets.bank_account', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
