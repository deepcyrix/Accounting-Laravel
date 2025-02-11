<?php

namespace App\Exports\Reports\PaymentListing;

use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ConsolidatedReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public function __construct($organization_id, $startDate, $endDate, $period)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
    }

    public function title(): string
    {
        return "Payment Listing Report (Consolidated)";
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
        $payment_listings = [];
        $sum_payment_listings = [];
        $categories = ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        // Pre-build the valid ranges condition
        $rangeConditions = function ($query) use ($startDate, $endDate) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
            $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
        };

        $endOfRanges = [];

        foreach ($categories as $category) {
            $paymentRequestQuery = PaymentRequest::where('organization_id', $this->organization_id)
                ->with([$category => $rangeConditions])
                ->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Approved','Closed'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                })
                ->get()
                ;
            
            // Process each range
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                $payment_listings[$category][$range['end_date']] = $paymentRequestQuery->flatMap(function ($paymentRequest) use ($category, $timeStampStart, $timeStampEnd) {
                    return $paymentRequest
                        ->{$category}
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount');
                })->sum();
            }
        }

        foreach($validRanges as $range){
            $totalCashVouchers = $payment_listings['cashVouchers'][$range['end_date']];
            $totalCheckVouchers = $payment_listings['checkVouchers'][$range['end_date']];
            $totalPettyCashVouchers = $payment_listings['pettyCashVouchers'][$range['end_date']];
            $totalTelexVouchers = $payment_listings['telexVouchers'][$range['end_date']];
            $totalDisbursementVouchers = $payment_listings['disbursementVouchers'][$range['end_date']];
            $sum_payment_listings[$range['end_date']] = $totalCashVouchers + $totalCheckVouchers + $totalPettyCashVouchers + $totalTelexVouchers + $totalDisbursementVouchers;

            array_push($endOfRanges, $range['end_date']);
        }
        $dateRanges = $endOfRanges;

        return view('exports.reports.payment-listing.consolidated', [
            'period' => $period,
            'dateRanges' => $dateRanges,
            'payment_listings' => $payment_listings,
            'sum_payment_listings' => $sum_payment_listings
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
