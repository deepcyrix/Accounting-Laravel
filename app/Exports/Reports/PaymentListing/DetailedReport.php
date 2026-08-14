<?php

namespace App\Exports\Reports\PaymentListing;

use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
use App\Services\Reports\PaymentListingReport\DetailedService;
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

    public $select_vouchers;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $period, $select_vouchers, $categories, $sort = 'code', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->select_vouchers = $select_vouchers;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Payment Listing Report (Detailed)";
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

        $endOfRanges = [];
        $categories = $this->select_vouchers ? [$this->select_vouchers] : ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryService = new DetailedService();
        $arrayTotals = $queryService->calculate(
            organization_id: $this->organization_id,
            allCategoryIds: $allCategoryIds,
            validRanges: $validRanges,
            vouchers: $categories, // Vouchers
            startDate: $startDate,
            endDate: $endDate,
            sort: $this->sort,
            direction: $this->direction,
        );

        $this->dateRanges = $arrayTotals['dateRanges'];

        return view('exports.reports.payment-listing.detailed', array_merge([
            'period' => $period,
            'validRanges' => $validRanges,
            'select_vouchers' => $this->select_vouchers ?? 'All',
        ], $arrayTotals));
    }

    public function columnFormats(): array
    {
        $columns = [];
        $startColumn = 'F'; // Define the starting column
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
