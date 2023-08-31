<?php

namespace App\Widgets;

use App\Models\Inflows\AcknowledgementReceipt as InflowsAcknowledgementReceipt;
use Arrilot\Widgets\AbstractWidget;

class AcknowledgementReceipt extends AbstractWidget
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
        $total = InflowsAcknowledgementReceipt::organizationWide()->count();

        $pendingCount = InflowsAcknowledgementReceipt::organizationWide()
            ->whereNull('received_date')
            ->count();

        $recievedCount = InflowsAcknowledgementReceipt::organizationWide()
            ->whereNotNull('received_date')
            ->count();

        $withFileCount = InflowsAcknowledgementReceipt::organizationWide()
            ->whereNotNull('uploaded_date')
            ->count();

        return view('widgets.acknowledgement_receipt', [
            'config' => $this->config,
            'total' => $total,
            'pendingCount' => $pendingCount,
            'recievedCount' => $recievedCount,
            'withFileCount' => $withFileCount,
        ]);
    }
}
