<?php

namespace App\Exports\Reports\CollectionSummary;

use App\Models\Vendor;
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

    public function __construct($organization_id, $startDate, $endDate, $period, $vendor)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->vendor = $vendor;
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

        $vendor_id = $this->vendor ?? '';
        $requestVendor = Vendor::where('organization_id', $this->organization_id)
            ->with(['paymentRequests'])
            ->whereHas('paymentRequests')
            ->when($vendor_id, function ($query, $vendor_id) {
                $query->whereId($vendor_id);
            })
            ->first();

        $paymentRequests = collect();
        $payment_listings = [];

        foreach ($requestVendor->paymentRequests as $paymentRequest) {
            $payment_listings[$paymentRequest->code] = [];

            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();
                
                $amounts = $paymentRequest->relatedVoucher()
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');
            
                if ($amounts->sum() > 0) {
                    $payment_listings[$paymentRequest->code][$range['end_date']] = $amounts->sum();
                    $paymentRequests->push($paymentRequest);
                }
            }
        }

        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return view('exports.reports.collection-summary.per-vendor', [
            'period' => $period,
            'dateRanges' => $dateRanges, 
            'payment_listings' => $payment_listings,
            'paymentRequest' => $paymentRequests,
            'requestVendor' => $requestVendor,
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
