<?php

namespace App\Exports\Reports\RollingCash\PerProject;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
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

    public function __construct($organization_id, $reportDate, $period, $projectCode)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->projectCode = $projectCode;
    }

    public function title(): string
    {
        return 'Schedule 4: Anticipated Budget Allocation';
    }

    public function view(): View
    {
        $project = Project::whereCode($this->projectCode)->first();

        $titleRange = $this->getTitleRange($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $budgetAllocations = $project->budgetAllocations()
            ->with([
                'project',
                'payee',
                'allocationItems'
            ])
            ->whereIn('status', ['active'])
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

    public function getTitleRange($date, $type)
    {
        switch ($type) {
            case 'weekly':
                $rangeBefore = weeksBefore(5, $date);
                $rangeFromNow = weeksFromNow(5, $date);
                $title = 'Weekly Rolling Cash Flow Forecast';
                break;
            case 'monthly':
                $rangeBefore = monthsBefore(5, $date);
                $rangeFromNow = monthsFromNow(5, $date);
                $title = 'Monthly Rolling Cash Flow Forecast';
                break;
            case 'quarterly':
                $rangeBefore = quartersBefore(4, $date);
                $rangeFromNow = quartersFromNow(5, $date);
                $title = 'Quarterly Rolling Cash Flow Forecast';
                break;
            case 'annually':
                $rangeBefore = yearsBefore(4, $date);
                $rangeFromNow = yearsFromNow(5, $date);
                $title = 'Yearly Rolling Cash Flow Forecast';
                break;
            default:
                $rangeBefore = daysBefore(5, $date);
                $rangeFromNow = daysFromNow(5, $date);
                $title = 'Daily Rolling Cash Flow Forecast';
                break;
        }

        return $titleRange = [
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'title' => $title,
        ];
    }
}
