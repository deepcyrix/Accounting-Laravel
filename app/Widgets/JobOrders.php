<?php

namespace App\Widgets;

use App\Models\Inflows\SalesOrder;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Database\Eloquent\Model;

class JobOrders extends AbstractWidget
{
    protected $config = [];

    protected Model $model;

    public function run()
    {
        $this->model = new SalesOrder();

        $total = SalesOrder::organizationWide()->whereCategory('service')->count();

        $draftCount = $this->queryStatusCount('Draft');

        $sentCount = $this->queryStatusCount('Sent to Client');

        $approveCount = $this->queryStatusCount('Approved by client');

        $withInvoiceCount = $this->queryStatusCount('With sales invoice');

        $fulfilledCount = $this->queryStatusCount('Fulfilled');

        return view('widgets.job_orders', [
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
        return SalesOrder::organizationWide()->whereCategory('service')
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
