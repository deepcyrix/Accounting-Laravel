<?php
// AI-CONTEXT-NOTE:{"R":"Excel export for the Per Vendor AP Aging Report rendering exports/reports/ap-aging/per-vendor with vendor rows and bucket totals, honoring search and categories filters to match the web table.","IDD":[{"?":"Constructor receives (organization_id, reportDate, categories, search); reportDate comes from session set by preparePerVendorData"},{"?":"search must be applied to the Vendor query AND the paymentRequestsRep totals query, matching ApAgingReportController@preparePerVendorData"}],"A":[{"!!!":"app/Http/Controllers/Reports/ApAgingReportController.php","CRITICAL":"exportPerVendor() builds this class; constructor arg order changes break the export"},{"!":"resources/views/exports/reports/ap-aging/per-vendor.blade.php","How it's affected":"consumes vendors + bucket totals produced here"}],"AB":[{"?":"Vendor/PaymentRequest scopes (search) and latestStatus/categories relations","What changes to it impact this file":"alter exported rows/totals"}],"E":[{"!!!":"Export with a search term active must contain only matching vendors/totals like the filtered web table"},{"!!":"Categories filter still applied when provided"},{"*":"php -l after edits"}]}

namespace App\Exports\Reports\ApAging;

use App\Models\Core\Category;
use App\Models\Vendor;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PerVendor implements FromView, ShouldAutoSize, WithColumnFormatting
{
    public $organization_id;

    public $reportDate;

    public $categories;

    public $search;

    public function __construct($organization_id, $reportDate, $categories, $search = '')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->categories = $categories;
        $this->search = $search;
    }

    /**
    * @return \Illuminate\Contracts\View\View
    */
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

        $vendors = Vendor::where('organization_id', $this->organization_id)
            ->search($search)
            ->with([
                'paymentRequests' => function ($query) use ($reportDate, $allCategoryIds){
                    $query->where('organization_id', $this->organization_id);
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['For Approval', 'Approved']);
                    });
                    $query->where('request_date', '<=', $reportDate->copy());
                    $query->orderBy('req_payment_date');
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->whereHas('paymentRequests', function ($query) use ($reportDate, $allCategoryIds) {
                $query->where('organization_id', $this->organization_id);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->whereIn('name', ['For Approval', 'Approved']);
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
                $query->where('request_date', '<=', $reportDate->copy());
                $query->orderBy('req_payment_date');
            })
            ->get()
            ;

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
            ->sortable()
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

        $grand_total = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })->sum();
        $grand_total = $grand_total > 0 ? max($grand_total, 1) : 0;


        return view('exports.reports.ap-aging.per-vendor', compact(
            'organization',
            'vendors',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'ninetyDaysAgo',
            'reportDate',
            'grand_total',
        ));
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
