<?php

namespace App\Widgets;

use App\Models\Outflows\ProjectCashAdvance;

class ProjectCashAdvances extends AbstractBaseWidget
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
        $totalCount = ProjectCashAdvance::organizationWide()->count();
        $totalAmt = ProjectCashAdvance::organizationWide()->get()->sum('budget_amt');

        $draftCount = ProjectCashAdvance::organizationWide()->whereStatus('draft')->count();
        $draftAmt = ProjectCashAdvance::organizationWide()->whereStatus('draft')->get()->sum('budget_amt');

        $submittedCount = ProjectCashAdvance::organizationWide()->whereStatus('submitted')->count();
        $submittedAmt = ProjectCashAdvance::organizationWide()->whereStatus('submitted')->get()->sum('budget_amt');

        $uploadedCount = ProjectCashAdvance::organizationWide()->whereStatus('uploaded')->count();
        $uploadedAmt = ProjectCashAdvance::organizationWide()->whereStatus('uploaded')->get()->sum('budget_amt');

        $liquidatedCount = ProjectCashAdvance::organizationWide()->whereStatus('liquidated')->count();
        $liquidatedAmt = ProjectCashAdvance::organizationWide()->whereStatus('liquidated')->get()->sum('budget_amt');

        $approvedCount = ProjectCashAdvance::organizationWide()->whereStatus('approved')->count();
        $approvedAmt = ProjectCashAdvance::organizationWide()->whereStatus('approved')->get()->sum('budget_amt');

        $uploadedxCount = ProjectCashAdvance::organizationWide()->with('attachments')->get()
            ->loadMorphCount('mediable', [
                ProjectCashAdvance::class => ['cash_advances'],
            ])->count();
        $uploadedxAmt = ProjectCashAdvance::organizationWide()->with('attachments')->get()
            ->loadMorphCount('mediable', [
                ProjectCashAdvance::class => ['cash_advances'],
            ])->sum('budget_amt');

        $this->setLayout([
            [
                'icon' => 'ti-file-text',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Project Cash Advance',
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
                'icon' => 'ti-file-dots',
                'iconbg' => 'bg-orange-lt',
                'header' => 'Pending Liquidation',
                'content' => monefy($liquidatedAmt),
                'subheader' => "{$liquidatedCount} entries",
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-orange-lt',
                'header' => 'Liquidated',
                'content' => monefy($liquidatedAmt),
                'subheader' => "{$liquidatedCount} entries",
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-orange-lt',
                'header' => 'Closed',
                'content' => monefy($approvedAmt),
                'subheader' => "{$approvedCount} entries",
            ],
        ]);

        return view('widgets.project_cash_advances', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
