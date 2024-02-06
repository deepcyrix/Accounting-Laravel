<?php

namespace App\Widgets;

use App\Models\Outflows\CashVoucher as OutflowsCashVoucher;

class CashVoucher extends AbstractBaseWidget
{
    protected $config = [];

    public function run()
    {
        $totalCount = OutflowsCashVoucher::organizationWide()->count();
        $totalAmt = OutflowsCashVoucher::organizationWide()->get()->sum('total_amt');

        $draftCount = OutflowsCashVoucher::organizationWide()->whereStatus('draft')->count();
        $draftAmt = OutflowsCashVoucher::organizationWide()->whereStatus('draft')->get()->sum('total_amt');

        $submittedCount = OutflowsCashVoucher::organizationWide()->whereStatus('submitted')->count();
        $submittedAmt = OutflowsCashVoucher::organizationWide()->whereStatus('submitted')->get()->sum('total_amt');

        $uploadedCount = OutflowsCashVoucher::organizationWide()->whereStatus('uploaded')->count();
        $uploadedAmt = OutflowsCashVoucher::organizationWide()->whereStatus('uploaded')->get()->sum('total_amt');

        $approvedCount = OutflowsCashVoucher::organizationWide()->whereStatus('approved')->count();
        $approvedAmt = OutflowsCashVoucher::organizationWide()->whereStatus('approved')->get()->sum('total_amt');

        $this->setLayout([
            [
                'icon' => 'ti-file-text',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Cash Voucher',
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

        return view('widgets.cash_voucher', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
