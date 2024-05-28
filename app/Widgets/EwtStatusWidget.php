<?php

namespace App\Widgets;

use App\Models\Outflows\PaymentBreakdown;
use Arrilot\Widgets\AbstractWidget;

class EwtStatusWidget extends AbstractWidget
{
    /**
     * The configuration array for the widget.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Get the name of the widget.
     *
     * @return string
     */
    public function name()
    {
        return 'EWT Status Widget';
    }

    /**
     * Get the widget's view.
     *
     * @return string
     */
    public function getView()
    {
        return 'widgets.ewt_status_widget';
    }

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run() 
    {
        $organizationId = auser()->active_organization_id;
        $allEwtStatuses = ['pending', 'received'];
        $ewtStatuses = collect($allEwtStatuses)
            ->map(function ($status) use ($organizationId) {
                $totalEwtAmount = PaymentBreakdown::where('ewt_status', $status)
                    ->whereHas('paymentRequest', function ($query) use ($organizationId) {
                        $query->where('organization_id', $organizationId);
                    })->sum('ewt_amt');
                $paymentBreakdown = new PaymentBreakdown();

                return [
                    'status' => $paymentBreakdown->statusDisplay($status),
                    'total_ewt_amount' => $totalEwtAmount,
                ];
            });

        return view('widgets.ewt_status_widget', [
            'ewtStatuses' => $ewtStatuses,
        ]);
    }
}
