<?php

namespace App\Exports\Reports\PaymentListing;

use App\Models\Core\Category;
use App\Models\Vendor;
use App\Services\Reports\PaymentListingReport\PerVendorService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PerVendorReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $vendor;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $period, $vendor, $categories, $sort = 'code', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->vendor = $vendor;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        $vendor = Vendor::findOrFail($this->vendor);
        return "{$vendor->entry} Collection Summary Report";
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

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $vendor_id = $this->vendor ?? '';
        $requestVendor = Vendor::where('organization_id', $this->organization_id)
            ->with([
                'paymentRequests' => function ($query) use ($validRanges, $allCategoryIds){
                    $query->withSum([
                        'checkVouchers as total_check_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'check_voucher_payment_request.amount');
                    $query->withSum([
                        'cashVouchers as total_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'cash_voucher_payment_request.amount');
                    $query->withSum([
                        'pettyCashVouchers as total_petty_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_petty_cash_voucher.amount');
                    $query->withSum([
                        'telexVouchers as total_telex_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_telex_voucher.amount');
                    $query->withSum([
                        'disbursementVouchers as total_disbursement_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_voucher.amount');
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                }
            ])
            ->whereHas('paymentRequests')
            ->when($vendor_id, function ($query, $vendor_id) {
                $query->whereId($vendor_id);
            })
            ->first();

        if ($requestVendor) {
            $requestVendor->paymentRequests->transform(function ($paymentRequest) {
                $types = [
                    'total_check_vouchers' => 'checkVouchers',
                    'total_cash_vouchers' => 'cashVouchers',
                    'total_petty_cash_vouchers' => 'pettyCashVouchers',
                    'total_telex_vouchers' => 'telexVouchers',
                    'total_disbursement_vouchers' => 'disbursementVouchers',
                ];

                foreach ($types as $key => $relation) {
                    $paymentRequest->$key = $paymentRequest->{$relation}
                        ->sum(fn($voucher) => ($voucher->pivot->amount ?? 0) - ($voucher->ewt ?? 0));
                }

                return $paymentRequest;
            });
        }

        $queryService = new PerVendorService();
        $arrayTotals = $queryService->calculate(
            organization_id: $this->organization_id,
            allCategoryIds: $allCategoryIds,
            validRanges: $validRanges,
            // vouchers: $categories, // Vouchers
            vendor: $requestVendor,
            isPaginated: false,
            sort: $this->sort,
            direction: $this->direction,
        );
        $this->dateRanges = $arrayTotals['dateRanges'];

        return view('exports.reports.payment-listing.per-vendor', array_merge([
            'period' => $period,
            'requestVendor' => $requestVendor,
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
