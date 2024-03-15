<?php

namespace App\Widgets;

use App\Models\Outflows\CashAdvance;

class CashAdvances extends AbstractBaseWidget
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
        $totalCount = CashAdvance::organizationWide()->count();
        $totalAmt = CashAdvance::organizationWide()->get()->sum('budget_amt');

        $draftCount = CashAdvance::organizationWide()->whereStatus('draft')->count();
        $draftAmt = CashAdvance::organizationWide()->whereStatus('draft')->get()->sum('budget_amt');

        $submittedCount = CashAdvance::organizationWide()->whereStatus('submitted')->count();
        $submittedAmt = CashAdvance::organizationWide()->whereStatus('submitted')->get()->sum('budget_amt');

        $uploadedCount = CashAdvance::organizationWide()->whereStatus('uploaded')->count();
        $uploadedAmt = CashAdvance::organizationWide()->whereStatus('uploaded')->get()->sum('budget_amt');

        $liquidatedCount = CashAdvance::organizationWide()->whereStatus('liquidated')->count();
        $liquidatedAmt = CashAdvance::organizationWide()->whereStatus('liquidated')->get()->sum('budget_amt');

        $approvedCount = CashAdvance::organizationWide()->whereStatus('approved')->count();
        $approvedAmt = CashAdvance::organizationWide()->whereStatus('approved')->get()->sum('budget_amt');

        $uploadedxCount = CashAdvance::organizationWide()->with('attachments')->get()
            ->loadMorphCount('mediable', [
                CashAdvance::class => ['cash_advances'],
            ])->count();
        $uploadedxAmt = CashAdvance::organizationWide()->with('attachments')->get()
            ->loadMorphCount('mediable', [
                CashAdvance::class => ['cash_advances'],
            ])->sum('budget_amt');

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
                'icon' => 'ti-edit',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Draft',
                'content' => $this->formatNumber($draftAmt),
                'subheader' => "{$draftCount} entries",
                'url' => appendQueryParams(['status' => 'draft']),
            ],
            [
                'icon' => 'ti-file-alert',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'For Approval',
                'content' => $this->formatNumber($submittedAmt),
                'subheader' => "{$submittedCount} entries",
                'url' => appendQueryParams(['status' => 'submitted']),
            ],
            [
                'icon' => 'ti-file-dots',
                'iconbg' => 'bg-orange-lt',
                'header' => 'Pending Liquidation',
                'content' => $this->formatNumber($uploadedAmt),
                'subheader' => "{$uploadedCount} entries",
                'url' => appendQueryParams(['status' => 'uploaded']),
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Liquidated',
                'content' => $this->formatNumber($liquidatedAmt),
                'subheader' => "{$liquidatedCount} entries",
                'url' => appendQueryParams(['status' => 'liquidated']),
            ],
            [
                'icon' => 'ti-file-check',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Closed',
                'content' => $this->formatNumber($approvedAmt),
                'subheader' => "{$approvedCount} entries",
                'url' => appendQueryParams(['status' => 'approved']),
            ],
        ]);

        return view('widgets.cash_advances', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
