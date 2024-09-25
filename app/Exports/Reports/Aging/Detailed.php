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
        $invoices = Invoice::where('organization_id', $this->organization_id)
            ->with('customer')
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->sortable()
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })        
            ->orderBy('due_date')
            ->get();

        $invoiceRep = Invoice::where('organization_id', $this->organization_id)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->with('histories')
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })        
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            // ->search($search)
            ->get();

        $taxCred = $invoiceRep->where('inv_date', '<=', $reportDate->copy()->toDateString())->sum('ewt');
        $gross_amount = $invoiceRep->where('inv_date', '<=', $reportDate->copy()->toDateString())->sum('total');
        // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
        $unpaid_amount = $gross_amount - $invoiceRep->where('inv_date', '<=', $reportDate->copy()->toDateString())
        ->flatMap(function ($invoice) use($reportDate){
            return $invoice->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount');
        })->sum();
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        // Clone the $reportDate to ensure it is not modified for each calculation
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '>=', $reportDate->copy()->toDateString())
            ->map(function ($item) use($reportDate) {
                return $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<=', $oneDayAgo->toDateString())
            ->where('due_date', '>=', $thirtyDaysAgo->toDateString())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<', $thirtyDaysAgo->toDateString())
            ->where('due_date', '>=', $sixtyDaysAgo->toDateString())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<', $sixtyDaysAgo->toDateString())
            ->where('due_date', '>=', $ninetyDaysAgo->toDateString())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<', $ninetyDaysAgo->toDateString())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                return $amount;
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
                'taxCred',
                'rows'
            )
        );
    }

    public function columnFormats(): array
    {
        return [];
    }
}
