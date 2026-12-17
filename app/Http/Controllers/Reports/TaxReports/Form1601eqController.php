<?php

namespace App\Http\Controllers\Reports\TaxReports;

use App\Exports\Reports\TaxReports\Form1601eqExport;
use App\Helpers\BIR1601EQHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\Form1601eqPrefillService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class Form1601eqController extends Controller
{
    public function index(Request $request, Form1601eqPrefillService $prefill)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;

        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $periods = $this->resolvePeriodsForYear($year, $asOfDate);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $organization
                ? $prefill->build($organization->id, $period['from'], $period['to'], $postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $postingStatus);
        }

        $currentPrefill = $periodPrefills[count($periodPrefills) - 1] ?? $this->emptyPrefill($periods[0]['from'], $periods[0]['to'], $postingStatus);
        $incompleteRows = collect($periodPrefills)
            ->flatMap(fn ($p) => $p['incomplete_rows'] ?? [])
            ->values()
            ->all();

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => '1601-EQ'],
        ];

        return view('reports.tax-reports.form-1601eq', [
            'breadcrumbs' => $breadcrumbs,
            'periods' => $periods,
            'periodPrefills' => $periodPrefills,
            'prefilled' => $currentPrefill,
            'atcRows' => $currentPrefill['atc_rows'] ?? [],
            'asOfDate' => $asOfDate,
            'selectedYear' => $year,
            'postingStatus' => $postingStatus,
            'incompleteRows' => $incompleteRows,
            'incompleteCount' => count($incompleteRows),
        ]);
    }

    public function generatePdf(Request $request, Form1601eqPrefillService $prefill)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;
        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $periods = $this->resolvePeriodsForYear($year, $asOfDate);

        $tempDir = storage_path('app/temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $pdfPaths = [];

        foreach ($periods as $period) {
            $periodPrefill = $organization
                ? $prefill->build($organization->id, $period['from'], $period['to'], $postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $postingStatus);

            $data = $this->buildPdfData($organization, $year, (int) $period['from']->quarter, $periodPrefill);

            $quarter = (int) $period['from']->quarter;
            $tempPath = $tempDir.'/Form_1601EQ_Q'.$quarter.'_'.uniqid().'.pdf';
            BIR1601EQHelper::generate($data, $tempPath);
            $pdfPaths[] = [
                'path' => $tempPath,
                'name' => 'Form_1601EQ_Q'.$quarter.'_'.$year.'.pdf',
            ];
        }

        $zipPath = $tempDir.'/Form_1601EQ_'.($organization->code ?? 'report').'_'.$year.'_'.now()->format('Ymd_His').'.zip';
        $zip = new \ZipArchive;
        $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        foreach ($pdfPaths as $file) {
            $zip->addFile($file['path'], $file['name']);
        }
        $zip->close();

        foreach ($pdfPaths as $file) {
            @unlink($file['path']);
        }

        return response()->download($zipPath, basename($zipPath))->deleteFileAfterSend(true);
    }

    protected function buildPdfData($organization, int $year, int $quarter, array $prefill): array
    {
        $totals = $prefill['totals'] ?? [];
        $rows = [];
        foreach (array_slice($prefill['atc_rows'] ?? [], 0, 6) as $row) {
            $rows[] = [
                'atc' => $row['atc'] ?? '',
                'tax_base' => (float) ($row['tax_base'] ?? 0),
                'tax_rate' => $row['tax_rate'] ?? '',
                'tax_withheld' => (float) ($row['tax_withheld'] ?? 0),
            ];
        }

        return [
            'year' => (string) $year,
            'quarter' => $quarter,
            'amended' => false,
            'any_tax_withheld' => (float) ($totals['total_taxes_withheld'] ?? 0) > 0,
            'num_sheets' => '0',
            'tin' => (string) ($organization->tin ?? ''),
            'rdo_code' => (string) ($organization->rdo_code ?? ''),
            'withholding_agent_name' => (string) ($organization->name ?? ''),
            'address' => (string) ($organization->primary?->entry_display_for_form ?? ''),
            'zip_code' => (string) ($organization->primary?->zip ?? ''),
            'contact_number' => (string) ($organization->primary?->contact_number ?? ''),
            'email' => (string) ($organization->email ?? ''),
            'category' => 'private',
            'rows' => $rows,
            'item_19' => $totals['total_taxes_withheld'] ?? 0,
            'item_20' => $totals['remittance_1st_month'] ?? 0,
            'item_21' => $totals['remittance_2nd_month'] ?? 0,
            'item_22' => $totals['remittance_3rd_month'] ?? 0,
            'item_23' => $totals['tax_remitted_previously'] ?? 0,
            'item_24' => $totals['over_remittance_previous_quarter'] ?? 0,
            'item_25' => $totals['other_payments_made'] ?? 0,
            'item_26' => $totals['total_remittances_made'] ?? 0,
            'item_27' => $totals['tax_still_due'] ?? 0,
            'item_28' => $totals['surcharge'] ?? 0,
            'item_29' => $totals['interest'] ?? 0,
            'item_30' => $totals['compromise'] ?? 0,
            'item_31' => $totals['total_amount_still_due'] ?? 0,
        ];
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255',
        ]);

        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;
        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);

        ProcessExport::dispatch(
            new Form1601eqExport(
                $organization?->id,
                $asOfDate->toDateString(),
                $postingStatus,
                [
                    'tin' => (string) ($organization->tin ?? ''),
                    'rdo_code' => (string) ($organization->rdo_code ?? ''),
                    'name' => (string) ($organization->name ?? ''),
                    'address' => (string) ($organization->primary?->entry_display_for_form ?? ''),
                    'contact_number' => (string) ($organization->primary?->contact_number ?? ''),
                    'email' => (string) ($organization->email ?? ''),
                    'zip_code' => (string) ($organization->primary?->zip ?? ''),
                ]
            ),
            $request->file_name,
            auser(),
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()->route('portal.tax-reports.form-1601eq', $request->except('file_name'))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function resolveYear(Request $request): int
    {
        $year = (int) $request->input('year', now()->year);

        return $year >= 2000 && $year <= ((int) now()->year + 1) ? $year : (int) now()->year;
    }

    protected function resolveAsOfDate(Request $request, int $year): Carbon
    {
        if ($request->filled('as_of_date') && ! $request->filled('year')) {
            return Carbon::parse($request->input('as_of_date'))->startOfDay();
        }

        $endOfYear = Carbon::create($year, 12, 31)->startOfDay();

        return $year === (int) now()->year ? now()->startOfDay()->min($endOfYear) : $endOfYear;
    }

    protected function resolvePeriodsForYear(int $year, Carbon $asOfDate): array
    {
        $periods = [];

        foreach ([1, 2, 3, 4] as $quarter) {
            $start = Carbon::create($year, (($quarter - 1) * 3) + 1, 1)->startOfQuarter();
            $end = $start->copy()->endOfQuarter();

            $periods[] = [
                'label' => $this->formatPeriodLabel($start, $end),
                'from' => $start,
                'to' => $end,
            ];
        }

        return $periods;
    }

    protected function formatPeriodLabel(Carbon $from, Carbon $to): string
    {
        $quarter = '(Q'.$from->quarter.') ';

        if ($from->isSameDay($from->copy()->startOfQuarter()) && $to->isSameDay($from->copy()->endOfQuarter())) {
            return $quarter.$from->format('M').'-'.$to->format('M').' '.$from->format('Y');
        }

        return $quarter.$from->format('M j').'-'.$to->format('M j, Y');
    }

    protected function emptyPrefill(?Carbon $from = null, ?Carbon $to = null, string $status = 'Posted'): array
    {
        return [
            'atc_rows' => [],
            'incomplete_rows' => [],
            'totals' => [
                'total_taxes_withheld' => 0.0,
                'remittance_1st_month' => 0.0,
                'remittance_2nd_month' => 0.0,
                'remittance_3rd_month' => 0.0,
                'tax_remitted_previously' => 0.0,
                'over_remittance_previous_quarter' => 0.0,
                'other_payments_made' => 0.0,
                'total_remittances_made' => 0.0,
                'tax_still_due' => 0.0,
                'surcharge' => 0.0,
                'interest' => 0.0,
                'compromise' => 0.0,
                'total_penalties' => 0.0,
                'total_amount_still_due' => 0.0,
            ],
            'meta' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
                'entry_count' => 0,
                'status' => $status,
            ],
        ];
    }
}
