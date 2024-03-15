<?php

namespace App\Widgets;

use App\Models\Outflows\PaymentRequest;
use Illuminate\Database\Eloquent\Model;

class PaymentRequests extends AbstractBaseWidget
{
    protected $config = [];

    protected Model $model;

    public function run()
    {
        $this->model = new PaymentRequest();
        $totalCount = PaymentRequest::organizationWide()->count();
        $totalAmt = PaymentRequest::organizationWide()->get()->sum('total_amt');

        $draftCount = $this->queryStatusCount('Draft');
        $draftAmt = $this->queryStatusAmt('Draft');

        $printingCount = $this->queryStatusCount('For Printing');
        $printingAmt = $this->queryStatusAmt('For Printing');

        $approveCount = $this->queryStatusCount('Approved/Uploaded PDF');
        $approveAmt = $this->queryStatusAmt('Approved/Uploaded PDF');

        $closedCount = $this->queryStatusCount('Closed');
        $closedAmt = $this->queryStatusAmt('Closed');

        $reviewedCount = $this->queryStatusCount('Document Reviewed');
        $reviewedAmt = $this->queryStatusAmt('Document Reviewed');

        $withEwtCount = $this->queryStatusCount('EWT File Uploaded');
        $withEwtAmt = $this->queryStatusAmt('EWT File Uploaded');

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
                'icon' => 'ti-edit',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Draft',
                'content' => $this->formatNumber($draftAmt),
                'subheader' => "{$draftCount} entries",
                'url' => appendQueryParams(['status' => 'Draft']),
            ],
            [
                'icon' => 'ti-file-alert',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'For Approval',
                'content' => $this->formatNumber($printingAmt),
                'subheader' => "{$printingCount} entries",
                'url' => appendQueryParams(['status' => 'For Printing']),
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Approved',
                'content' => $this->formatNumber($approveAmt),
                'subheader' => "{$approveCount} entries",
                'url' => appendQueryParams(['status' => 'Approved/Uploaded PDF']),
            ],
            [
                'icon' => 'ti-file-check',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Closed',
                'content' => $this->formatNumber($closedAmt),
                'subheader' => "{$closedCount} entries",
                'url' => appendQueryParams(['status' => 'Closed']),
            ],
        ]);

        $deepLayouts = [
            [
                'icon' => 'ti-file-check',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Doc Reviewed',
                'content' => $this->formatNumber($reviewedAmt),
                'subheader' => "{$reviewedCount} entries",
                'url' => appendQueryParams(['status' => 'Document Reviewed']),
            ],
            [
                'icon' => 'ti-file-check',
                'iconbg' => 'bg-teal-lt',
                'header' => 'With EWT File',
                'content' => $this->formatNumber($withEwtAmt),
                'subheader' => "{$withEwtCount} entries",
                'url' => appendQueryParams(['status' => 'EWT File Uploaded']),
            ],
        ];

        return view('widgets.payment_requests', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
            'deepLayouts' => $deepLayouts,
        ]);
    }

    protected function queryStatusCount($statusName): int
    {
        return PaymentRequest::organizationWide()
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

    protected function queryStatusAmt($statusName): int
    {
        return PaymentRequest::organizationWide()
            ->whereHas('statusFlags', function ($q) use ($statusName) {
                $q->where('name', $statusName)
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $this->model->getTable() . '.' . $this->model->getKeyName())
                            ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                    });
            })->get()->sum('total_amt');
    }
}
