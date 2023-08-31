<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Database\Eloquent\Model;

class ProgressBillingInvoice extends AbstractWidget
{
    protected $config = [];

    protected Model $model;

    public function run()
    {
        $this->model = new Invoice();

        $total = Invoice::organizationWide()->whereCategory('progress-billing')->count();

        $draftCount = $draftCount = $this->queryStatusCount('Draft');

        $sentCount = $this->queryStatusCount('Sent to Client');

        $partiallyCollectedCount = $this->queryStatusCount('Partially collected');

        $fullyCollectedCount = $this->queryStatusCount('Fully collected');

        $taxCertCount = $this->queryStatusCount('Tax Certificate On-hand');

        return view('widgets.progress_billing_invoice', [
            'config' => $this->config,
            'total' => $total,
            'draftCount' => $draftCount,
            'sentCount' => $sentCount,
            'partiallyCollectedCount' => $partiallyCollectedCount,
            'fullyCollectedCount' => $fullyCollectedCount,
            'taxCertCount' => $taxCertCount,
        ]);
    }

    public function queryStatusCount(string $statusName): int
    {
        return Invoice::organizationWide()->whereCategory('progress-billing')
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
