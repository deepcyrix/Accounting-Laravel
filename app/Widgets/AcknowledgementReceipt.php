<?php

namespace App\Widgets;

use App\Models\Inflows\AcknowledgementReceipt as InflowsAcknowledgementReceipt;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Database\Eloquent\Model;

class AcknowledgementReceipt extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    protected Model $model;

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $this->model = new InflowsAcknowledgementReceipt();

        $total = InflowsAcknowledgementReceipt::organizationWide()->count();

        $draftCount = $this->queryStatusCount('Draft');

        $pendingCount = $this->queryStatusCount('Pending');

        $receivedCount = $this->queryStatusCount('Received');

        $withFileCount = InflowsAcknowledgementReceipt::organizationWide()
            ->whereNotNull('uploaded_date')
            ->count();

        return view('widgets.acknowledgement_receipt', [
            'config' => $this->config,
            'total' => $total,
            'draftCount' => $draftCount,
            'pendingCount' => $pendingCount,
            'receivedCount' => $receivedCount,
            'withFileCount' => $withFileCount,
        ]);
    }

    public function queryStatusCount(string $statusName): int
    {
        return InflowsAcknowledgementReceipt::organizationWide()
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
