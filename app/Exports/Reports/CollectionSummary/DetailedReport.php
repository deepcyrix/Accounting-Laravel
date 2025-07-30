<?php

namespace App\Exports\Reports\CollectionSummary;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DetailedReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;
    public $categories;

    public function __construct($organization_id, $startDate, $endDate, $period, $categories)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->categories = $categories;
    }

    public function title(): string
    {
        return "Collection Summary Detailed";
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
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];
        $endOfRanges = [];

        $invoice_collections = [];
        $sum_invoice_collections = [];
        $categories = ['sales', 'service', 'progress-billing'];
        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        // Pre-build the valid ranges condition
        $rangeConditions = function ($query) use ($startDate, $endDate) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
            $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
        };

        $invoices = Invoice::where('organization_id', $this->organization_id)
                ->with([
                    'histories' => $rangeConditions,
                    'customer'
                ]) // Eager-load filtered histories
                ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                })
                ->whereHas('histories', $rangeConditions) // Filter invoices with matching histories
                ->withSum([
                    'histories as grand_total' => function ($query) use ($rangeConditions) {
                        $query->where($rangeConditions);
                    }
                ], 'collection_history_invoice.amount')
                ->orderBy('grand_total','desc')
                ->get();

        $totalCollections = [];
        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();
        
            // Sum all invoice amounts for this range
            $totalCollections[$range['end_date']] = $invoices
                ->flatMap(fn($invoice) => 
                    $invoice->histories
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount')
                )->sum();
        }
        // Process each invoice and its associated histories
        foreach ($invoices as $invoice) {
            $invoice_collections[$invoice->code] = [];

            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay()->format('Y-m-d');
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay()->format('Y-m-d');

                // Extract amounts for the given date range
                $amounts = $invoice->histories
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');

                // Store the sum of amounts for this invoice and date range
                $invoice_collections[$invoice->code][$range['end_date']] = $amounts->sum();
            }
        }

        // Extract date ranges for the Blade view
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);
        $this->dateRanges = $dateRanges;

        return view('exports.reports.collection-summary.detailed', [
            'period' => $period,
            'dateRanges' => $dateRanges,
            'invoice_collections' => $invoice_collections,
            'invoices' => $invoices,
            'totalCollections' => $totalCollections,
        ]);
    }

    public function columnFormats(): array
    {
        $columns = [];
        $startColumn = 'E'; // Define the starting column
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
