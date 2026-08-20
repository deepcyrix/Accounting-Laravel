<?php

namespace App\Widgets;

use App\Models\Outflows\CashAdvance;

class CashAdvances extends AbstractBaseWidget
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
        $totalCount = CashAdvance::organizationWide()->count();
        $totalAmt = CashAdvance::organizationWide()->sum('budget_amt');

        $draftCount = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })
            ->count();
        $draftAmt = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'draft');
            })->sum('budget_amt');

        $reviewCount = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })->count();
        $reviewAmt = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'review');
            })->sum('budget_amt');

        $submittedCount = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            })
            ->count();
        $submittedAmt = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'submitted');
            }
            )->sum('budget_amt');

        $uploadedCount = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })
            ->count();
        $uploadedAmt = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })
            ->sum('budget_amt');

        $postLiquidatedCount = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'post-liquidated');
            })
            ->count();
        $postLiquidatedAmt = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'post-liquidated');
            })
            ->sum('budget_amt');

        $liquidatedCount = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'liquidated');
            })
            ->count();
        $liquidatedAmt = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'liquidated');
            })
            ->sum('budget_amt');

        $approvedCount = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'approved');
            })
            ->count();
        $approvedAmt = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'approved');
            })
            ->sum('budget_amt');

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
                'icon' => 'ti-file-dots',
                'iconbg' => 'bg-orange-lt',
                'header' => 'Pending Liquidation',
                'content' => $this->formatNumber($uploadedAmt),
                'subheader' => "{$uploadedCount} entries",
                'url' => appendQueryParams(['status' => 'uploaded']),
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-primary-lt',
                'header' => 'Post Liquidation',
                'content' => $this->formatNumber($postLiquidatedAmt),
                'subheader' => "{$postLiquidatedCount} entries",
                'url' => appendQueryParams(['status' => 'post-liquidated']),
            ],
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-lime-lt',
                'header' => 'Liquidated',
                'content' => $this->formatNumber($liquidatedAmt),
                'subheader' => "{$liquidatedCount} entries",
                'url' => appendQueryParams(['status' => 'liquidated']),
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

        if (isApprovalPolicyEnabledForDocType('cash-advances')) {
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

        return view('widgets.cash_advances', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
