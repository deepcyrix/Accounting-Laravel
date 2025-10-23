<?php

namespace App\Exports\Reports\RollingCash\PerProject;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AnticipatedBudgetAllocation implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    use Exportable;

    public $organization_id;

    public $reportDate;

    public $period;

    public $projectCode;

    public $categories;

    public function __construct($organization_id, $reportDate, $period, $projectCode, $categories)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->projectCode = $projectCode;
        $this->categories = $categories;
    }

    public function title(): string
    {
        return 'Schedule 5: Anticipated Budget Allocation';
    }

    public function view(): View
    {
        $project = Project::whereCode($this->projectCode)->first();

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

        $budgetAllocations = $project->budgetAllocations()
            ->with([
                'project',
                'payee',
                'allocationItems'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Processed');
            })
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('approx_date', '<=', end($rangeFromNow));
            })
            ->orderBy('approx_date')
            // ->paginate(50, ['*'], 'budgetAllocations')
            ->get();

        return view('exports.reports.rolling-cash.per-project.anticipated-budget-allocations',[
            'budgetAllocations' => $budgetAllocations
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }
}
