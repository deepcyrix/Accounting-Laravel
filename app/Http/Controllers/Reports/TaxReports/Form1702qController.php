<?php

namespace App\Http\Controllers\Reports\TaxReports;

use App\Exports\Reports\TaxReports\Form1702qExport;
use App\Helpers\BIR1702QHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\Form1702qPrefillService as Form1702qQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class Form1702qController extends Controller
{
    public function index(Request $request, Form1702qQueryService $prefill)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;

        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);

        $periods = $this->resolvePeriodsForYear($year, $asOfDate, 3, false);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $quarterTo = $period['to']->copy();
            $ytdTo = ($period['ytd_to'] ?? $period['to'])->copy();
            $ytdFrom = ($period['ytd_from'] ?? $period['from']->copy()->startOfYear())->copy();

            $periodPrefills[] = $organization
                ? $prefill->build(
                    $organization->id,
                    $ytdFrom,
                    $ytdTo,
                    $period['from'],
                    $quarterTo,
                    $postingStatus
                )
                : $this->emptyPrefill($period['from'], $quarterTo, $postingStatus);
        }

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => '1702-Q'],
        ];

        return view('reports.tax-reports.form-1702q', [
            'breadcrumbs' => $breadcrumbs,
            'prefilled' => $periodPrefills[0] ?? $this->emptyPrefill($periods[0]['from'], $periods[0]['to'], $postingStatus),
            'periodPrefills' => $periodPrefills,
            'periods' => $periods,
            'asOfDate' => $asOfDate,
            'selectedYear' => $year,
            'postingStatus' => $postingStatus,
        ]);
    }

    public function generatePdf(Request $request, Form1702qQueryService $prefill)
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
            $quarterTo = $period['to']->copy();
            $ytdTo = ($period['ytd_to'] ?? $period['to'])->copy();
            $ytdFrom = ($period['ytd_from'] ?? $period['from']->copy()->startOfYear())->copy();

            $periodPrefill = $organization
                ? $prefill->build($organization->id, $ytdFrom, $ytdTo, $period['from'], $quarterTo, $postingStatus)
                : $this->emptyPrefill($period['from'], $quarterTo, $postingStatus);

            $data = $this->buildPdfData($organization, $year, (int) $period['from']->quarter, $periodPrefill);

            $tempPath = $tempDir.'/Form_1702Q_Q'.$period['from']->quarter.'_'.uniqid().'.pdf';
            BIR1702QHelper::generate($data, $tempPath);
            $pdfPaths[] = [
                'path' => $tempPath,
                'name' => 'Form_1702Q_Q'.$period['from']->quarter.'_'.$year.'.pdf',
            ];
        }

        $zipPath = $tempDir.'/Form_1702Q_'.($organization->code ?? 'report').'_'.$year.'_'.now()->format('Ymd_His').'.zip';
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
        $s2 = data_get($prefill, 'schedule2', []);
        $s3 = data_get($prefill, 'schedule3', []);
        $s4 = data_get($prefill, 'schedule4', []);
        $derived = data_get($prefill, 'derived', []);

        $normalRate = (float) data_get($prefill, 'meta.normal_rate', 0.25) * 100;

        return [
            'year_ended' => '12'.$year,
            'quarter' => min(max($quarter, 1), 3),
            'amended' => false,
            'tin' => (string) ($organization->tin ?? ''),
            'rdo_code' => (string) ($organization->rdo_code ?? ''),
            'taxpayer_name' => (string) ($organization->name ?? ''),
            'address' => (string) ($organization->primary?->entry_display_for_form ?? ''),
            'zip_code' => (string) ($organization->primary?->zip ?? ''),
            'contact_number' => (string) ($organization->primary?->contact_number ?? ''),
            'email' => (string) ($organization->email ?? ''),
            'deduction_method' => 'itemized',

            // Part II
            'item_14' => data_get($derived, 'tax_due_regular', 0),
            'item_15' => 0,
            'item_16' => data_get($derived, 'tax_due_regular', 0),
            'item_17' => data_get($derived, 'tax_due_special', 0),
            'item_18' => data_get($derived, 'aggregate_tax_due', 0),
            'item_19' => data_get($derived, 'total_credits', 0),
            'item_20' => (float) data_get($derived, 'aggregate_tax_due', 0) - (float) data_get($derived, 'total_credits', 0),
            'item_21' => 0,
            'item_22' => 0,
            'item_23' => 0,
            'item_24' => 0,
            'item_25' => (float) data_get($derived, 'aggregate_tax_due', 0) - (float) data_get($derived, 'total_credits', 0),

            // Schedule 2 (regular/normal)
            's2_1' => data_get($s2, 'sales', 0),
            's2_2' => data_get($s2, 'cost', 0),
            's2_3' => data_get($s2, 'gross_income', 0),
            's2_4' => data_get($s2, 'other_income', 0),
            's2_5' => data_get($s2, 'total_gross_income', 0),
            's2_6' => data_get($s2, 'deductions', 0),
            's2_7' => data_get($prefill, 'schedule2_q.taxable_income', 0),
            's2_8' => (float) data_get($s2, 'taxable_income', 0) - (float) data_get($prefill, 'schedule2_q.taxable_income', 0),
            's2_9' => data_get($s2, 'taxable_income', 0),
            's2_10' => $normalRate,
            's2_11' => (float) data_get($s2, 'taxable_income', 0) * ($normalRate / 100),
            's2_12' => data_get($s3, 'mcit', 0),
            's2_13' => data_get($derived, 'tax_due_regular', 0),

            // Schedule 3 (MCIT)
            's3_1' => data_get($s3, 'q1', 0),
            's3_2' => data_get($s3, 'q2', 0),
            's3_3' => data_get($s3, 'q3', 0),
            's3_4' => data_get($s3, 'total_gross_income', 0),
            's3_6' => data_get($s3, 'mcit', 0),

            // Schedule 4 (tax credits)
            's4_1' => data_get($s4, 'prior_year_excess', 0),
            's4_2' => data_get($s4, 'prior_quarter_tax_paid', 0),
            's4_3' => data_get($s4, 'prior_quarter_mcit_paid', 0),
            's4_4' => data_get($s4, 'prior_quarters_withheld', 0),
            's4_5' => data_get($s4, 'this_quarter_withheld', 0),
            's4_6' => data_get($s4, 'tax_paid_amended', 0),
            's4_a_amount' => data_get($s4, 'other_a', 0),
            's4_b_amount' => data_get($s4, 'other_b', 0),
            's4_7' => data_get($s4, 'total_credits', 0),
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
            new Form1702qExport(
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
                ]
            ),
            $request->file_name,
            auser(),
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()->route('portal.tax-reports.form-1702q', $request->except('file_name'))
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

    protected function resolvePeriodsForYear(int $year, Carbon $asOfDate, int $maxQuarter = 3, bool $includeAnnual = false): array
    {
        $periods = [];
        $maxQuarter = max(1, min($maxQuarter, 4));

        foreach (range(1, $maxQuarter) as $quarter) {
            $start = Carbon::create($year, (($quarter - 1) * 3) + 1, 1)->startOfQuarter();
            $end = $start->copy()->endOfQuarter();

            $periods[] = [
                'label' => $this->formatPeriodLabel($start, $end),
                'from' => $start,
                'to' => $end,
                'ytd_from' => $start->copy()->startOfYear(),
                'ytd_to' => $end->copy(),
            ];
        }

        if ($includeAnnual) {
            $end = $asOfDate->copy();
            $quarterStart = $end->copy()->startOfQuarter();

            $periods[] = [
                'label' => 'As of '.$end->format('M j, Y'),
                'from' => $quarterStart,
                'to' => $end,
                'ytd_from' => $quarterStart->copy(),
                'ytd_to' => $end->copy(),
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
            'schedule2' => $this->emptyIncomeStatement(),
            'schedule2_q' => $this->emptyIncomeStatement(),
            'schedule3' => [
                'q1' => 0, 'q2' => 0, 'q3' => 0,
                'total_gross_income' => 0, 'mcit_rate' => 0.02, 'mcit' => 0,
            ],
            'schedule4' => [
                'prior_year_excess' => 0, 'prior_quarter_tax_paid' => 0,
                'prior_quarter_mcit_paid' => 0, 'prior_quarters_withheld' => 0,
                'this_quarter_withheld' => 0, 'tax_paid_amended' => 0,
                'other_a' => 0, 'other_b' => 0, 'total_credits' => 0,
            ],
            'derived' => [
                'tax_due_special' => 0, 'tax_due_regular' => 0,
                'aggregate_tax_due' => 0, 'total_credits' => 0,
            ],
            'meta' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
                'entry_count' => 0,
                'ytd_entry_count' => 0,
                'status' => $status,
            ],
        ];
    }

    protected function emptyIncomeStatement(): array
    {
        return [
            'sales' => 0, 'cost' => 0, 'gross_income' => 0,
            'other_income' => 0, 'total_gross_income' => 0,
            'deductions' => 0, 'taxable_income' => 0,
        ];
    }
}
