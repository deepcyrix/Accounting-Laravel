<?php

namespace App\Exports\Reports\ApAging;

use App\Models\Outflows\PaymentRequest;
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

    public $reportDate;

    public function __construct($organization_id, $reportDate)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
    }

    public function view(): View
    {
        $organization = $this->organization_id;

        $reportDate = $this->reportDate ? date('Y-m-d', strtotime($this->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $paymentRequests = PaymentRequest::where('organization_id', $this->organization_id)
            ->with('payee')
            ->where('request_date', '<=', $reportDate->copy())
            ->sortable()
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['For Printing', 'Approved'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->orderBy('req_payment_date')
            ->get()
            ;

        $paymentRequestsRep = PaymentRequest::where('organization_id', $this->organization_id)
            ->with([
                'payee',
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers'
            ])
            ->where('request_date', '<=', $reportDate->copy())
            ->sortable()
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['For Printing', 'Approved'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->orderBy('request_date')
            ->get()
            ;

        $gross_amount = $paymentRequestsRep->sum('total_amt');
        $unpaid_amount = $gross_amount - $paymentRequestsRep
            ->flatMap(function ($paymentRequest) use($reportDate){
                return $paymentRequest
                    ->relatedVoucher()
                    ->where('date', '<=', $reportDate->copy())
                    ->pluck('pivot.amount');
            })->sum();
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                return $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            })
            ->sum();
        $less_thirty = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<=', $oneDayAgo)
            ->where('req_payment_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $thirty_sixty = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $thirtyDaysAgo)
            ->where('req_payment_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $sixty_ninety = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $sixtyDaysAgo)
            ->where('req_payment_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $more_ninety = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

        $rows = collect();
        $paymentRequests->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.reports.ap-aging.detailed', compact(
            'organization',
            'paymentRequests',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'ninetyDaysAgo',
            'reportDate',
            'rows'
        ));
    }

    public function columnFormats(): array
    {
        return [];
    }
}
