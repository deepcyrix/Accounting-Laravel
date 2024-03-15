<?php

namespace App\Widgets;

use App\Models\Inflows\SalesOrder;
use Illuminate\Database\Eloquent\Model;

class JobOrders extends AbstractBaseWidget
{
    protected $config = [];

    protected Model $model;

    public function run()
    {
        $this->model = new SalesOrder();

        $totalCount = SalesOrder::organizationWide()->whereCategory('service')->count();
        $totalAmt = SalesOrder::organizationWide()->whereCategory('service')->get()->sum('amount');

        $draftCount = $this->queryStatus('Draft')->count();
        $draftAmt = $this->queryStatus('Draft')->get()->sum('amount');

        $sentCount = $this->queryStatus('Sent to client')->count();
        $sentAmt = $this->queryStatus('Sent to client')->get()->sum('amount');

        $approveCount = $this->queryStatus('Approved by client')->count();
        $approveAmt = $this->queryStatus('Approved by client')->get()->sum('amount');

        $withInvoiceCount = $this->queryStatus('With service invoice')->count();
        $withInvoiceAmt = $this->queryStatus('With service invoice')->get()->sum('amount');

        $fulfilledCount = $this->queryStatus('Served')->count();
        $fulfilledAmt = $this->queryStatus('Served')->get()->sum('amount');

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
                'url' => appendQueryParams(['status' => 'With service invoice']),
            ],
            [
                'icon' => 'ti-checkbox',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Served',
                'content' => $this->formatNumber($fulfilledAmt),
                'subheader' => "{$fulfilledCount} entries",
                'url' => appendQueryParams(['status' => 'Served']),
            ],
        ]);

        return view('widgets.job_orders', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }

    public function queryStatus(string $statusName)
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
            });
    }
}
