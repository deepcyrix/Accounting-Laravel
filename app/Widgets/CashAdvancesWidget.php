<?php

namespace App\Widgets;

use App\Models\Outflows\CashAdvance;
use Arrilot\Widgets\AbstractWidget;

class CashAdvancesWidget extends AbstractWidget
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
        // $uploadedx = CashAdvance::attachments()->whereType('ff')->count();
        $liquidated = CashAdvance::whereStatus('liquidated')->count();
        $approved = CashAdvance::whereStatus('approved')->count();

        $uploadedx = CashAdvance::with('attachments')->get()
            ->loadMorphCount('mediable', [
                CashAdvance::class => ['cash_advances'],
            ])->count();

        return view('widgets.cash-advances', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => intval($uploaded) + intval($uploadedx),
            'liquidated' => $liquidated,
            'approved' => $approved,
        ]);
    }
}
