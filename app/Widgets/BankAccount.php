<?php

namespace App\Widgets;

use App\Models\Banking\BankAccount as BankingBankAccount;
use Arrilot\Widgets\AbstractWidget;

class BankAccount extends AbstractWidget
{
    protected $config = [];

    public function run()
    {
        $total = BankingBankAccount::organizationWide()->count();
        $active = BankingBankAccount::organizationWide()->active()->count();
        $inactive = BankingBankAccount::organizationWide()->inactive()->count();
        $closed = BankingBankAccount::organizationWide()->closed()->count();

        $primaryCurrency = BankingBankAccount::organizationWide()
            ->whereCurrencyId(auser()->organization?->currency?->id)
            ->get()
            ->sum(fn (BankingBankAccount $account) => $account->getLatestEntryAttribute()?->balance);

        $secondaryCurrency = BankingBankAccount::organizationWide()
            ->whereCurrencyId(auser()->organization?->secondary?->id)
            ->get()
            ->sum(fn (BankingBankAccount $account) => $account->getLatestEntryAttribute()?->balance);

        return view('widgets.bank_account', [
            'config' => $this->config,
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'closed' => $closed,
            'primary' => $primaryCurrency,
            'secondary' => $secondaryCurrency,
        ]);
    }
}
