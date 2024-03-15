<?php

namespace App\Widgets;

use App\Models\Inflows\SalesOrder;
use Illuminate\Database\Eloquent\Model;

class SalesOrders extends AbstractBaseWidget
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

        $sentCount = $this->queryStatusCount('Sent to client');
        $sentAmt = $this->queryStatusAmt('Sent to client');

        $approveCount = $this->queryStatusCount('Approved by client');
        $approveAmt = $this->queryStatusAmt('Approved by client');

        $withInvoiceCount = $this->queryStatusCount('With sales invoice');
        $withInvoiceAmt = $this->queryStatusAmt('With sales invoice');

        $fulfilledCount = $this->queryStatusCount('Fulfilled');
        $fulfilledAmt = $this->queryStatusAmt('Fulfilled');

        $this->setLayout([
            [
                'icon' => 'ti-file-description',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Total Entries',
                'content' => $this->formatNumber($totalAmt),
                'subheader' => "{$totalCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
            [
                'icon' => 'ti-file-description',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Draft',
                'content' => $this->formatNumber($draftAmt),
                'subheader' => "{$draftCount} entries",
                'url' => appendQueryParams(['status' => 'Draft']),
            ],
            [
                'icon' => 'ti-send',
                'iconbg' => 'bg-cyan-lt',
                'header' => 'Sent to Client',
                'content' => $this->formatNumber($sentAmt),
                'subheader' => "{$sentCount} entries",
                'url' => appendQueryParams(['status' => 'Sent to client']),
            ],
            [
                'icon' => 'ti-user-check',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Approved by Client',
                'content' => $this->formatNumber($approveAmt),
                'subheader' => "{$approveCount} entries",
                'url' => appendQueryParams(['status' => 'Approved by client']),
            ],
            [
                'icon' => 'ti-files',
                'iconbg' => 'bg-azure-lt',
                'header' => 'With Invoice',
                'content' => $this->formatNumber($withInvoiceAmt),
                'subheader' => "{$withInvoiceCount} entries",
                'url' => appendQueryParams(['status' => 'With sales invoice']),
            ],
            [
                'icon' => 'ti-checkbox',
                'iconbg' => 'bg-green-lt',
                'header' => 'Fulfilled',
                'content' => $this->formatNumber($fulfilledAmt),
                'subheader' => "{$fulfilledCount} entries",
                'url' => appendQueryParams(['status' => 'Fulfilled']),
            ],
        ]);

        return view('widgets.sales_orders', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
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
