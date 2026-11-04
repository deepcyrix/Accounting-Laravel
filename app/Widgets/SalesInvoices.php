<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SalesInvoices extends AbstractBaseWidget
{
    protected $config = [];

    protected Model $model;

    public function run()
    {
        $this->model = new Invoice();

        $totalCount = Invoice::organizationWide()->whereCategory('sales')->count();
        $totalAmt = Invoice::organizationWide()->whereCategory('sales')->sum('total');

        $draftCount = $this->queryStatusCount('Draft');
        $draftAmt = $this->queryStatusAmt('Draft');

        $reviewCount = $this->queryStatusCount('For Review');
        $reviewAmt = $this->queryStatusAmt('For Review');

        $forApproveCount = $this->queryStatusCount('For Approval');
        $forApproveAmt = $this->queryStatusAmt('For Approval');

        $approvedCount = $this->queryStatusCount('Approved');
        $approvedAmt = $this->queryStatusAmt('Approved');

        $sentCount = $this->queryStatusCount('Sent to client');
        $sentAmt = $this->queryStatusAmt('Sent to client');

        $generalQueryPartial = $this->generalQuery('Partially collected');

        $partialCount = $generalQueryPartial
            ->count();
        $partialAmt = $generalQueryPartial
            ->get()
            ->sum('paid_amount');

        // $partialCount = $this->queryStatusCount('Partially collected');
        // $partialAmt = $this->queryStatusAmt('Partially collected');

        $generalQueryTax = $this->generalQuery('Fully collected');
        $generalQueryFull = $this->generalQuery('Fully collected');

        $fullyCount = $generalQueryFull
            ->where('tax_code_id', null)
            ->count();
        $fullyAmt = $generalQueryFull
            ->where('tax_code_id', null)
            ->get()
            ->sum('paid_amount');

        $receiveCount = $generalQueryTax
            ->where('tax_code_id', '!=', null)
            ->count();
        $receiveAmt = $generalQueryTax
            ->where('tax_code_id', '!=', null)
            ->sum('ewt');

        $taxOnHandCount = $this->queryStatusCount('Tax Certificate on-hand');
        $taxOnHandAmt = $this->queryStatusAmt('Tax Certificate on-hand', 'ewt');

        $layouts = ([
            [
                'icon' => 'ti-file-description',
                'iconbg' => 'bg-blue-lt',
                'header' => 'Total Entries',
                'content' => $this->formatNumber($totalAmt),
                'subheader' => "{$totalCount} entries",
                'url' => appendQueryParams(['status' => null, 'is_tax_cert' => null]),
            ],
            [
                'icon' => 'ti-edit',
                'iconbg' => 'bg-muted-lt',
                'header' => 'Draft',
                'content' => $this->formatNumber($draftAmt),
                'subheader' => "{$draftCount} entries",
                'url' => appendQueryParams(['status' => 'Draft', 'is_tax_cert' => null]),
            ],
            [
                'icon' => 'ti-eye',
                'iconbg' => 'bg-red-lt',
                'header' => 'For Approval',
                'content' => $this->formatNumber($forApproveAmt),
                'subheader' => "{$forApproveCount} entries",
                'url' => appendQueryParams(['status' => 'For Approval', 'is_tax_cert' => null]),
            ],
            [
                'icon' => 'ti-thumb-up',
                'iconbg' => 'bg-purple-lt',
                'header' => 'Approved',
                'content' => $this->formatNumber($approvedAmt),
                'subheader' => "{$approvedCount} entries",
                'url' => appendQueryParams(['status' => 'Approved', 'is_tax_cert' => null]),
            ],
            [
                'icon' => 'ti-send',
                'iconbg' => 'bg-cyan-lt',
                'header' => 'Sent to Client',
                'content' => $this->formatNumber($sentAmt),
                'subheader' => "{$sentCount} entries",
                'url' => appendQueryParams(['status' => 'Sent to client', 'is_tax_cert' => null]),
            ],
            [
                'icon' => 'ti-progress-check',
                'iconbg' => 'bg-yellow-lt',
                'header' => 'Partially Collected',
                'content' => $this->formatNumber($partialAmt),
                'subheader' => "{$partialCount} entries",
                'url' => appendQueryParams(['status' => 'Partially collected', 'is_tax_cert' => null]),
            ],
            [
                'icon' => 'ti-circle-check',
                'iconbg' => 'bg-green-lt',
                'header' => 'Fully Collected',
                'content' => $this->formatNumber($fullyAmt),
                'subheader' => "{$fullyCount} entries",
                'url' => appendQueryParams(['status' => 'Fully collected', 'is_tax_cert' => 'no']),
            ],
            [
                'icon' => 'ti-file-certificate',
                'iconbg' => 'bg-warning-lt',
                'header' => 'Tax Cert Receivable',
                'content' => $this->formatNumber($receiveAmt),
                'subheader' => "{$receiveCount} entries",
                'url' => appendQueryParams(['status' => 'Tax certificate receivable', 'is_tax_cert' => 'yes']),
            ],
            [
                'icon' => 'ti-checkbox',
                'iconbg' => 'bg-azure-lt',
                'header' => 'Tax Cert On-Hand',
                'content' => $this->formatNumber($taxOnHandAmt),
                'subheader' => "{$taxOnHandCount} entries",
                'url' => appendQueryParams(['status' => 'Tax certificate on-hand', 'is_tax_cert' => null]),
            ],
        ]);

        if (isApprovalPolicyEnabledForDocType('sales-invoices')) {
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

        return view('widgets.sales_invoices', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }

    public function generalQuery(string $statusName)
    {
        return Invoice::organizationWide()
            ->whereCategory('sales')
            ->withSum('histories as paid_amount', 'collection_history_invoice.amount')
            ->where(function ($query) use ($statusName) {
                $query->whereHas('statusFlags', function ($q) use ($statusName) {
                    $q->where('name', $statusName)
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', $this->model->getTable().'.'.$this->model->getKeyName())
                                ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                        });
                });

                if ($statusName === 'Partially collected') {
                    $query->orWhere(function ($query) {
                        $query->whereHas('statusFlags', function ($q) {
                            $q->where('name', 'Tax certificate on-hand')
                                ->where('id', function ($q) {
                                    $q->selectRaw('MAX(id)')
                                        ->from('status_flags')
                                        ->whereColumn('flaggable_id', $this->model->getTable().'.'.$this->model->getKeyName())
                                        ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                                });
                        })
                            ->whereDoesntHave('statusFlags', function ($q) {
                                $q->where('name', 'Fully collected');
                            })
                            ->whereHas('statusFlags', function ($q) {
                                $q->where('name', 'Partially collected');
                            });
                    });
                }
            });
    }

    public function queryStatusCount(string $statusName): int
    {
        return Invoice::organizationWide()->whereCategory('sales')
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

    public function queryStatusAmt(string $statusName, $column_amount = 'total'): int
    {
        return Invoice::organizationWide()->whereCategory('sales')
            ->whereHas('statusFlags', function ($q) use ($statusName) {
                $q->where('name', $statusName)
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $this->model->getTable().'.'.$this->model->getKeyName())
                            ->where('status_flags.flaggable_type', $this->model->getMorphClass());
                    });
            })->sum($column_amount);
    }
}
