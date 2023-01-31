<?php

namespace App\Widgets;

use App\Models\Outflows\CashAdvance;
use Arrilot\Widgets\AbstractWidget;

class caWidget extends AbstractWidget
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
        $total = CashAdvance::count();
        $drafts = CashAdvance::whereStatus('draft')->count();
        $submitted = CashAdvance::whereStatus('submitted')->count();
        $uploaded = CashAdvance::whereStatus('uploaded')->count();
        $uploadedx = CashAdvance::whereNotNull('attachment')->count();
        $liquidated = CashAdvance::whereStatus('liquidated')->count();
        $approved = CashAdvance::whereStatus('approved')->count();

        return view('widgets.ca_widget', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => $uploaded + $uploadedx,
            'liquidated' => $liquidated,
            'approved' => $approved,
        ]);
    }
}
