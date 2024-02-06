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

        $sentCount = $this->queryStatusCount('Sent to Client');
        $sentAmt = $this->queryStatusAmt('Sent to Client');

        $partialCount = $this->queryStatusCount('Partially collected');
        $partialAmt = $this->queryStatusAmt('Partially collected');

        $fullyCount = $this->queryStatusCount('Fully collected');
        $fullyAmt = $this->queryStatusAmt('Fully collected');

        $taxOnHandCount = $this->queryStatusCount('Tax Certificate on-hand');
        $taxOnHandAmt = $this->queryStatusAmt('Tax Certificate on-hand');

        $this->setLayout([
            [
                'icon' => 'ti-file-description',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Sales Invoices',
                'content' => monefy($totalAmt),
                'subheader' => "{$totalCount} entries",
            ],
            [
                'icon' => 'ti-file-description',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Draft',
                'content' => monefy($draftAmt),
                'subheader' => "{$draftCount} entries",
            ],
            [
                'icon' => 'ti-send',
                'iconbg' => 'bg-cyan-lt',
                'header' => 'Sent to Client',
                'content' => monefy($sentAmt),
                'subheader' => "{$sentCount} entries",
            ],
            [
                'icon' => 'ti-progress-check',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'Partially Collected',
                'content' => monefy($partialAmt),
                'subheader' => "{$partialCount} entries",
            ],
            [
                'icon' => 'ti-circle-check',
                'iconbg' => 'bg-green-lt',
                'header' => 'Fully Collected',
                'content' => monefy($fullyAmt),
                'subheader' => "{$fullyCount} entries",
            ],

        ]);
        $taxLayout = [
            'icon' => 'ti-checkbox',
            'iconbg' => 'bg-azure-lt',
            'header' => 'Tax Cert On-Hand',
            'content' => monefy($taxOnHandAmt),
            'subheader' => "{$taxOnHandCount} entries",
        ];

        return view('widgets.service_invoice', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
            'taxLayout' => $taxLayout,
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
