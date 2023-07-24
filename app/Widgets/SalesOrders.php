<?php

namespace App\Widgets;

use App\Models\Inflows\SalesOrder;
use Arrilot\Widgets\AbstractWidget;

class SalesOrders extends AbstractWidget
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
        $total = SalesOrder::organizationWide()->whereCategory('sales')->count();
        $draftCount = SalesOrder::whereHas('statusFlags', function ($query) {
            $query->where('name', 'Draft');
        })->count();

        $sentCount = SalesOrder::organizationWide()->whereCategory('sales')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Sent to client');
            })->count();

        $approveCount = SalesOrder::organizationWide()->whereCategory('sales')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Approved by client');
            })->count();

        $withInvoiceCount = SalesOrder::organizationWide()->whereCategory('sales')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'With sales invoice');
            })->count();

        $fulfilledCount = SalesOrder::organizationWide()->whereCategory('sales')
            ->whereHas('statusFlags', function ($query) {
                $query->where('name', 'Fulfilled');
            })->count();

        return view('widgets.sales_orders', [
            'config' => $this->config,
            'total' => $total,
            'draftCount' => $draftCount,
            'sentCount' => $sentCount,
            'approveCount' => $approveCount,
            'withInvoiceCount' => $withInvoiceCount,
            'fulfilledCount' => $fulfilledCount,
        ]);
    }
}
