<?php

namespace App\Widgets;

use App\Models\Outflows\CashVoucher as OutflowsCashVoucher;
use Arrilot\Widgets\AbstractWidget;

class CashVoucher extends AbstractWidget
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
        $total = OutflowsCashVoucher::organizationWide()->count();

        $drafts = OutflowsCashVoucher::organizationWide()->whereStatus('draft')->count();

        $submitted = OutflowsCashVoucher::organizationWide()->whereStatus('submitted')->count();

        $uploaded = OutflowsCashVoucher::organizationWide()->whereStatus('uploaded')->count();

        $approved = OutflowsCashVoucher::organizationWide()->whereStatus('approved')->count();

        return view('widgets.cash_voucher', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => $uploaded,
            'approved' => $approved,
        ]);
    }
}
