<?php

namespace App\Widgets;

use App\Models\Inflows\OtherInflow as InflowsOtherInflow;
use Arrilot\Widgets\AbstractWidget;

class OtherInflow extends AbstractWidget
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
        $total = InflowsOtherInflow::count();
        $draftCount = InflowsOtherInflow::whereStatus('draft')->count();
        $activeCount = InflowsOtherInflow::whereStatus('active')->count();
        $recievedCount = InflowsOtherInflow::whereStatus('received')->count();

        return view('widgets.other_inflow', [
            'config' => $this->config,
            'total' => $total,
            'draftCount' => $draftCount,
            'activeCount' => $activeCount,
            'receivedCount' => $recievedCount,
        ]);
    }
}
