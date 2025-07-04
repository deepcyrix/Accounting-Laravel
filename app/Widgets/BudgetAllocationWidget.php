<?php

namespace App\Widgets;

use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;

class BudgetAllocationWidget extends AbstractBaseWidget
{
    protected $config = [];

    public function run()
    {
        $totalCount = BudgetAllocationPeriod::organizationWide()->count();
        $totalAmt = BudgetAllocationPeriod::organizationWide()->sum('grand_total');

        $draftCount = BudgetAllocationPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Draft');
            })
            ->count();
        $draftAmt = BudgetAllocationPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Draft');
            })->sum('grand_total');

        $activeCount = BudgetAllocationPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->count();
        $activeAmt = BudgetAllocationPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->sum('grand_total');

        $recievedCount = BudgetAllocationPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Processed');
            })
            ->count();
        $recievedAmt = BudgetAllocationPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Processed');
            })
            ->sum('grand_total');

        $this->setLayout([
            [
                'icon' => 'ti-file-description',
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
                'url' => appendQueryParams(['status' => 'Draft']),
            ],
            [
                'icon' => 'ti-rotate-clockwise-2',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'Ongoing',
                'content' => $this->formatNumber($activeAmt),
                'subheader' => "{$activeCount} entries",
                'url' => appendQueryParams(['status' => 'Active']),
            ],
            [
                'icon' => 'ti-checkbox',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Completed',
                'content' => $this->formatNumber($recievedAmt),
                'subheader' => "{$recievedCount} entries",
                'url' => appendQueryParams(['status' => 'Processed']),
            ],
        ]);

        return view('widgets.budget-allocations', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
