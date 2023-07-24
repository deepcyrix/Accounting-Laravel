<?php

namespace App\Widgets;

use App\Models\Outflows\PaymentRequest;
use Arrilot\Widgets\AbstractWidget;

class PaymentRequests extends AbstractWidget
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
        $total = PaymentRequest::organizationWide()->count();
        $draftCount = PaymentRequest::whereHas('statusFlags', function ($query) {
            $query->where('name', 'Draft');
        })->count();

        $printingCount = PaymentRequest::organizationWide()
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'For Printing');
            })->count();

        $approveCount = PaymentRequest::organizationWide()
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Approved/Uploaded PDF');
            })->count();

        $closedCount = PaymentRequest::organizationWide()
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Closed');
            })->count();

        $reviewedCount = PaymentRequest::organizationWide()
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Document Reviewed');
            })->count();

        $withEwtCount = PaymentRequest::organizationWide()
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'EWT File Uploaded');
            })->count();

        return view('widgets.payment_requests', [
            'config' => $this->config,
            'total' => $total,
            'draftCount' => $draftCount,
            'printingCount' => $printingCount,
            'approveCount' => $approveCount,
            'closedCount' => $closedCount,
            'reviewedCount' => $reviewedCount,
            'withEwtCount' => $withEwtCount,
        ]);
    }
}
