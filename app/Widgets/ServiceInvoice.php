<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Illuminate\Database\Eloquent\Model;

class ServiceInvoice extends AbstractBaseWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    protected Model $model;

    public function run()
    {
        $this->model = new Invoice();

        $totalCount = Invoice::organizationWide()->whereCategory('service')->count();
        $totalAmt = Invoice::organizationWide()->whereCategory('service')->get()->sum('total');

        $draftCount = $this->queryStatusCount('Draft');
        $draftAmt = $this->queryStatusAmt('Draft');

        $sentCount = $this->queryStatusCount('Sent to client');
        $sentAmt = $this->queryStatusAmt('Sent to client');

        $partialCount = $this->queryStatusCount('Partially collected');
        $partialAmt = $this->queryStatusAmt('Partially collected');

        $fullyCount = $this->queryStatusCount('Fully collected');
        $fullyAmt = $this->queryStatusAmt('Fully collected');

        $taxOnHandCount = $this->queryStatusCount('Tax certificate on-hand');
        $taxOnHandAmt = $this->queryStatusAmt('Tax certificate on-hand');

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
                'icon' => 'ti-progress-check',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'Partially Collected',
                'content' => $this->formatNumber($partialAmt),
                'subheader' => "{$partialCount} entries",
                'url' => appendQueryParams(['status' => 'Partially collected']),
            ],
            [
                'icon' => 'ti-circle-check',
                'iconbg' => 'bg-green-lt',
                'header' => 'Fully Collected',
                'content' => $this->formatNumber($fullyAmt),
                'subheader' => "{$fullyCount} entries",
                'url' => appendQueryParams(['status' => 'Fully collected']),
            ],
            [
                'icon' => 'ti-checkbox',
                'iconbg' => 'bg-azure-lt',
                'header' => 'Tax Cert On-Hand',
                'content' => $this->formatNumber($taxOnHandAmt),
                'subheader' => "{$taxOnHandCount} entries",
                'url' => appendQueryParams(['status' => 'Tax certificate on-hand']),
            ],
        ]);

        return view('widgets.service_invoice', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }

    public function queryStatusCount(string $statusName): int
    {
        return Invoice::organizationWide()->whereCategory('service')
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
        return Invoice::organizationWide()->whereCategory('service')
            ->whereHas('statusFlags', function ($q) use ($statusName) {
                $q->where('name', $statusName)
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $this->model->getTable() . '.' . $this->model->getKeyName())
                            ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                    });
            })->get()->sum('total');
    }
}
