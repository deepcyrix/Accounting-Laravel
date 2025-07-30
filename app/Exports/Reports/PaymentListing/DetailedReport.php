<?php

namespace App\Exports\Reports\PaymentListing;

use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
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

    public function __construct($organization_id, $startDate, $endDate, $period, $select_vouchers, $categories)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->select_vouchers = $select_vouchers;
        $this->categories = $categories;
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
        $payment_listings = [];

        $endOfRanges = [];
        $categories = $this->select_vouchers ? [$this->select_vouchers] : ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $paymentRequests = collect();  // Initialize the paymentRequests collection

        // Iterate over selected voucher types
        foreach ($categories as $voucherType) {
            $paymentRequests = $paymentRequests->merge(
                PaymentRequest::where('organization_id', $this->organization_id)
                    ->with([
                        'checkVouchers',
                        'cashVouchers',
                        'pettyCashVouchers',
                        'telexVouchers',
                        'disbursementVouchers',
                    ])
                    ->whereHas($voucherType, function ($query) use ($startDate, $endDate) {
                        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
                        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
                        $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
                    })
                    ->withSum([
                        'checkVouchers as total_check_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'check_voucher_payment_request.amount')
                    ->withSum([
                        'cashVouchers as total_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'cash_voucher_payment_request.amount')
                    ->withSum([
                        'pettyCashVouchers as total_petty_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_petty_cash_voucher.amount')
                    ->withSum([
                        'telexVouchers as total_telex_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_telex_voucher.amount')
                    ->withSum([
                        'disbursementVouchers as total_disbursement_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_voucher.amount')
                    ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    })
                    ->get()
            );
        }

        $allPaymentRequests = $paymentRequests;
        $totalPaymentRequest = [];
        foreach($validRanges as $range) {
            $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();

            $totalPaymentRequest[$range['end_date']] = $paymentRequests
                ->flatMap(fn($paymentRequest) => 
                    $paymentRequest->relatedVoucher()
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount')
                )->sum();
        }

        foreach($paymentRequests as $paymentRequest)
        {
            $payment_listings[$paymentRequest->code] = [];
            foreach($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                $amounts = $paymentRequest->relatedVoucher()
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');

                $payment_listings[$paymentRequest->code][$range['end_date']] = $amounts->sum();
            }
        }
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);
        $this->dateRanges = $dateRanges;


        return view('exports.reports.payment-listing.detailed',[
            'period' => $period,
            'dateRanges' => $dateRanges,
            'validRanges' => $validRanges,
            'payment_listings' => $payment_listings,
            'paymentRequests' => $paymentRequests,
            'select_vouchers' => $this->select_vouchers ?? 'All',
            'totalPaymentRequest' => $totalPaymentRequest,
            'allPaymentRequests' => $allPaymentRequests,
        ]);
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
