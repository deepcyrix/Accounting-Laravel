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
            $projectData = $this->getProjectCollectionData($project);

            // $projectAR[$project->id] = $projectData['total_collection_amount'];

            $totalCash = $project->invoices->flatMap(function ($invoice) {
                return $invoice->histories->pluck('amount');
            })->sum();
            // $totalCash = $projectData['total_actual_collected'];
            // $totalCash = $totalFull + $totalOnHand + $totalPartial;
            $totalCwt = $project->invoices->filter(function ($invoice) {
                return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectCollection[$project->id] = $totalCash;
            // $projectCollection[$project->id] = $projectData['total_collection_amount'];
            
            // $totalCwt = $project->invoices->flatMap(function ($invoice) {
            //     return $invoice->histories->where('type', 'others')->pluck('amount');
            // })->sum();
            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash) + floatval($totalCwt);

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

    function getProjectCollectionData($project)
    {
        $projectRaw = DB::table('invoices')
            ->leftJoin('collection_history_invoice', 'collection_history_invoice.invoice_id', '=', 'invoices.id')
            ->leftJoin('status_flags as on_hand_flags', function ($join) {
                $join->on('invoices.id', '=', 'on_hand_flags.flaggable_id')
                    ->where('on_hand_flags.flaggable_type', '=', 'App\\Models\\Inflows\\Invoice')
                    ->where('on_hand_flags.name', '=', 'Tax certificate on-hand');
            })
            ->select(
                'invoices.id',
                'invoices.project_id',
                'invoices.total',
                'invoices.ewt',
                'invoices.ptd',
                'invoices.balance',
                DB::raw('SUM(collection_history_invoice.amount) AS sum_collection_history_amount'),
                DB::raw('SUM(IF(on_hand_flags.id IS NOT NULL, invoices.ewt, 0)) AS total_invoice_ewt_on_hand'),
                DB::raw('SUM(IF(on_hand_flags.id IS NULL AND invoices.tax_code_id IS NOT NULL, invoices.ewt, 0)) AS total_invoice_ewt_receivable')
            )
            ->where('category', 'progress-billing')
            ->where('invoices.project_id', $project->id)
            ->groupBy(
                'invoices.id',
                'invoices.project_id',
                'invoices.total',
                'invoices.ewt',
                'invoices.ptd',
                'invoices.balance'
            )
            ->get();

        $totalCollectionAmount = $projectRaw->sum('sum_collection_history_amount');
        $totalEwt = $projectRaw->sum('ewt');
        $totalInvoiceAmount = $projectRaw->sum('total');
        $totalPaidToDate = $projectRaw->sum('ptd');
        $totalInvoiceBalance = $projectRaw->sum('balance');
        $totalEwtOnHand = $projectRaw->sum('total_invoice_ewt_on_hand');
        $totalEwtReceivable = $projectRaw->sum('total_invoice_ewt_receivable');
        $actualCollected = $totalCollectionAmount + $totalEwtOnHand;
        $outstanding = $totalInvoiceBalance;

        return [
            'total_collection_amount' => $totalCollectionAmount,
            'total_invoice_amount' => $totalInvoiceAmount,
            'total_paid_to_date' => $totalPaidToDate,
            'total_ewt' => $totalEwt,
            'total_ewt_on_hand' => $totalEwtOnHand,
            'total_ewt_receivable' => $totalEwtReceivable,
            'total_actual_collected' => $actualCollected,
            'outstanding' => $outstanding
        ];
    }
}
