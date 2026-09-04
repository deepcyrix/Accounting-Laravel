<?php

namespace App\Services\Reports\SalesSummaryReport;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Reports\CustomReport;
use Carbon\Carbon;

class PrepareDataService
{
    public function calculatePerPeriod(int $organization_id, $startDate, $endDate)
    {
        $invoices = Invoice::where('organization_id', $organization_id)
            // ->whereBetween('inv_date', [$startDate, $endDate])
            ->get(['code','subtotal_sales', 'inv_date']);

        // Group by Fiscal Year + Month
        $groupedSales = $invoices->groupBy(function ($invoice) use($startDate) {
            $date = Carbon::parse($invoice->inv_date);

            // Draft Fiscal year shift: June → May
            // $fiscalYear = $date->month >= 6 ? $date->year + 1 : $date->year;

            return $date->format('Y') . '-' . $date->format('F'); // e.g. "2024-June"
        })->map(function ($group) {
            return $group->sum('subtotal_sales');
        });

        // Yearly totals (Fiscal Year)
        $yearlyTotals = $invoices->groupBy(function ($invoice) {
            $date = Carbon::parse($invoice->inv_date);

            // Draft Fiscal year
            // return $date->month >= 6 ? $date->year + 1 : $date->year;
            return $date->year;

        })->map(function ($group) {
            return $group->sum('subtotal_sales');
        });

        return [
            'groupedSales' => $groupedSales,
            'yearlyTotals' => $yearlyTotals,
        ];
    }


    public function calculatePerVatType(int $organization_id, $startDate, $endDate)
    {
        $invoices = Invoice::where('organization_id', $organization_id)
            ->whereBetween('inv_date', [$startDate, $endDate])
            ->withSum(['invoiceItems as total_non_vat' => function($query){
                $query->where('vat_type', 'NVS');
            }], 'invoice_items.subtotal')
            ->get([
                'subtotal_sales', 
                'vatable', // VAT Sales
                'vatz', // Zero Rated VAT
                'vatx', // VAT Exempt
                'total_non_vat', // Non VAT
                'vat', // VAT
                'total', // Total VAT Inc
                'inv_date'
            ]);

        $totalsByYear = $invoices->groupBy(function ($invoice) {
            return $invoice->inv_date->format('Y'); // group by year
        })->map(function ($group) {
            return [
                'vat_sales'     => $group->sum('vatable'),
                'zero_rated'    => $group->sum('vatz'),
                'vat_exempt'    => $group->sum('vatx'),
                'non_vat'       => $group->sum('total_non_vat'),
                'subtotal_sales'=> $group->sum('subtotal_sales'),
                'vat_amount'    => $group->sum('vat'),
                'total_vat_inc' => $group->sum('total'),
            ];
        });

        return [
            'totalsByYear' => $totalsByYear
        ];
    }

    public function sortMonths($months, $groupedSales, $sort = null, $direction = 'asc')
    {
        if (! $sort) {
            return $months;
        }

        $descending = $direction === 'desc';

        return $months->sort(function ($a, $b) use ($groupedSales, $sort, $descending) {
            $valA = (float) ($groupedSales["$sort-$a"] ?? 0);
            $valB = (float) ($groupedSales["$sort-$b"] ?? 0);
            $cmp = $valA <=> $valB;
            return $descending ? -$cmp : $cmp;
        })->values();
    }

    public function sortVatRows(array $rows, $totalsByYear, $sort = null, $direction = 'asc')
    {
        if (! $sort) {
            return $rows;
        }

        $hasNull = false;
        foreach ($rows as $row) {
            if (!isset($totalsByYear[$sort][$row['key']])) {
                $hasNull = true;
                break;
            }
        }
        if ($hasNull) {
            return $rows;
        }

        $descending = $direction === 'desc';

        $ranked = $rows;
        uasort($ranked, function ($a, $b) use ($totalsByYear, $sort) {
            return (float) $totalsByYear[$sort][$a['key']] <=> (float) $totalsByYear[$sort][$b['key']];
        });

        if ($descending) {
            $ranked = array_reverse($ranked, true);
        }

        return $ranked;
    }

