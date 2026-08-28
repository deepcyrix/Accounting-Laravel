<?php

namespace App\Exports\Reports\ApAging;

use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
use App\Services\Reports\ApAgingReport\DetailedService;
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

    public $reportDate;

    public $categories;

    public $sort;

    public $direction;

    public $search;

    public function __construct($organization_id, $reportDate, $categories, $sort = 'defaultSort', $direction = 'asc', $search = '')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->categories = $categories;
        $this->search = $search;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function view(): View
    {
        $organization = $this->organization_id;
        $search = $this->search;

        $reportDate = $this->reportDate ? date('Y-m-d', strtotime($this->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();


        $paymentRequests = PaymentRequest::where('organization_id', $this->organization_id)
            ->search($search)
            ->with('payee')
            ->where('request_date', '<=', $reportDate->copy())
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['For Approval', 'Approved']);
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('req_payment_date');

        $detailedService = new \App\Services\Reports\ApAgingReport\DetailedService();
        $paymentRequests = $detailedService->sortAndPaginate($paymentRequests, false, $reportDate, $this->sort, $this->direction);

        $paymentRequestsRep = PaymentRequest::where('organization_id', $this->organization_id)
            ->search($search)
            ->with([
                'payee',
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers'
            ])
            ->where('request_date', '<=', $reportDate->copy())
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['For Approval', 'Approved']);
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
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
            ->where('req_payment_date', '>=', $reportDate->startOfDay()->copy())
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
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            // 'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
