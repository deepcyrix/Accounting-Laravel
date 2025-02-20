<?php

namespace App\Services\Reports\ArAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class PerCustomerService 
{

    public function defaultSort($customer)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total - $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->pluck('pivot.amount')
                    ->sum();
                return $amount;
            })
            ->sum();
    }
    public function getEntry($customer)
    {
        $companyName = $customer->company_name ? trim($customer->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $customer->first_name ? trim("{$customer->first_name} {$customer->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getCurrent($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getOneThirty($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(1))
            ->where('due_date', '>=', $reportDate->copy()->subDays(30))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getThirtySixty($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(30))
            ->where('due_date', '>=', $reportDate->copy()->subDays(60))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getSixtyNinety($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(60))
            ->where('due_date', '>=', $reportDate->copy()->subDays(90))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

    }

    public function getOverNinety($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(90))
                ->map(function ($item) use($reportDate) {
                    $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                    return $amount;
                })
                ->sum();
    }

    public function getGrandTotal($customer)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $customer->invoices
            ->where('inv_date', '<=', $reportDate)
            ->map(function($item) use($reportDate) {
                $amount = $item->total - $item->histories
                    ->where('date', '<=', $reportDate)
                    ->pluck('pivot.amount')
                    ->sum();
                return $amount;
            })->sum();
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated, $reportDate = null)
    {
        $reportDate = $reportDate ?: date('Y-m-d');
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'desc');

        $collection = $query->get();

        $filtered = $collection->filter(function ($customer) use ($reportDate) {
            $customerInvoices = $customer->invoices->filter(function ($invoice) use ($reportDate) {
                return $this->isInvoiceUnpaid($invoice, $reportDate);
            });

            return $customerInvoices->isNotEmpty(); // Keep only customers with unpaid invoices
        });

        // Fetch data as a collection and sort
        $sorted = $filtered
            ->sort(function ($a, $b) use ($sort, $direction) {
                $method = method_exists($this, $sort) ? $sort : 'defaultSort';

                $valueA = $this->$method($a);
                $valueB = $this->$method($b);

                return $direction === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }

    private function isInvoiceUnpaid($invoice, $reportDate)
    {
        // Check latest status flag
        $latestStatus = $invoice->statusFlags->sortByDesc('created_at')->first();

        $validStatuses = ['Sent to client', 'Partially collected', 'Fully collected'];
        $hasValidStatus = $latestStatus && in_array($latestStatus->name, $validStatuses);

        // Tax on-hand condition
        $hasTaxCertificate = $invoice->statusFlags
            ->where('created_at', '<=', $reportDate)
            ->contains('name', 'Tax certificate on-hand');

        $taxOnHand = $hasTaxCertificate ? $invoice->ewt : 0;

        // Total payments up to report date
        $paidAmount = $invoice->histories
            ->where('date', '<=', $reportDate)
            ->sum(fn($history) => $history->pivot->amount);

        // Calculate unpaid amount
        $unpaidAmount = $invoice->total - $paidAmount - $taxOnHand;

        return $unpaidAmount > 0;
    }

}