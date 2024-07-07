<?php

namespace App\Exports\Reports;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ArcExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public function __construct($organization_id)
    {
        $this->organization_id = $organization_id;
    }

    public function view(): View
    {
        $projects = Project::where('organization_id', $this->organization_id)
            ->with(['invoices' => function ($query) {
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) {
                $query->where('category', 'progress-billing');
            })
            // ->search($search)
            ->sortable()
            ->get();

        $projectQuery = Project::where('organization_id', $this->organization_id)
            ->with(['invoices' => function ($query) {
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) {
                $query->where('category', 'progress-billing');
            })
            // ->search($search)
            ->sortable()
            ->get();

        $projectsx = Project::with([
            'invoices' => function ($query) {
                $query->where('category', 'progress-billing');
            },
            'invoices.histories',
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
            $totalFull = $project->invoices->filter(function ($invoice){
                return $invoice->currentStatus()->name === 'Fully collected';
            })->sum('total');
            $totalOnHand = $project->invoices->filter(function ($invoice){
                return $invoice->currentStatus()->name === 'Tax certificate on-hand';
                // return $invoice->statusFlags->sortBy('created_at')->first()->name === 'Tax certificate on-hand';
            })->sum('total');

            $totalPartial = $project->invoices->filter(function ($invoice){
                return $invoice->currentStatus()->name === 'Partially collected';
                // return $invoice->statusFlags->sortBy('created_at')->first()->name === 'Partially collected';
            })->sum('ptd');

            $projectAR[$project->id] = $totalFull + $totalOnHand + $totalPartial;

            // $totalCash = $project->invoices->flatMap(function ($invoice) {
            //     return $invoice->histories->pluck('amount');
            // })->sum();
            $totalCash = $totalFull + $totalOnHand + $totalPartial;
            $totalCwt = $project->invoices->filter(function ($invoice) {
                return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            // $totalCash -= $totalCwt;
            $projectCollection[$project->id] = $totalFull + $totalOnHand + $totalPartial - $totalCwt;

            // $totalCwt = $project->invoices->flatMap(function ($invoice) {
            //     return $invoice->histories->where('type', 'others')->pluck('amount');
            // })->sum();
            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash);

            $totalTcr = $project->invoices->filter(function ($invoice) {
                return $invoice->tax_code_id !== null
                    && ! $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectTcr[$project->id] = $totalTcr;

            $percentOfValue = 0;
            $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set
            if ($project->invoices->isNotEmpty() && $denominator != 0) {
                $percentOfValue = ($project->invoices->sum('total') / $denominator) * 100;
            }
            $projectPercent[$project->id] = $percentOfValue;

            $invoicesWithoutHistory = $project->invoices->filter(function ($invoice) {
                return $invoice->histories->isEmpty();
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
                'rows'
            ));
    }
    public function columnFormats(): array
    {
        return [
            // 'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Balance Column e.g 12,000.00
            // 'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // TV Item Amount Column e.g 12,000.00
        ];
    }
}
