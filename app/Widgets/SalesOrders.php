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

        $totalCount = SalesOrder::organizationWide()->whereCategory('sales')->count();
        $totalAmt = SalesOrder::organizationWide()->whereCategory('sales')->sum('amount');

        $draftCount = $this->queryStatusCount('Draft');
        $draftAmt = $this->queryStatusAmt('Draft');

        $sentCount = $this->queryStatusCount('Sent to Client');
        $sentAmt = $this->queryStatusAmt('Sent to Client');

        $approveCount = $this->queryStatusCount('Approved by client');
        $approveAmt = $this->queryStatusAmt('Approved by client');

        $withInvoiceCount = $this->queryStatusCount('With sales invoice');
        $withInvoiceAmt = $this->queryStatusAmt('With sales invoice');

        $fulfilledCount = $this->queryStatusCount('Fulfilled');
        $fulfilledAmt = $this->queryStatusAmt('Fulfilled');

        return view('widgets.sales_orders', [
            'config' => $this->config,
            'totalCount' => $totalCount,
            'totalAmt' => $totalAmt,
            'draftCount' => $draftCount,
            'draftAmt' => $draftAmt,
            'sentCount' => $sentCount,
            'sentAmt' => $sentAmt,
            'approveCount' => $approveCount,
            'approveAmt' => $approveAmt,
            'withInvoiceCount' => $withInvoiceCount,
            'withInvoiceAmt' => $withInvoiceAmt,
            'fulfilledCount' => $fulfilledCount,
            'fulfilledAmt' => $fulfilledAmt,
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

    public function queryStatusAmt(string $statusName): int
    {
        $salesOrders = SalesOrder::organizationWide()->whereCategory('sales')
            ->whereHas('statusFlags', function ($q) use ($statusName) {
                $q->where('name', $statusName)
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $this->model->getTable() . '.' . $this->model->getKeyName())
                            ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                    });
            })->get();

        return $salesOrders->sum('amount');
    }
}
