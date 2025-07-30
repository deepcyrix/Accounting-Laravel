<?php

namespace App\Exports\Reports\RollingCash\Consolidated;


use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\BudgetAllocation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AnticipatedDisbursements implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;

    public $reportDate;

    public $period;

    public $categories;

    public function __construct($organization_id, $reportDate, $period, $categories)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->categories = $categories;
    }
    
    public function title(): string
    {
        return "Schedule 3: Anticipated Disbursements";
    }

    public function view() : View
    {
        $titleRange = getTitleRangeRolling($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $paymentRequests = PaymentRequest::where('organization_id', $this->organization_id)
            ->with([
                'project',
                'payee'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where('req_payment_date', '<=', end($rangeFromNow))
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved','Uploaded PDF'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->orderBy('req_payment_date')
            // ->paginate(50, ['*'], 'paymentRequests')
            ->get();

        return view('exports.reports.rolling-cash.consolidated.anticipated-disbursements',[
            'paymentRequests' => $paymentRequests,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }
}
