<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Database\Eloquent\Model;

class BankTransaction extends AbstractBaseWidget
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
        $salesQuery = $this->queryInvoice(['Fully collected', 'Tax certificate on-hand'], 'sales');
        
        $salesFiltered = $salesQuery
            ->get()
            ->filter(function($query){
                return $query->bankTransactions->count() == 0 || $query->bankTransactions->sum('pivot.allocated_amount') - $query->getAmount() != 0;
            })
            ->map(function($transaction){
                return [
                    'amount' => $transaction->getAmount(),
                    'outstanding_amount' => $transaction->getOutstandingAmount(),
                    'allocated_amount' => $transaction->getAllocatedAmount(),
                ];
            });
        $salesInvoiceCount = $salesFiltered
            ->count();
        $salesInvoiceTotal = $salesFiltered->sum('amount') - $salesFiltered->sum('allocated_amount');

        $serviceQuery = $this->queryInvoice(['Fully collected', 'Tax certificate on-hand'], 'service');
        $serviceFiltered = $serviceQuery
            ->get()
            ->filter(function($query){
                return $query->bankTransactions->count() == 0 || $query->bankTransactions->sum('pivot.allocated_amount') - $query->getAmount() != 0;
            })
            ->map(function($transaction){
                return [
                    'amount' => $transaction->getAmount(),
                    'outstanding_amount' => $transaction->getOutstandingAmount(),
                    'allocated_amount' => $transaction->getAllocatedAmount(),
                ];
            });
        $serviceInvoiceCount = $serviceFiltered
            ->count();
        $serviceInvoiceTotal = $serviceFiltered->sum('amount') - $serviceFiltered->sum('allocated_amount');

        $progressBillingInvoiceQuery = $this->queryInvoice(['Fully collected', 'Tax certificate on-hand'], 'progress-billing');
        $progressBillingFiltered = $progressBillingInvoiceQuery
            ->get()
            ->filter(function($query){
                return $query->bankTransactions->count() == 0 || $query->bankTransactions->sum('pivot.allocated_amount') - $query->getAmount() != 0;
            })
            ->map(function($transaction){
                return [
                    'amount' => $transaction->getAmount(),
                    'outstanding_amount' => $transaction->getOutstandingAmount(),
                    'allocated_amount' => $transaction->getAllocatedAmount(),
                ];
            });
        $progressBillingInvoiceCount = $progressBillingFiltered->count();
        $progressBillingInvoiceTotal = $progressBillingFiltered->sum('amount') - $progressBillingFiltered->sum('allocated_amount');

        $otherInflowQuery = $this->queryOtherInflow('Received');
        $otherInflowFiltered = $otherInflowQuery
            ->get()
            ->filter(function($query){
                return $query->bankTransactions->count() == 0 || $query->bankTransactions->sum('pivot.allocated_amount') - $query->getAmount() != 0;
            })
            ->map(function($transaction){
                return [
                    'amount' => $transaction->getAmount(),
                    'outstanding_amount' => $transaction->getOutstandingAmount(),
                    'allocated_amount' => $transaction->getAllocatedAmount(),
                ];
            });
        $otherInflowCount = $otherInflowFiltered->count();
        $otherInflowTotal =  $otherInflowFiltered->sum('amount') - $otherInflowFiltered->sum('allocated_amount');

        $paymentRequestQuery = $this->queryPaymentRequest(['Approved', 'Closed']);
        $paymentRequestFiltered = $paymentRequestQuery
            ->get()
            ->filter(function($query){
                return $query->bankTransactions->count() == 0 || $query->bankTransactions->sum('pivot.allocated_amount') - $query->getAmount() != 0;
            })
            ->map(function($transaction){
                return [
                    'amount' => $transaction->getAmount(),
                    'outstanding_amount' => $transaction->getOutstandingAmount(),
                    'allocated_amount' => $transaction->getAllocatedAmount(),
                ];
            });
        $paymentRequestCount = $paymentRequestFiltered->count();
        $paymentRequestTotal = $paymentRequestFiltered->sum('amount') - $paymentRequestFiltered->sum('allocated_amount');

        $budgetAllocationQuery = $this->queryBudgetAllocation('Processed');
        $budgetAllocationFiltered = $budgetAllocationQuery
            ->get()
            ->filter(function($query){
                return $query->bankTransactions->count() == 0 || $query->bankTransactions->sum('pivot.allocated_amount') - $query->getAmount() != 0;
            })
            ->map(function($transaction){
                return [
                    'amount' => $transaction->getAmount(),
                    'outstanding_amount' => $transaction->getOutstandingAmount(),
                    'allocated_amount' => $transaction->getAllocatedAmount(),
                ];
            });
        $budgetAllocationCount = $budgetAllocationFiltered->count();
        $budgetAllocationTotal = $budgetAllocationFiltered->sum('amount') - $budgetAllocationFiltered->sum('allocated_amount');

        $this->setLayout([
            // Sales Invoice
            [
                'icon' => 'ti-file-dollar',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Sales Invoice',
                'content' => $this->formatNumber($salesInvoiceTotal),
                'subheader' => "{$salesInvoiceCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
            // Service Invoice
            [
                'icon' => 'ti-heart-handshake',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Service Invoice',
                'content' => $this->formatNumber($serviceInvoiceTotal),
                'subheader' => "{$serviceInvoiceCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
            // Progress Billing Invoice
            [
                'icon' => 'ti-file-time',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Progress Billing Invoice',
                'content' => $this->formatNumber($progressBillingInvoiceTotal),
                'subheader' => "{$progressBillingInvoiceCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
            // Other Inflow
            [
                'icon' => 'ti-file-info',
                'iconbg' => 'bg-teal-lt',
                'header' => 'Other Inflow',
                'content' => $this->formatNumber($otherInflowTotal),
                'subheader' => "{$otherInflowCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
            // Payment Request
            [
                'icon' => 'ti-file-like',
                'iconbg' => 'bg-pink-lt',
                'header' => 'Payment Request',
                'content' => $this->formatNumber($paymentRequestTotal),
                'subheader' => "{$paymentRequestCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
            // Budget Allocation
            [
                'icon' => 'ti-file-report',
                'iconbg' => 'bg-pink-lt',
                'header' => 'Budget Allocation',
                'content' => $this->formatNumber($budgetAllocationTotal),
                'subheader' => "{$budgetAllocationCount} entries",
                'url' => appendQueryParams(['status' => null]),
            ],
        ]);


        return view('widgets.bank_transactions.bank_transaction', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }


    public function queryInvoice(array $statusName, string $category): object
    {
        $model = new Invoice();
        return Invoice::organizationWide()->whereCategory($category)
            ->whereHas('statusFlags', function ($q) use ($statusName, $model) {
                $q->whereIn('name', $statusName)
                    ->where('id', function ($q) use($model) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $model->getTable().'.'.$model->getKeyName())
                            ->where('status_flags.flaggable_type', $model->getMorphClass());
                    });
            });
    }

    public function queryOtherInflow(string $statusName): object
    {
        $model = new OtherInflow();
        return OtherInflow::organizationWide()
            ->whereHas('latestStatus', function ($query_status) use($statusName) {
                $query_status->where('name', $statusName);
            });
    }
    
    public function queryPaymentRequest(array $statusName): object
    {
        $model = new PaymentRequest();
        
        return PaymentRequest::organizationWide()
            ->whereHas('statusFlags', function ($q) use ($statusName, $model) {
            $q->whereIn('name', $statusName)
                ->where('id', function ($q) use($model) {
                    $q->selectRaw('MAX(id)')
                        ->from('status_flags')
                        ->whereColumn('flaggable_id', $model->getTable().'.'.$model->getKeyName())
                        ->where('status_flags.flaggable_type', $model->getMorphClass());
                });
        });
    }

    public function queryBudgetAllocation(string $statusName): object
    {
        $model = new BudgetAllocation();
        return BudgetAllocation::organizationWide()
            ->whereHas('latestStatus', function ($query_status) use($statusName) {
                $query_status->where('name', $statusName);
            });
    }
}
