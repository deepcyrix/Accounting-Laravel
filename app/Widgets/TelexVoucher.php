<?php

namespace App\Widgets;

use App\Models\Outflows\TelexVoucher as OutflowsTelexVoucher;
use Arrilot\Widgets\AbstractWidget;

class TelexVoucher extends AbstractWidget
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
        $total = OutflowsTelexVoucher::organizationWide()->count();

        $drafts = OutflowsTelexVoucher::organizationWide()->whereStatus('draft')->count();

        $submitted = OutflowsTelexVoucher::organizationWide()->whereStatus('submitted')->count();

        $uploaded = OutflowsTelexVoucher::organizationWide()->whereStatus('uploaded')->count();

        $approved = OutflowsTelexVoucher::organizationWide()->whereStatus('approved')->count();

        return view('widgets.telex_voucher', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => $uploaded,
            'approved' => $approved,
        ]);
    }
}
