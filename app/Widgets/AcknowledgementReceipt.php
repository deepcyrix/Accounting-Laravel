<?php

namespace App\Widgets;

use App\Models\Inflows\AcknowledgementReceipt as InflowsAcknowledgementReceipt;
use Illuminate\Database\Eloquent\Model;

class AcknowledgementReceipt extends AbstractBaseWidget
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

        $totalCount = InflowsAcknowledgementReceipt::organizationWide()->count();
        $totalAmt = InflowsAcknowledgementReceipt::organizationWide()->get()->sum('amount');

        $draftCount = $this->queryStatusCount('Draft');
        $draftAmt = $this->queryStatusAmt('Draft');

        $pendingCount = $this->queryStatusCount('Pending');
        $pendingAmt = $this->queryStatusAmt('Pending');

        $receivedCount = $this->queryStatusCount('Received');
        $receivedAmt = $this->queryStatusAmt('Received');

        $withFileCount = InflowsAcknowledgementReceipt::organizationWide()
            ->whereNotNull('uploaded_date')
            ->count();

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
                'icon' => 'ti-rotate-clockwise-2',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'Pending Supporting Doc',
                'content' => $this->formatNumber($pendingAmt),
                'subheader' => "{$pendingCount} entries",
                'url' => appendQueryParams(['status' => 'Pending']),
            ],
            [
                'icon' => 'ti-login',
                'iconbg' => 'bg-green-lt',
                'header' => 'Received',
                'content' => $this->formatNumber($receivedAmt),
                'subheader' => "{$receivedCount} entries",
                'url' => appendQueryParams(['status' => 'Received']),
            ],
        ]);

        return view('widgets.acknowledgement_receipt', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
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

    public function queryStatusAmt(string $statusName): int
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
            })->get()->sum('amount');
    }
}
