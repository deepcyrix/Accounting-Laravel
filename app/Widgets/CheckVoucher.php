<?php

namespace App\Widgets;

use App\Models\Outflows\CheckVoucher as OutflowsCheckVoucher;
use Arrilot\Widgets\AbstractWidget;

class CheckVoucher extends AbstractWidget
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
        $total = OutflowsCheckVoucher::organizationWide()->count();

        $drafts = OutflowsCheckVoucher::organizationWide()->whereStatus('draft')->count();

        $submitted = OutflowsCheckVoucher::organizationWide()->whereStatus('submitted')->count();

        $uploaded = OutflowsCheckVoucher::organizationWide()->whereStatus('uploaded')->count();

        $approved = OutflowsCheckVoucher::organizationWide()->whereStatus('approved')->count();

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
