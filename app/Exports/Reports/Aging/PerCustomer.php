<?php

namespace App\Exports\Reports\Aging;

use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Services\Reports\ArAgingReport\PerCustomerService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PerCustomer implements FromView, ShouldAutoSize, WithColumnFormatting
{

    public $organization_id;

    public $reportDate;

    public function __construct($organization_id, $reportDate)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
    }

    /**
    * @return \Illuminate\Contracts\View\View
    */
    public function view(): View
    {
        $organization = $this->organization_id;

        $reportDate = $this->reportDate ? date('Y-m-d', strtotime($this->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $query = Customer::where('organization_id', $this->organization_id)
            ->sortable()
            // ->search($search)
            ->with([
                'invoices' => function ($query) use ($reportDate){
                    $query->where('organization_id', $this->organization_id);
                    $query->withValidStatus($reportDate);
                    $query->where('inv_date', '<=', $reportDate->copy());
                    $query->orderBy('due_date');
                    $query->withSum(['histories as paid_amount' => function ($query) use ($reportDate) {
                        $query->where('date', '<=', $reportDate);
                    }], 'collection_history_invoice.amount');
                    $query->withSum(['debitNotes as total_decrease' => function($query) use($reportDate){
                        $query->where('amount_type', 'decrease');
                        $query->where('date', '<=', $reportDate);
                        $query->whereHas('latestStatus', function ($query_status) {
                            $query_status->where('name', 'Approve');
                        });
                    }], 'debit_notes.total_amount');
                    $query->withSum(['debitNotes as total_increase' => function($query) use($reportDate){
                        $query->where('amount_type', 'increase');
                        $query->where('date', '<=', $reportDate);
                        $query->whereHas('latestStatus', function ($query_status) {
                            $query_status->where('name', 'Approve');
                        });
                    }], 'debit_notes.total_amount');
                },
            ])
            ->whereHas('invoices', function ($query) use ($reportDate) {
                $query->where('organization_id', $this->organization_id);
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy());
                $query->orderBy('due_date')
                ;
            })
            ->withSum(['invoices as unpaidTotal' => function ($query) use ($reportDate) {
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->selectRaw('SUM(total - (SELECT COALESCE(SUM(ch.pivot_amount), 0) 
                                    FROM collection_histories ch 
                                    WHERE ch.invoice_id = invoices.id 
                                    AND ch.date <= ?))', [$reportDate]);
            }], 'total')
            ->withSum(['invoices as taxOnHand' => function ($query) use ($reportDate) {
                $query->withValidStatus($reportDate);
                $query->whereHas('statusFlags', function ($q) use ($reportDate) {
                    $q->where('name', 'Tax certificate on-hand')
                        ->where('created_at', '<=', $reportDate);
                });
            }], 'ewt')
            ->withSum(['invoices as currentx' => function ($query) use ($reportDate) {
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->where('due_date', '>=', $reportDate->copy());
            }], 'total')
            ->withSum(['invoices as days30' => function ($query) use ($reportDate) {
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->whereBetween('due_date', [$reportDate->copy()->subDays(30), $reportDate->copy()->subDays(1)]);
            }], 'total')
            ->withSum(['invoices as days60' => function ($query) use ($reportDate) {
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->whereBetween('due_date', [$reportDate->copy()->subDays(60), $reportDate->copy()->subDays(30)]);
            }], 'total')
            ->withSum(['invoices as days90' => function ($query) use ($reportDate) {
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->whereBetween('due_date', [$reportDate->copy()->subDays(90), $reportDate->copy()->subDays(60)]);
            }], 'total')
            ->withSum(['invoices as over90' => function ($query) use ($reportDate) {
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->where('due_date', '<', $reportDate->copy()->subDays(90));
            }], 'total')
            ->withSum(['invoices as grandTotal' => function ($query) use ($reportDate) {
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy());
            }], 'total')
            ;

        $perCustomerService = new PerCustomerService();
        $customers = $perCustomerService->sortAndPaginate($query, false, $reportDate);

        $invoiceRep = Invoice::where('organization_id', $this->organization_id)
            // ->search($search)
            ->withSum(['histories as paid_amount' => function ($query) use ($reportDate) {
                $query->where('date', '<=', $reportDate);
            }], 'collection_history_invoice.amount')
            ->withSum(['statusFlags as tax_on_hand' => function ($query) use ($reportDate) {
                $query->where('name', 'Tax certificate on-hand')
                    ->where('created_at', '<=', $reportDate);
            }], 'invoices.ewt')
            ->withSum(['debitNotes as total_decrease' => function($query) use($reportDate){
                $query->where('amount_type', 'decrease');
                $query->where('date', '<=', $reportDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query) use($reportDate){
                $query->where('amount_type', 'increase');
                $query->where('date', '<=', $reportDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withValidStatus($reportDate)
            ->groupBy('invoices.id', 'invoices.code')
            ->get()
            ->map(function($invoice){
                $invoice->adjusted_total = $invoice->total + $invoice->total_increase - $invoice->total_decrease;
                return $invoice;
            })
            ->filter(function($invoice) use($reportDate) {
                $unpaidAmount = $invoice->adjusted_total - $invoice->paid_amount - $invoice->tax_on_hand;
                return $unpaidAmount > 0;
            });
        $taxCred = $invoiceRep->sum('ewt');
        $gross_amount = $invoiceRep->sum('total');
        // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
        $unpaid_amount = $gross_amount - $invoiceRep->sum('paid_amount');
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;
        // Clone the $reportDate to ensure it is not modified for each calculation
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                return $item->adjusted_total - $item->paid_amount;
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<=', $oneDayAgo)
            ->where('due_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();

        $grand_total = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;
        
                return $remainingAmount - $taxOnHand;
            })->sum();
        $grand_total = $grand_total > 0 ? max($grand_total, 1) : 0;
        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

        return view("exports.reports.aging.per-customer", compact(
            'organization',
            'customers',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'grand_total',
            'reportDate',
        ));
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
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
