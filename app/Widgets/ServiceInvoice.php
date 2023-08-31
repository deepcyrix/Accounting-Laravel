<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Arrilot\Widgets\AbstractWidget;

class ServiceInvoice extends AbstractWidget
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
        $total = Invoice::organizationWide()->whereCategory('service')->count();

        $draftCount = Invoice::organizationWide()->whereCategory('service')
        ->whereHas('statusFlags', function ($query) {
            $query->where('name', 'Draft');
        })->count();

        $sentCount = Invoice::organizationWide()->whereCategory('service')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Sent to client');
            })->count();

        $partiallyCollectedCount = Invoice::organizationWide()->whereCategory('service')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Partially collected');
            })->count();

        $fullyCollectedCount = Invoice::organizationWide()->whereCategory('service')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Fully collected');
            })->count();

        $taxCertCount = Invoice::organizationWide()->whereCategory('service')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Tax Certificate On-hand');
            })->count();

        return view('widgets.service_invoice', [
            'config' => $this->config,
            'total' => $total,
            'draftCount' => $draftCount,
            'sentCount' => $sentCount,
            'partiallyCollectedCount' => $partiallyCollectedCount,
            'fullyCollectedCount' => $fullyCollectedCount,
            'taxCertCount' => $taxCertCount,
        ]);
    }
}
