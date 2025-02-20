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
        $projects = Project::where('organization_id', $this->organization_id)
            ->with(['invoices' => function ($query) use($reportDate){
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) {
                $query->where('category', 'progress-billing');
            })
            // ->search($search)
            ->sortable()
            ->get();

        $projectQuery = Project::where('organization_id', $this->organization_id)
            ->with(['invoices' => function ($query) use($reportDate){
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) {
                $query->where('category', 'progress-billing');
            })
            // ->search($search)
            ->sortable()
            ->get();

        $projectsx = Project::with([
            'invoices' => function ($query) use($reportDate){
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            },
            'invoices.histories' => function ($query) use($reportDate){
                $query->where('date', '<=', $reportDate);
            },
            'invoices.statusFlags', 
            ])
            ->where('organization_id', $this->organization_id)
            ->get();
        $projectCollection = [];
        $projectCwt = [];
        $projecTcr = [];
        $projectCollected = [];
        $projectPercent = [];
        $projectBilled = [];
        foreach ($projectsx as $project) {

            $totalCash = $project->invoices->flatMap(function ($invoice) use($reportDate) {
                return $invoice->histories->where('date', '<=', $reportDate)->pluck('pivot.amount');
            })->sum();
            $totalCwt = $project->invoices->filter(function ($invoice) use($reportDate) {
                return $invoice->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectCollection[$project->id] = $totalCash;
            
            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash) + floatval($totalCwt);

            $totalTcr = $project->invoices->filter(function ($invoice) use($reportDate) {
                return $invoice->tax_code_id !== null
                    && ! $invoice->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectTcr[$project->id] = $totalTcr;

            $percentOfValue = 0;
            $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set
            if ($project->invoices->isNotEmpty() && $denominator != 0) {
                $percentOfValue = ($project->invoices->sum('total') / $denominator) * 100;
            }
            $projectPercent[$project->id] = $percentOfValue;

            $invoicesWithoutHistory = $project->invoices->filter(function ($invoice) use($reportDate) {
                return $invoice->histories->where('date', '<=', $reportDate)->isEmpty();
            });
            $projectBilled[$project->id] = $invoicesWithoutHistory->sum('total');
        }
        // $accounts = ::query()
        //     ->where('organization_id', $this->organization_id);
        $rows = collect();
        $projects->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.reports.arc-report', 
            compact(
                'projects',
                'projectQuery',
                'projectCollection',
                'projectCwt',
                'projectCollected',
                'projectPercent',
                'projectBilled',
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
