<?php

namespace App\Exports\Reports\Aging;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Services\Reports\ArAgingReport\DetailedService;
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

    public $categories;

    public $sort;

    public $direction;

    public $search;

    public function __construct($organization_id, $category, $reportDate, $categories, $sort = 'defaultSort', $direction = 'asc', $search = '')
    {
        $this->organization_id = $organization_id;
        $this->category = $category;
        $this->reportDate = $reportDate;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
        $this->search = $search;
    }

    /**
    * @return \Illuminate\Contracts\View\View
    */
    public function view(): View
    {
        $organization = $this->organization_id;
        $search = $this->search;

        $reportDate = $this->reportDate ? date('Y-m-d', strtotime($this->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $category = $this->category;
        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $query = Invoice::where('organization_id', $this->organization_id)
            ->search($search)
            ->with([
                'customer',
                'project',
                'histories',
                'statusFlags' => function ($query) use ($reportDate) {
                    $query->where('date', '<=', $reportDate)
                        ->orWhere('name', 'Tax certificate on-hand');
                }
            ])
            ->withSum(['histories as paid_amount' => function ($query) use ($reportDate) {
                $query->where('date', '<=', $reportDate);
            }], 'collection_history_invoice.amount')
            ->withSum(['statusFlags as tax_on_hand' => function ($query) use ($reportDate) {
                $query->where('name', 'Tax certificate on-hand')
                    ->where('date', '<=', $reportDate);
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
            ->where('inv_date', '<=', $reportDate->copy())
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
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
                    // $q->where('date', '<=', $reportDate);
                    $q->where('name', 'Tax certificate on-hand')
                        ->where('id', function ($q) use($reportDate) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                // ->where('status_flags.date', '>=', $reportDate)
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                ;
            })
            ->orderBy('due_date')
            ->groupBy('invoices.id', 'invoices.code');

        $detailedService = new DetailedService();
        // $invoiceRep = $query
        //     ->get();
        $invoices = $detailedService->sortAndPaginate($query, false, $reportDate, $this->sort, $this->direction);
        $invoiceRep = $detailedService->sortAndPaginate($query, false, $reportDate, $this->sort, $this->direction);

        $taxCredOnHand = $invoiceRep->sum('tax_on_hand');

        $taxCredReceivalble = $invoiceRep->filter(function ($invoice) {
            return $invoice->tax_code_id !== null && $invoice->tax_on_hand == 0;
        })->sum('ewt');
        $gross_amount = $invoiceRep->sum('adjusted_total');
        $total_collected_receivable = $invoiceRep->sum('paid_amount');
        $unpaid_amount = $gross_amount - $total_collected_receivable - $taxCredOnHand;
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;
        $total_cash_balance = $unpaid_amount - $taxCredReceivalble;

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

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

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

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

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

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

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

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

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

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();

        $rows = collect();
        $invoices->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });
        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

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
                'total_cash_balance',
                'rows',
            )
        );
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            // 'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
