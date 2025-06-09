<?php

namespace App\Widgets;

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
        // $totalCount = InflowsOtherInflow::organizationWide()->count();
        // $totalAmt = InflowsOtherInflow::organizationWide()->sum('total_expected_amt');

        // $draftCount = InflowsOtherInflow::organizationWide()->whereStatus('draft')->count();
        // $draftAmt = InflowsOtherInflow::organizationWide()->whereStatus('draft')->sum('total_expected_amt');

        // $activeCount = InflowsOtherInflow::organizationWide()->whereStatus('active')->count();
        // $activeAmt = InflowsOtherInflow::organizationWide()->whereStatus('active')->sum('total_expected_amt');

        // $recievedCount = InflowsOtherInflow::organizationWide()->whereStatus('received')->count();
        // $recievedAmt = InflowsOtherInflow::organizationWide()->whereStatus('received')->sum('total_expected_amt');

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
        //         'url' => appendQueryParams(['status' => 'received']),
        //     ],
        // ]);

        // return view('widgets.other_inflow', [
        //     'config' => $this->config,
        //     'layouts' => $this->getLayout(),
        // ]);
    }
}
