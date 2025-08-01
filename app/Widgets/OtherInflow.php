<?php

namespace App\Widgets;

use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Inflows\OtherInflow as InflowsOtherInflow;

class OtherInflow extends AbstractBaseWidget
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
        $totalCount = OtherInflowPeriod::organizationWide()->count();
        $totalAmt = OtherInflowPeriod::organizationWide()->sum('grand_total');

        $draftCount = OtherInflowPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Draft');
            })->count();
        $draftAmt = OtherInflowPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Draft');
            })->sum('grand_total');

        $activeCount = OtherInflowPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })->count();
        $activeAmt = OtherInflowPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })->sum('grand_total');

        $recievedCount = OtherInflowPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Received');
            })->count();
        $recievedAmt = OtherInflowPeriod::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Received');
            })->sum('grand_total');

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
                'url' => appendQueryParams(['status' => 'draft']),
            ],
            [
                'icon' => 'ti-rotate-clockwise-2',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'Ongoing',
                'content' => $this->formatNumber($activeAmt),
                'subheader' => "{$activeCount} entries",
                'url' => appendQueryParams(['status' => 'active']),
            ],
            [
                'icon' => 'ti-checkbox',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Completed',
                'content' => $this->formatNumber($recievedAmt),
                'subheader' => "{$recievedCount} entries",
                'url' => appendQueryParams(['status' => 'received']),
            ],
        ]);

        return view('widgets.other_inflow', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
