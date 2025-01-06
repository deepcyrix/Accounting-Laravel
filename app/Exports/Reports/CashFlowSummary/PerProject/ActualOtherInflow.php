<?php

namespace App\Exports\Reports\CashFlowSummary\PerProject;

use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ActualOtherInflow implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $project;

    public function __construct($organization_id, $startDate, $endDate, $period, $project)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->project = $project;
    }

    public function title(): string
    {
        return "Actual Other Inflows";
    }

    public function view(): View
    {
        $projects = Project::where('organization_id', $this->organization_id)->get();
        $requestProject = Project::whereId($this->project)->first();
        $project = $requestProject ?? $projects[0];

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
        $endOfRanges = [];

        $otherInflows = collect();

         // Preload other inflows
        $preloadOtherInflows = $project->otherInflows()
            ->whereNotNull('received_date')
            ->with('bankTransactions')
            ->whereHas('bankTransactions', function($query) {
                $query->where('recon_status','reconciled');
            })
            ->get();

        $actual_other_inflows = [];

        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();
            
            array_push($endOfRanges, $range['end_date']);

            $otherInflowsForRange = $preloadOtherInflows
                ->filter(function ($inflow) use ($range, $timeStampStart, $timeStampEnd) {
                    // return Carbon::parse($inflow->received_date)
                    //     ->between($range['start_date'], $range['end_date']);
                    return $inflow->bankTransactions->contains(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                        return Carbon::parse($transaction->date)
                            ->between($timeStampStart, $timeStampEnd);
                    });
                });
            $otherInflows = $otherInflowsForRange;
            $actual_other_inflows[$range['end_date']] = $otherInflows->flatMap(function ($inflow) use ($range, $timeStampStart, $timeStampEnd){
                return $inflow
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })
            ->sum();
        }

        $dateRanges = $endOfRanges;


        return view('exports.reports.cashflow-summary.per-project.actual-other-inflows',[
            'project' => $project,
            'period' => $this->period,
            'dateRanges' => $dateRanges,
            'preloadOtherInflows' => $preloadOtherInflows,
            'actual_other_inflows' => $actual_other_inflows,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1
        ];
    }
}
