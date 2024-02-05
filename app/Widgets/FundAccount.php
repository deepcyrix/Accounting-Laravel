<?php

namespace App\Widgets;

use App\Models\Funds\FundAccount as FundsFundAccount;
use App\Models\Funds\FundTransaction;

class FundAccount extends AbstractBaseWidget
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
        $currencySymbol = $this->getCurrencySymbol();

        $totalCount = FundsFundAccount::organizationWide()->count();
        $totalAmt = FundsFundAccount::organizationWide()->get()->sum(fn($fund) => $fund->latest_entry?->balance);

        $pettyCount = FundsFundAccount::organizationWide()->whereCategory('petty-cash')->count();
        $pettyAmt = FundsFundAccount::organizationWide()->whereCategory('petty-cash')->get()->sum(fn($fund) => $fund->latest_entry?->balance);

        $revolvingCount = FundsFundAccount::organizationWide()->whereCategory('revolving')->count();
        $revolvingAmt = FundsFundAccount::organizationWide()->whereCategory('revolving')->get()->sum(fn($fund) => $fund->latest_entry?->balance);

        $this->setLayout([
            [
                'icon' => 'ti-file-text',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Fund Account',
                'content' => monefy($totalAmt, $currencySymbol),
                'subheader' => "{$totalCount} entries"
            ],
            [
                'icon' => 'ti-coins',
                'iconbg' => 'bg-cyan-lt',
                'header' => 'Petty Cash Fund',
                'content' => monefy($pettyAmt, $currencySymbol),
                'subheader' => "{$pettyCount} entries"
            ],
            [
                'icon' => 'ti-cash',
                'iconbg' => 'bg-azure-lt',
                'header' => 'Revolving Fund',
                'content' => monefy($revolvingAmt, $currencySymbol),
                'subheader' => "{$revolvingCount} entries"
            ],
        ]);

        return view('widgets.fund_account', [
            'config' => $this->config,
            'layouts' => $this->getLayout()
        ]);
    }
}
