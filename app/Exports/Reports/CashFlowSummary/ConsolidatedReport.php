<?php

namespace App\Exports\Reports\CashFlowSummary;

use App\Http\Controllers\Reports\CashflowSummaryController;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ConsolidatedReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $perspective;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $period, $perspective, $categories, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->perspective = $perspective;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Cashflow Summary Consolidated";
    }

    public function view(): View
    {
        $period = $this->period ? strtolower($this->period) : 'daily';
        

        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];

        $validRanges = $rangeValidators[$period];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $invoicesQuery = Invoice::where('organization_id', $this->organization_id)
                ->with([
                    'histories',
                    'bankTransactions'
                ])
                ->whereHas('bankTransactions', function ($query) {
                    $query->where('recon_status', 'reconciled');
                })
                ->where(function ($query) use ($validRanges) {
                    $query->whereHas('histories', function ($query) use ($validRanges) {
                        foreach ($validRanges as $rng) {
                            // $query->whereIn('date', $validRanges);
                            $query->orWhereBetween('date', [$rng['start_date'], $rng['end_date']]);
                        }
                        
                    });
                })
                ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                })
                ->get();

        $receiptsQuery = AcknowledgementReceipt::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->get();

        $otherInflowsQuery = OtherInflow::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->whereNotNull('received_date')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            // ->where( function ($query) use ($validRanges) {
            //     // $query->whereIn('received_date', $validRanges);
            //     foreach ($validRanges as $rng) {
            //         $query->orWhereBetween('received_date', [$rng['start_date'], $rng['end_date']]);
            //     }
            // })
            ->get();

        $preloadPaymentRequests = PaymentRequest::where('organization_id', $this->organization_id)
            ->with([
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers',
                'bankTransactions',
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved','Closed'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->get();
        
        $preloadCashVouchers = CashVoucher::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function($query){
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();
        
        $preloadCheckVouchers = CheckVoucher::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function($query){
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();
        
        $preloadTelexVouchers = TelexVoucher::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function($query){
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();

        $preloadDisbursementVouchers = Voucher::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function($query){
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();

        $preloadBudgetAllocations = BudgetAllocation::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Processed');
            })
            ->get();

        // Preload BankTransaction data for the date ranges
        $bankTransactionsVat = BankTransaction::where('organization_id', $this->organization_id)
            ->where( function ($query) use ($validRanges) {
                foreach ($validRanges as $range) {
                    $query->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                }
            })
            ->where('recon_status', 'reconciled')
            ->where('vat_output', '>', 0)
            ->get()
            ->groupBy(function ($transaction) {
                return Carbon::parse($transaction->date)->format('Y-m-d');
            });

        $startOfRanges = [];
        $endOfRanges = [];
        $actual_invoice_collection = [];
        $sumActualInflows = [];
        $vatReserves = collect();

        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();
            $paymentRequests = collect();
            $cashVouchers = collect();
            $checkVouchers = collect();
            $telexVouchers = collect();
            $disbursementVouchers = collect();
            $budgetAllocations = collect();
            array_push($endOfRanges, $range['end_date']);
            array_push($startOfRanges, $range['start_date']);

            $invoicesForRange = $invoicesQuery->filter(function ($invoice) use ($range) {
                // return $invoice->histories->contains(function ($history) use ($range) {
                //     return Carbon::parse($history->date)->between($range['start_date'], $range['end_date']);
                // });
                return $invoice->bankTransactions->contains(function ($transaction) use ($range) {
                    return Carbon::parse($transaction->date)->between($range['start_date'], $range['end_date']);
                });
            });
            $invoices = $invoicesForRange;
            $actual_invoice_collection[$range['end_date']] = $invoices->flatMap(function ($invoice) use ($range, $timeStampStart, $timeStampEnd){
                return $invoice
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })->sum();

            $receiptsForRange = $receiptsQuery->filter(function($receipt) use ($range, $timeStampStart, $timeStampEnd){
                return $receipt->bankTransactions->contains(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                    return Carbon::parse($transaction->date)
                        ->between($timeStampStart, $timeStampEnd);
                });
            });
            $receipts = $receiptsForRange;
            $actual_receipts[$range['end_date']] = $receipts->flatMap(function ($receipt) use ($range, $timeStampStart, $timeStampEnd){
                return $receipt
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })
            ->sum();

            $otherInflowsForRange = $otherInflowsQuery->filter(function ($inflow) use ($range, $timeStampStart, $timeStampEnd) {
                return $inflow->bankTransactions->contains(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                    return Carbon::parse($transaction->date)
                        ->between($timeStampStart, $timeStampEnd);
                });
            });
            $otherInflows = $otherInflowsForRange;
            $actual_other_inflows[$range['end_date']] = $otherInflows->flatMap(function ($inflow) use ($range, $timeStampStart, $timeStampEnd){
                    return $inflow
                        ->bankTransactions
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.allocated_amount');
                })
                ->sum();

            $sumActualInflows[$range['end_date']] = $actual_invoice_collection[$range['end_date']] + $actual_receipts[$range['end_date']] + $actual_other_inflows[$range['end_date']];

            $paymentRequestsForRange = collect([]);
            foreach ($preloadPaymentRequests as $paymentRequest) {
                $transactions = $paymentRequest->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $paymentRequestsForRange->push($transaction);
                        }
                    }
                }
            }

            //Vouchers

            $cashVouchersForRange = collect([]);
            foreach($preloadCashVouchers as $cashVoucher) {
                $transactions = $cashVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $cashVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $checkVouchersForRange = collect([]);
            foreach($preloadCheckVouchers as $checkVoucher) {
                $transactions = $checkVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $checkVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $telexVouchersForRange = collect([]);
            foreach($preloadTelexVouchers as $telexVoucher) {
                $transactions = $telexVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $telexVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $disbursementVouchersForRange = collect([]);
            foreach($preloadDisbursementVouchers as $disbursementVoucher) {
                $transactions = $disbursementVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $disbursementVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $budgetAllocationsForRange = collect([]);
            foreach($preloadBudgetAllocations as $budgetAllocation) {
                $transactions = $budgetAllocation->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $budgetAllocationsForRange->push($transaction);
                        }
                    }
                }
            }

            $budgetAllocations = $budgetAllocations->merge($budgetAllocationsForRange);
            $cashVouchers = $cashVouchers->merge($cashVouchersForRange);
            $checkVouchers = $checkVouchers->merge($checkVouchersForRange);
            $telexVouchers = $telexVouchers->merge($telexVouchersForRange);
            $disbursementVouchers = $disbursementVouchers->merge($disbursementVouchersForRange);
            $paymentRequests = $paymentRequests->merge($paymentRequestsForRange);
            $disbursements[$range['end_date']] = $paymentRequests->sum('pivot.allocated_amount')
                + $cashVouchers->sum('pivot.allocated_amount') 
                + $checkVouchers->sum('pivot.allocated_amount')
                + $telexVouchers->sum('pivot.allocated_amount')
                + $disbursementVouchers->sum('pivot.allocated_amount')
                + $budgetAllocations->sum('pivot.allocated_amount');

            $vatReservesForRange = $bankTransactionsVat
                ->filter(function ($transactions) use ($range) {
                    return $transactions->contains(function ($transaction) use ($range) {
                        return $transaction->date->between($range['start_date'], $range['end_date']);
                    });
                });

            $vatReserves = $vatReserves->merge($vatReservesForRange);
            $vat_collections[$range['end_date']] = $vatReserves->sum('vat_output');

            $net_cash_flow[$range['end_date']] =
                ($sumActualInflows[$range['end_date']] - $disbursements[$range['end_date']]);
                - ($vat_collections[$range['end_date']] ?? 0);
        }
        $dateRanges = $endOfRanges;
        $this->dateRanges = $dateRanges;

        foreach ($validRanges as $date) {
            $maxBalance = 0;
            $bankAccounts = BankAccount::where('organization_id', $this->organization_id)
                ->active()
                ->with([
                    'transactions',
                ])
                ->whereHas('transactions')
                ->latest()
                ->get()
                ;

            foreach ($bankAccounts as $bankAccount) {
                $previousBalance = $bankAccount->transactions()
                    ->select('balance','date')
                    ->whereDate('date', '<', $date['start_date'])
                    ->where(function ($query) use ($validRanges, $date) {
                        // foreach ($validRanges as $range) {
                            // $query->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                        // }
                        $query->where('date', '<', $date['start_date'])
                            ->orWhere(function ($subQuery) use ($date) {
                                $subQuery->where('date', $date['start_date']);
                            });
                    })
                    ->where('recon_status', 'reconciled')
                    ->orderBy('date', 'desc')
                    ->orderBy('level', 'desc')
                    ->value('balance')
                    // ->get()
                    ;

                if ($previousBalance == null) {
                    $previousBalance = $bankAccount->opening_balance;
                }
                $maxBalance += $previousBalance;
            }
            
        
            $beginnings[$date['end_date']] = $maxBalance;
            $endings[$date['end_date']] = $beginnings[$date['end_date']] + ($net_cash_flow[$date['end_date']] ?? 0); // Ensure $net_cash_flow[$date] is defined
        }

        $consoRowKeys = ['invoice_collection', 'advance_collection', 'other_inflow', 'cash_inflow', 'disbursement'];
        if ($this->perspective == 'excluding_vat_perspective') {
            $consoRowKeys[] = 'vat';
        }
        $consoRowValues = [
            'invoice_collection' => $actual_invoice_collection,
            'advance_collection' => $actual_receipts,
            'other_inflow' => $actual_other_inflows,
            'cash_inflow' => $sumActualInflows,
            'disbursement' => $disbursements,
        ];
        if ($this->perspective == 'excluding_vat_perspective') {
            $consoRowValues['vat'] = $vat_collections;
        }
        $rowOrder = (new CashflowSummaryController())->sortConsoRows(
            $consoRowKeys,
            $consoRowValues,
            $this->sort,
            $this->direction,
        );

        return view('exports.reports.cashflow-summary.consolidated', [
            // 'organization' => $organization,  
            'dateRanges' => $dateRanges, 
            'actual_invoice_collection' => $actual_invoice_collection, 
            'actual_receipts' => $actual_receipts,
            'actual_other_inflows' => $actual_other_inflows, 
            'sumActualInflows' => $sumActualInflows, 
            'disbursements' => $disbursements, 
            'vat_collections' => $vat_collections, 
            'net_cash_flow' => $net_cash_flow, 
            'beginnings' => $beginnings, 
            'endings' => $endings, 
            'period' => $period,
            'perspective' => $this->perspective,
            'rowOrder' => $rowOrder,
            'consoRowValues' => $consoRowValues
        ]);
    }

    public function columnFormats(): array
    {
        $columns = [];
        $startColumn = 'B'; // Define the starting column
        $dateRangesCount = count($this->dateRanges); // Ensure $dateRanges is available

        // Convert startColumn letter to index
        $startIndex = $this->getColumnIndex($startColumn); 

        for ($i = 0; $i < $dateRangesCount; $i++) {
            $column = $this->getColumnFromIndex($startIndex + $i); 
            $columns[$column] = NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1; // 12,000.00
        }

        // Add formatting for an extra column (e.g., totals) after all date range columns
        $extraColumn = $this->getColumnFromIndex($startIndex + $dateRangesCount);
        $columns[$extraColumn] = NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1;

        return $columns;
    }

    /**
     * Helper function to get column letter from index.
     *
     * @param int $index
     * @return string
     */
    private function getColumnFromIndex(int $index): string
    {
        $letters = '';
        while ($index > 0) {
            $index--;
            $letters = chr(65 + ($index % 26)) . $letters;
            $index = (int)($index / 26);
        }
        return $letters;
    }

    /**
     * Helper function to get column index from letter (e.g., "F" → 6).
     */
    private function getColumnIndex(string $letter): int
    {
        $index = 0;
        $length = strlen($letter);
        for ($i = 0; $i < $length; $i++) {
            $index = $index * 26 + (ord($letter[$i]) - 64);
        }
        return $index;
    }
}
