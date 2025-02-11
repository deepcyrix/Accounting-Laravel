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

class DetailedReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $select_vouchers;

    public function __construct($organization_id, $startDate, $endDate, $period, $select_vouchers)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->select_vouchers = $select_vouchers;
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
                    ->get()
            );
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


        return view('exports.reports.payment-listing.detailed',[
            'period' => $period,
            'dateRanges' => $dateRanges,
            'validRanges' => $validRanges,
            'payment_listings' => $payment_listings,
            'paymentRequests' => $paymentRequests,
            'select_vouchers' => $this->select_vouchers ?? 'All',
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
