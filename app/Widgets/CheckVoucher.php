<?php

namespace App\Widgets;

use App\Models\Outflows\CheckVoucher as OutflowsCheckVoucher;

class CheckVoucher extends AbstractBaseWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $totalCount = OutflowsCheckVoucher::organizationWide()->count();
        $totalAmt = OutflowsCheckVoucher::organizationWide()->sum('total_amt');

        $draftCount = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })
            ->count();
        $draftAmt = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })->sum('total_amt');

        $reviewCount = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })
            ->count();
        $reviewAmt = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })
            ->sum('total_amt');

        $submittedCount = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            })
            ->count();
        $submittedAmt = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            })
            ->sum('total_amt');

        $uploadedCount = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })
            ->count();
        $uploadedAmt = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })
            ->sum('total_amt');

        $approvedCount = OutflowsCheckVoucher::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'approved');
            })
            ->count();
        $approvedAmt = OutflowsCheckVoucher::organizationWide()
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

        if (isApprovalPolicyEnabledForDocType('check-vouchers')) {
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

        return view('widgets.check_voucher', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
