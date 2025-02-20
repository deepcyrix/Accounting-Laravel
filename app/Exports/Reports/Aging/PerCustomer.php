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

        $query = Customer::where('organization_id', $this->organization_id)
            ->sortable()
            // ->search($search)
            ->with([
                'invoices' => function ($query) use ($reportDate){
                    $query->where('organization_id', $this->organization_id);
                    $query->where(function ($query) use ($reportDate) {
                        // Regular invoices with the allowed statuses
                        $query->whereHas('statusFlags', function ($q) use($reportDate) {
                            $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                                ->where('id', function ($q) {
                                    $q->selectRaw('MAX(id)')
                                        ->from('status_flags')
                                        ->whereColumn('flaggable_id', 'invoices.id')
                                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                                });
                        })
                        // OR invoices with "Tax certificate on-hand" regardless of when that status was created
                        ->orWhereHas('statusFlags', function ($q) use($reportDate) {
                            $q->where('name', 'Tax certificate on-hand')
                                ->where('id', function ($q) use($reportDate) {
                                    $q->selectRaw('MAX(id)')
                                        ->from('status_flags')
                                        ->whereColumn('flaggable_id', 'invoices.id')
                                        ->where('status_flags.created_at', '>=', $reportDate)
                                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                                });
                        });
                    });
                    $query->where('inv_date', '<=', $reportDate->copy());
                    $query->orderBy('due_date');
                },
            ])
            ->whereHas('invoices', function ($query) use ($reportDate) {
                $query->where('organization_id', $this->organization_id);
                $query->where(function ($query) use ($reportDate) {
                    // Regular invoices with the allowed statuses
                    $query->whereHas('statusFlags', function ($q) use($reportDate) {
                        $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    })
                    // OR invoices with "Tax certificate on-hand" regardless of when that status was created
                    ->orWhereHas('statusFlags', function ($q) use($reportDate) {
                        $q->where('name', 'Tax certificate on-hand')
                            ->where('id', function ($q) use($reportDate) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.created_at', '>=', $reportDate)
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    });
                });
                $query->where('inv_date', '<=', $reportDate->copy());
                $query->orderBy('due_date')
                ;
            });

        $perCustomerService = new PerCustomerService();
        $customers = $perCustomerService->sortAndPaginate($query, false, $reportDate);

        $invoiceRep = Invoice::where('organization_id', $this->organization_id)
            // ->where('due_date', '<=', $reportDate)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            // ->search($search)
            ->where(function ($query) use ($reportDate) {
                // Regular invoices with the allowed statuses
                $query->whereHas('statusFlags', function ($q) use($reportDate) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                // OR invoices with "Tax certificate on-hand" regardless of when that status was created
                ->orWhereHas('statusFlags', function ($q) use($reportDate) {
                    $q->where('name', 'Tax certificate on-hand')
                        ->where('id', function ($q) use($reportDate) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.created_at', '>=', $reportDate)
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
            })
            ->get()
            ->filter(function($invoice) use($reportDate) {
                // Calculate tax certificate amount if applicable
                $taxOnHand = $invoice->statusFlags->where('created_at', '<=', $reportDate)
                    ->contains('name', 'Tax certificate on-hand') ? $invoice->ewt : 0;
                
                // Calculate total payments up to report date
                $paidAmount = $invoice->histories
                    ->where('date', '<=', $reportDate)
                    ->sum(function($history) {
                        return $history->pivot->amount;
                    });
                
                // Calculate unpaid amount
                $unpaidAmount = $invoice->total - $paidAmount - $taxOnHand;
                
                // Keep only if unpaid amount is greater than zero
                return $unpaidAmount > 0;
            });
        $taxCred = $invoiceRep->sum('ewt');
        $gross_amount = $invoiceRep->sum('total');
        // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
        $unpaid_amount = $gross_amount - $invoiceRep->flatMap(function ($invoice){
            return $invoice->histories->pluck('pivot.amount');
        })->sum();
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
                return $item->total - $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->pluck('pivot.amount')
                    ->sum();
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<=', $oneDayAgo)
            ->where('due_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();

        $grand_total = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })->sum();
        $grand_total = $grand_total > 0 ? max($grand_total, 1) : 0;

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
