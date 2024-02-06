<?php

namespace App\Widgets;

use App\Models\Outflows\PettyCashVoucher as OutflowsPettyCashVoucher;

class PettyCashVoucher extends AbstractBaseWidget
{
    protected $config = [];

    public function run()
    {
        $totalCount = OutflowsPettyCashVoucher::organizationWide()->count();
        $totalAmt = OutflowsPettyCashVoucher::organizationWide()->get()->sum('total_amt');

        $draftCount = OutflowsPettyCashVoucher::organizationWide()->whereStatus('draft')->count();
        $draftAmt = OutflowsPettyCashVoucher::organizationWide()->whereStatus('draft')->get()->sum('total_amt');

        $submittedCount = OutflowsPettyCashVoucher::organizationWide()->whereStatus('submitted')->count();
        $submittedAmt = OutflowsPettyCashVoucher::organizationWide()->whereStatus('submitted')->get()->sum('total_amt');

        $uploadedCount = OutflowsPettyCashVoucher::organizationWide()->whereStatus('uploaded')->count();
        $uploadedAmt = OutflowsPettyCashVoucher::organizationWide()->whereStatus('uploaded')->get()->sum('total_amt');

        $approvedCount = OutflowsPettyCashVoucher::organizationWide()->whereStatus('approved')->count();
        $approvedAmt = OutflowsPettyCashVoucher::organizationWide()->whereStatus('approved')->get()->sum('total_amt');

        $this->setLayout([
            [
                'icon' => 'ti-file-text',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Petty Cash Voucher',
                'content' => monefy($totalAmt),
                'subheader' => "{$totalCount} entries",
            ],
            [
                'icon' => 'ti-edit',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Draft',
                'content' => monefy($draftAmt),
                'subheader' => "{$draftCount} entries",
            ],
            [
                'icon' => 'ti-file-alert',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'For Approval',
                'content' => monefy($submittedAmt),
                'subheader' => "{$submittedCount} entries",
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Approved',
                'content' => monefy($uploadedAmt),
                'subheader' => "{$uploadedCount} entries",
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-orange-lt',
                'header' => 'Closed',
                'content' => monefy($approvedAmt),
                'subheader' => "{$approvedCount} entries",
            ],
        ]);

        return view('widgets.petty_cash_voucher', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
