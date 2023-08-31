<?php

namespace App\Widgets;

use App\Models\Outflows\PettyCashVoucher as OutflowsPettyCashVoucher;
use Arrilot\Widgets\AbstractWidget;

class PettyCashVoucher extends AbstractWidget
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
        $total = OutflowsPettyCashVoucher::organizationWide()->count();

        $drafts = OutflowsPettyCashVoucher::organizationWide()->whereStatus('draft')->count();

        $submitted = OutflowsPettyCashVoucher::organizationWide()->whereStatus('submitted')->count();

        $uploaded = OutflowsPettyCashVoucher::organizationWide()->whereStatus('uploaded')->count();

        $approved = OutflowsPettyCashVoucher::organizationWide()->whereStatus('approved')->count();

        return view('widgets.petty_cash_voucher', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => $uploaded,
            'approved' => $approved,
        ]);
    }
}
