<?php

namespace App\Widgets;

use App\Models\Outflows\PettyCashVoucher as OutflowsPettyCashVoucher;

class PettyCashVoucher extends AbstractBaseWidget
{
    protected $config = [];

    public function run()
    {
        $totalCount = OutflowsPettyCashVoucher::organizationWide()->count();
        $totalAmt = OutflowsPettyCashVoucher::organizationWide()->sum('total_amt');

        $draftCount = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })
            ->count();
        $draftAmt = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })->sum('total_amt');

        $reviewCount = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })
            ->count();
        $reviewAmt = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })
            ->sum('total_amt');

        $submittedCount = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            })->count();
        $submittedAmt = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            })->sum('total_amt');

        $uploadedCount = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })->count();
        $uploadedAmt = OutflowsPettyCashVoucher::organizationWide()->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })->sum('total_amt');

        $approvedCount = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'approved');
            })->count();
        $approvedAmt = OutflowsPettyCashVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'approved');
            })->sum('total_amt');

        $this->setLayout([
            [
                'icon' => 'ti-file-text',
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
                'url' => appendQueryParams(['status' => 'draft']),
            ],
            [
                'icon' => 'ti-file-arrow-right',
                'iconbg' => 'bg-primary-lt',
                'header' => 'For Review',
                'content' => $this->formatNumber($reviewAmt),
                'subheader' => "{$reviewCount} entries",
                'url' => appendQueryParams(['status' => 'review']),
            ],
            [
                'icon' => 'ti-file-alert',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'For Approval',
                'content' => $this->formatNumber($submittedAmt),
                'subheader' => "{$submittedCount} entries",
                'url' => appendQueryParams(['status' => 'submitted']),
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Approved',
                'content' => $this->formatNumber($uploadedAmt),
                'subheader' => "{$uploadedCount} entries",
                'url' => appendQueryParams(['status' => 'uploaded']),
            ],
            [
                'icon' => 'ti-file-check',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Closed',
                'content' => $this->formatNumber($approvedAmt),
                'subheader' => "{$approvedCount} entries",
                'url' => appendQueryParams(['status' => 'approved']),
            ],
        ]);

        return view('widgets.petty_cash_voucher', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
