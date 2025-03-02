<?php

namespace App\Exports\Reports\Aging;

use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class Detailed implements FromView, ShouldAutoSize, WithColumnFormatting
{

    public $organization_id;

    public $category;

    public $reportDate;

    public function __construct($organization_id, $category, $reportDate)
    {
        $this->organization_id = $organization_id;
        $this->category = $category;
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

        $category = $this->category;
        $collection = Invoice::where('organization_id', $this->organization_id)
            ->with('customer')
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->sortable()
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
            // ->withUnpaidAmount($reportDate)
            ->orderBy('due_date')
            ->get();
        $invoices = $collection->filter(function($invoice) use($reportDate) {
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

        $invoiceRep = Invoice::where('organization_id', $this->organization_id)
            ->with([
                'histories',
            ])
            ->where('inv_date', '<=', $reportDate->copy())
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
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            // ->search($search)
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

        $taxCredOnHand = $invoiceRep->filter(function($invoice) use($reportDate){
            return $invoice->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand');
        })->sum('ewt');

        $taxCredReceivalble = $invoiceRep->filter(function ($invoice) use($reportDate) {
            return $invoice->tax_code_id !== null
                && ! $invoice->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand');
        })->sum('ewt');
        $gross_amount = $invoiceRep->sum('total');
        $total_collected_receivable = $invoiceRep->flatMap(function ($invoice) use ($reportDate) {
            return $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount');
        })->sum();
        $unpaid_amount = $gross_amount - $total_collected_receivable - $taxCredOnHand;
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        // Clone the $reportDate to ensure it is not modified for each calculation
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->startOfDay()->copy())
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');

                $remainingAmount = $item->total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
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

        $rows = collect();
        $invoices->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.reports.aging.detailed',
            compact(
                'organization',
                'invoices',
                'gross_amount',
                'unpaid_amount',
                'current',
                'less_thirty',
                'thirty_sixty',
                'sixty_ninety',
                'more_ninety',
                'ninetyDaysAgo',
                'reportDate',
                'taxCredReceivalble',
                'total_collected_receivable',
                'rows',
            )
        );
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