    public function calculatePerCustomer(int $organization_id, $startDate, $endDate, $isPaginated = false, $sort = null, $direction = 'asc')
    {
        // Eager load invoices for each customer, limited by date range
        $customers = Customer::where('organization_id', $organization_id)
            ->with(['invoices' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('inv_date', [$startDate, $endDate])
                    ->select('id', 'customer_id', 'subtotal_sales', 'inv_date');
            }])
            ->get(['id', 'code', 'first_name', 'last_name', 'company_name']);

        $totalsByCustomerYear = [];

        foreach ($customers as $customer) {
            $totalsByCustomerYear[$customer->id] = $customer->invoices
                ->groupBy(function ($invoice) {
                    return $invoice->inv_date->format('Y');
                })
                ->map(function ($group) {
                    return $group->sum('subtotal_sales');
                })
                ->toArray();
        }

        $customers = $this->sortCustomers($customers, $totalsByCustomerYear, $sort, $direction);

        $paginate_customers = $customers;
        if ($isPaginated) {
            $paginate_customers = CollectionHelper::paginate($customers, 25);
        }

        return [
            'customers' => $customers,
            'totalsByCustomerYear' => $totalsByCustomerYear,
            'paginate_customers' => $paginate_customers,
        ];
    }

    protected function sortCustomers($customers, $totalsByCustomerYear, $sort, $direction)
    {
        if ($sort === null) {
            return $customers->values();
        }

        if ($sort === 'customer') {
            return $customers
                ->sort(function ($a, $b) {
                    $valueA = $a->entry;
                    $valueB = $b->entry;

                    if ($valueA === null && $valueB === null) return 0;
                    if ($valueA === null) return 1;
                    if ($valueB === null) return -1;

                    return strcasecmp((string) $valueA, (string) $valueB);
                })
                ->values();
        }

        return $customers
            ->sort(function ($a, $b) use ($totalsByCustomerYear, $sort, $direction) {
                $valueA = $totalsByCustomerYear[$a->id][$sort] ?? null;
                $valueB = $totalsByCustomerYear[$b->id][$sort] ?? null;

                if ($valueA === null && $valueB === null) return 0;
                if ($valueA === null) return 1;
                if ($valueB === null) return -1;

                $cmp = (float) $valueA <=> (float) $valueB;
                return $direction === 'asc' ? $cmp : -$cmp;
            })
            ->values();
    } 

    public static function calculateByCategory(int $organization_id, $categories, $periods)
    {
        $invoices = Invoice::where('organization_id', $organization_id)
            ->with(['categories', 'categories.descendants'])
            // ->whereBetween('inv_date', [$startDate, $endDate])
            ->get(['id', 'subtotal_sales', 'inv_date']);

        $totalsByCategoryYear = [];
        $grandTotalPerYear = [];

        foreach ($categories as $category) {
            // get this category + all its descendants
            $categoryIds = $category->descendants->pluck('id')->push($category->id);

            foreach ($periods['years'] as $year) {
                $total = 0;

                foreach ($invoices as $invoice) {
                    if ($invoice->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()) {
                        if (Carbon::parse($invoice->inv_date)->format('Y') == $year) {
                            $total += $invoice->subtotal_sales;
                        }
                        // foreach (['checkVouchers', 'cashVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'] as $relation) {
                        //     foreach ($invoice->$relation as $voucher) {
                        //         if (Carbon::parse($voucher->date)->format('Y') == $year) {
                        //             $total += $voucher->pivot->amount;
                        //         }
                        //     }
                        // }
                    }
                }

                $totalsByCategoryYear[$category->id][$year] = $total;
                if (!isset($grandTotalPerYear[$year])) {
                    $grandTotalPerYear[$year] = 0;
                }
                $grandTotalPerYear[$year] += $total;
            }
            
        }

        return [
            'totalsByCategoryYear' => $totalsByCategoryYear,
            'grandTotalPerYear'    => $grandTotalPerYear,
        ];
    }
}