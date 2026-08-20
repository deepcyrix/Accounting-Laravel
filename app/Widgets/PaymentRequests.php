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
        $totalCountBuilder = PaymentRequest::organizationWide();
            // ->count();
        $totalCount = $this->builderStatusCount($totalCountBuilder, ['Draft', 'For Review', 'For Approval', 'Approved', 'Closed']);
        $totalAmtBuilder = PaymentRequest::organizationWide();
            // ->sum('total_amt');
        $totalAmt = $this->builderStatusSum($totalAmtBuilder, ['Draft', 'For Review', 'For Approval', 'Approved', 'Closed']);

        $draftCount = $this->queryStatusCount('Draft');
        $draftAmt = $this->queryStatusAmt('Draft');

        $reviewCount = $this->queryStatusCount('For Review');
        $reviewAmt = $this->queryStatusAmt('For Review');

        $printingCount = $this->queryStatusCount('For Approval');
        $printingAmt = $this->queryStatusAmt('For Approval');

        $approveCount = $this->queryStatusCount('Approved');
        $approveAmt = $this->queryStatusAmt('Approved');

        $closedCount = $this->queryStatusCount('Closed');
        $closedAmt = $this->queryStatusAmt('Closed');

        $reviewedCount = $this->queryStatusCount('Document Reviewed');
        $reviewedAmt = $this->queryStatusAmt('Document Reviewed');

        $withEwtCount = $this->queryStatusCount('EWT File Uploaded');
        $withEwtAmt = $this->queryStatusAmt('EWT File Uploaded');

        $layouts = [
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
                'url' => appendQueryParams(['status' => 'For Approval']),
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Approved',
                'content' => $this->formatNumber($approveAmt),
                'subheader' => "{$approveCount} entries",
                'url' => appendQueryParams(['status' => 'Approved']),
            ],
            [
                'icon' => 'ti-file-check',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Closed',
                'content' => $this->formatNumber($closedAmt),
                'subheader' => "{$closedCount} entries",
                'url' => appendQueryParams(['status' => 'Closed']),
            ],
        ];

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

        if (isApprovalPolicyEnabledForDocType('payment-requests')) {
            $layouts = array_merge(
                array_slice($layouts, 0, 2),
                [[
                    'icon' => 'ti-file-arrow-right',
                    'iconbg' => 'bg-primary-lt',
                    'header' => 'For Review',
                    'content' => $this->formatNumber($reviewAmt),
                    'subheader' => "{$reviewCount} entries",
                    'url' => appendQueryParams(['status' => 'For Review', 'is_tax_cert' => null]),
                ]],
                array_slice($layouts, 2)
            );
        }

        $this->setLayout($layouts);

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
                            ->whereColumn('flaggable_id', $this->model->getTable().'.'.$this->model->getKeyName())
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
                            ->whereColumn('flaggable_id', $this->model->getTable().'.'.$this->model->getKeyName())
                            ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                    });
            })->sum('total_amt');
    }

    protected function builderStatusCount($builder, array $statusNames): int
    {
        return $builder->whereHas('statusFlags', function ($q) use ($statusNames) {
            $q->whereIn('name', $statusNames)
                ->where('id', function ($q) {
                    $q->selectRaw('MAX(id)')
                        ->from('status_flags')
                        ->whereColumn('flaggable_id', $this->model->getTable().'.'.$this->model->getKeyName())
                        ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                });
        })->count();
    }

    protected function builderStatusSum($builder, array $statusNames): int
    {
        return $builder->whereHas('statusFlags', function ($q) use ($statusNames) {
            $q->whereIn('name', $statusNames)
                ->where('id', function ($q) {
                    $q->selectRaw('MAX(id)')
                        ->from('status_flags')
                        ->whereColumn('flaggable_id', $this->model->getTable().'.'.$this->model->getKeyName())
                        ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                });
        })->sum('total_amt');
    }
}
