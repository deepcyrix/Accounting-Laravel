<?php

namespace App\Widgets;

use App\Models\Banking\BankAccount as BankingBankAccount;
use App\Models\User;
use App\Utils\Money;
use Arrilot\Widgets\AbstractWidget;

class BankAccount extends AbstractWidget
{
    protected $config = [];

    public function run()
    {
        $total = BankingBankAccount::organizationWide()->count();
        $active = BankingBankAccount::organizationWide()->active()->count();

        $exchangeRate = Money::getRate(
            auser()->organization->getPrimaryCurrency(),
            auser()->organization->getSecondaryCurrency()
        );
        $primaryCurrency = BankingBankAccount::organizationWide()
            ->get()
            ->sum(fn (BankingBankAccount $account) => $account->getLatestEntryAttribute()->balance );

        $secondaryCurrency = BankingBankAccount::organizationWide()
            ->get()
            ->sum(function ($account) use ($exchangeRate) {
                return $account->getLatestEntryAttribute()->balance * $exchangeRate;
            });

        return view('widgets.bank_account', [
            'config' => $this->config,
            'total' => $total,
            'active' => $active,
            'primary' => $primaryCurrency,
            'secondary' => $secondaryCurrency
        ]);
    }
}
