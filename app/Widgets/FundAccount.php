<?php

namespace App\Widgets;

use App\Models\Funds\FundAccount as FundsFundAccount;
use Arrilot\Widgets\AbstractWidget;

class FundAccount extends AbstractWidget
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
        $total = FundsFundAccount::organizationWide()->count();

        $primaryCurrency = FundsFundAccount::organizationWide()
            ->whereCurrencyId(auser()->organization?->currency?->id)
            ->get()
            ->sum(fn (FundsFundAccount $account) => $account->getLatestEntryAttribute()->balance);

        $secondaryCurrency = FundsFundAccount::organizationWide()
            ->whereCurrencyId(auser()->organization?->secondary?->id)
            ->get()
            ->sum(fn (FundsFundAccount $account) => $account->getLatestEntryAttribute()->balance);

        return view('widgets.fund_account', [
            'config' => $this->config,
            'total' => $total,
            'primary' => $primaryCurrency,
            'secondary' => $secondaryCurrency,
        ]);
    }
}
