<?php

namespace App\Widgets;

use App\Models\Outflows\Voucher as OutflowsDisbursementVoucher;

class DisbursementVoucher extends AbstractBaseWidget
{
    protected $config = [];

    public function run()
    {
        $totalCount = OutflowsDisbursementVoucher::organizationWide()->count();
        $totalAmt = OutflowsDisbursementVoucher::organizationWide()->sum('total_amt');

        $draftCount = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })->count();
        $draftAmt = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })->sum('total_amt');

        $reviewCount = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })->count();
        $reviewAmt = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })->sum('total_amt');

        $submittedCount = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            })->count();
        $submittedAmt = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            })->sum('total_amt');

        $uploadedCount = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })->count();
        $uploadedAmt = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })->sum('total_amt');

        $approvedCount = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'approved');
            })->count();
        $approvedAmt = OutflowsDisbursementVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'approved');
            })
            ->sum('total_amt');

        $layouts = [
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
        ];

        if (isApprovalPolicyEnabledForDocType('vouchers')) {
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

        return view('widgets.disbursement_voucher', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
