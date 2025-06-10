<?php

namespace App\Widgets;

use App\Models\Outflows\BudgetAllocation;

class BudgetAllocationWidget extends AbstractBaseWidget
{
    protected $config = [];

    public function run()
    {
        // $totalCount = BudgetAllocation::organizationWide()->count();
        // $totalAmt = BudgetAllocation::organizationWide()->sum('total_amt');

        // $draftCount = BudgetAllocation::organizationWide()->whereStatus('draft')->count();
        // $draftAmt = BudgetAllocation::organizationWide()->whereStatus('draft')->sum('total_amt');

        // $activeCount = BudgetAllocation::organizationWide()->whereStatus('active')->count();
        // $activeAmt = BudgetAllocation::organizationWide()->whereStatus('active')->sum('total_amt');

        // $recievedCount = BudgetAllocation::organizationWide()->whereStatus('processed')->count();
        // $recievedAmt = BudgetAllocation::organizationWide()->whereStatus('processed')->sum('total_amt');

        // $this->setLayout([
        //     [
        //         'icon' => 'ti-file-description',
        //         'iconbg' => 'bg-blue-lt',
        //         'header' => 'Total Entries',
        //         'content' => $this->formatNumber($totalAmt),
        //         'subheader' => "{$totalCount} entries",
        //         'url' => appendQueryParams(['status' => null]),
        //     ],
        //     [
        //         'icon' => 'ti-edit',
        //         'iconbg' => 'bg-muted-lt',
        //         'header' => 'Draft',
        //         'content' => $this->formatNumber($draftAmt),
        //         'subheader' => "{$draftCount} entries",
        //         'url' => appendQueryParams(['status' => 'draft']),
        //     ],
        //     [
        //         'icon' => 'ti-rotate-clockwise-2',
        //         'iconbg' => 'bg-yellow-lt',
        //         'header' => 'Ongoing',
        //         'content' => $this->formatNumber($activeAmt),
        //         'subheader' => "{$activeCount} entries",
        //         'url' => appendQueryParams(['status' => 'active']),
        //     ],
        //     [
        //         'icon' => 'ti-checkbox',
        //         'iconbg' => 'bg-teal-lt',
        //         'header' => 'Completed',
        //         'content' => $this->formatNumber($recievedAmt),
        //         'subheader' => "{$recievedCount} entries",
        //         'url' => appendQueryParams(['status' => 'processed']),
        //     ],
        // ]);

        // return view('widgets.budget-allocations', [
        //     'config' => $this->config,
        //     'layouts' => $this->getLayout(),
        // ]);
    }
}
