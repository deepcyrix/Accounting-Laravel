<?php

namespace App\Widgets;

use App\Models\Inflows\SalesOrder;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Database\Eloquent\Model;

class SalesOrders extends AbstractWidget
{
    protected $config = [];

    protected Model $model;

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $this->model = new SalesOrder();

        $total = SalesOrder::organizationWide()->whereCategory('sales')->count();

        $draftCount = $this->queryStatusCount('Draft');

        $sentCount = $this->queryStatusCount('Sent to Client');

        $approveCount = $this->queryStatusCount('Approved by client');

        $withInvoiceCount = $this->queryStatusCount('With sales invoice');

        $fulfilledCount = $this->queryStatusCount('Fulfilled');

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

    public function queryStatusCount(string $statusName): int
    {
        return SalesOrder::organizationWide()->whereCategory('sales')
            ->whereHas('statusFlags', function ($q) use ($statusName) {
                $q->where('name', $statusName)
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $this->model->getTable() . '.' . $this->model->getKeyName())
                            ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                    });
            })->count();
    }
}
