<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Database\Eloquent\Model;

class SalesInvoices extends AbstractWidget
{
    protected $config = [];

    protected Model $model;

    public function run()
    {
        $this->model = new Invoice();

        $totalCount = Invoice::organizationWide()->whereCategory('sales')->count();

        $draftCount = $this->queryStatusCount('Draft');

        $sentCount = $this->queryStatusCount('Sent to Client');

        $partialCount = $this->queryStatusCount('Partially collected');

        $fullyCount = $this->queryStatusCount('Fully collected');

        $taxOnHandCount = $this->queryStatusCount('Tax Certificate on-hand');

        return view('widgets.sales_invoices', [
            'config' => $this->config,
            'totalCount' => $totalCount,
            'draftCount' => $draftCount,
            'sentCount' => $sentCount,
            'partialCount' => $partialCount,
            'fullyCount' => $fullyCount,
            'taxOnHandCount' => $taxOnHandCount,
        ]);
    }

    public function queryStatusCount(string $statusName): int
    {
        return Invoice::organizationWide()->whereCategory('sales')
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
