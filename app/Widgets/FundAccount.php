<?php

namespace App\Widgets;

use App\Models\Funds\FundAccount as FundsFundAccount;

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
        $totalCount = FundsFundAccount::organizationWide()->count();
        $totalAmt = FundsFundAccount::organizationWide()->get()->sum(fn ($fund) => $fund->latest_entry?->balance);

        $pettyCount = FundsFundAccount::organizationWide()->whereCategory('petty-cash')->count();
        $pettyAmt = FundsFundAccount::organizationWide()->whereCategory('petty-cash')->get()->sum(fn ($fund) => $fund->latest_entry?->balance);

        $revolvingCount = FundsFundAccount::organizationWide()->whereCategory('revolving')->count();
        $revolvingAmt = FundsFundAccount::organizationWide()->whereCategory('revolving')->get()->sum(fn ($fund) => $fund->latest_entry?->balance);

        $this->setLayout([
            [
                'icon' => 'ti-file-text',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Total Entries',
                'content' => $this->formatNumber($totalAmt),
                'subheader' => "{$totalCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
            [
                'icon' => 'ti-coins',
                'iconbg' => 'bg-cyan-lt',
                'header' => 'Petty Cash Fund',
                'content' => $this->formatNumber($pettyAmt),
                'subheader' => "{$pettyCount} entries",
                'url' => appendQueryParams(['status' => 'petty-cash']),
            ],
            [
                'icon' => 'ti-cash',
                'iconbg' => 'bg-azure-lt',
                'header' => 'Revolving Fund',
                'content' => $this->formatNumber($revolvingAmt),
                'subheader' => "{$revolvingCount} entries",
                'url' => appendQueryParams(['status' => 'revolving']),
            ],
        ]);

        return view('widgets.fund_account', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
