<?php

namespace App\Exports\Reports;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ArcExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $reportDate;

    public function __construct($organization_id, $reportDate)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
    }

    public function view(): View
    {
        $reportDate = $this->reportDate;
        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $projects = Project::where('organization_id', $this->organization_id)
            ->with([
                'invoices' => function ($query) use($reportDate){
                    $query->where('inv_date', '<=', $reportDate);
                    $query->where('category', 'progress-billing');
                },
                'customer',
                'arc',
            ])
            ->whereHas('invoices', function ($query) use($reportDate) {
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            })
            // ->search($search)
            ->sortable()
            ->get();

        $projectQuery = Project::where('organization_id', $this->organization_id)
            ->with(['invoices' => function ($query) use($reportDate){
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
                $query->withSum(['histories as paid_cash'=> function ($query) use ($reportDate) {
                    $query->where('date', '<=', $reportDate);
                }],'collection_history_invoice.amount');
                $query->withSum(['statusFlags as total_cwt'=> function ($query) use ($reportDate) {
                    $query->where('created_at', '<=', $reportDate);
                    $query->where('name', 'Tax certificate on-hand');
                }],'invoices.ewt');
                $query->groupBy('code');
            }])
            ->withSum(['invoices as total_tcr'=> function ($query) use ($reportDate) {
                $query->whereNotNull('tax_code_id')
                    ->whereDoesntHave('statusFlags', function ($statusQuery) use ($reportDate) {
                        $statusQuery->where('created_at', '<=', $reportDate)
                                    ->where('name', 'Tax certificate on-hand');
                    });
            }],'ewt')
            ->whereHas('invoices', function ($query) use($reportDate) {
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            })
            // ->search($search)
            ->sortable()
            ->get();

        $projectCollection = [];
        $projectCwt = [];
        $projecTcr = [];
        $projectCollected = [];
        $projectPercent = [];
        foreach ($projectQuery as $project) {

            $totalCash = $project->invoices->sum('paid_cash');
            $totalCwt = $project->invoices->sum('total_cwt');
            $projectCollection[$project->id] = $totalCash;
            
            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash) + floatval($totalCwt);

            $totalTcr = $project->total_tcr;
            $projectTcr[$project->id] = $totalTcr;

            $percentOfValue = 0;
            $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set
            if ($project->invoices->isNotEmpty() && $denominator != 0) {
                $percentOfValue = ($project->invoices->sum('total') / $denominator) * 100;
            }
            $projectPercent[$project->id] = $percentOfValue;
        }
        // $accounts = ::query()
        //     ->where('organization_id', $this->organization_id);
        $rows = collect();
        $projects->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });
        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

        return view('exports.reports.arc-report', 
            compact(
                'projects',
                'projectQuery',
                'projectCollection',
                'projectCwt',
                'projectCollected',
                'projectPercent',
                'projectTcr',
                'rows',
                'reportDate'
            ));
    }
    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'P' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'Q' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'R' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
