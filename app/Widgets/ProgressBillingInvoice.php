<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Arrilot\Widgets\AbstractWidget;

class ProgressBillingInvoice extends AbstractWidget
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
        $total = Invoice::organizationWide()->whereCategory('progress-billing')->count();

        $draftCount = Invoice::organizationWide()->whereCategory('progress-billing')
        ->whereHas('statusFlags', function ($query) {
            $query->where('name', 'Draft');
        })->count();

        $sentCount = Invoice::organizationWide()->whereCategory('progress-billing')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Sent to client');
            })->count();

        $partiallyCollectedCount = Invoice::organizationWide()->whereCategory('progress-billing')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Partially collected');
            })->count();

        $fullyCollectedCount = Invoice::organizationWide()->whereCategory('progress-billing')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Fully collected');
            })->count();

        $taxCertCount = Invoice::organizationWide()->whereCategory('progress-billing')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Tax Certificate On-hand');
            })->count();

        return view('widgets.progress_billing_invoice', [
            'config' => $this->config,
            'total' => $total,
            'draftCount' => $draftCount,
            'sentCount' => $sentCount,
            'partiallyCollectedCount' => $partiallyCollectedCount,
            'fullyCollectedCount' => $fullyCollectedCount,
            'taxCertCount' => $taxCertCount
        ]);
    }
}
