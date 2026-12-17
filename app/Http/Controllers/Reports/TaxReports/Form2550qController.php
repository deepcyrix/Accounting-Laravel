<?php

namespace App\Http\Controllers\Reports\TaxReports;

use App\Exports\Reports\TaxReports\Form2550qExport;
use App\Helpers\BIR2550QHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\Form2550qPrefillService as Form2550qQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class Form2550qController extends Controller
{
    public function index(Request $request, Form2550qQueryService $prefill)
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

        $incompleteRows = collect($periodPrefills)
            ->flatMap(fn ($p) => $p['incomplete_rows'] ?? [])
            ->values()
            ->all();
        $incompleteCount = count($incompleteRows);

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => '2550-Q'],
        ];

        return view('reports.tax-reports.form-2550q', [
            'breadcrumbs' => $breadcrumbs,
            'prefilled' => $periodPrefills[0] ?? $this->emptyPrefill($periods[0]['from'], $periods[0]['to'], $postingStatus),
            'periodPrefills' => $periodPrefills,
            'periods' => $periods,
            'asOfDate' => $asOfDate,
            'selectedYear' => $year,
            'from' => $periods[0]['from'],
            'to' => $periods[0]['to'],
            'postingStatus' => $postingStatus,
            'incompleteRows' => $incompleteRows,
            'incompleteCount' => $incompleteCount,
        ]);
    }

    public function generatePdf(Request $request, Form2550qQueryService $prefill)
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

            $data = $this->buildPdfData($organization, $year, $period, $periodPrefill);

            $quarter = (int) $period['from']->quarter;
            $tempPath = $tempDir.'/Form_2550Q_Q'.$quarter.'_'.uniqid().'.pdf';
            BIR2550QHelper::generate($data, $tempPath);
            $pdfPaths[] = [
                'path' => $tempPath,
                'name' => 'Form_2550Q_Q'.$quarter.'_'.$year.'.pdf',
            ];
        }

        $zipPath = $tempDir.'/Form_2550Q_'.($organization->code ?? 'report').'_'.$year.'_'.now()->format('Ymd_His').'.zip';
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

    protected function buildPdfData($organization, int $year, array $period, array $prefill): array
    {
        $vatable = (float) data_get($prefill, 'sales.vatable_sales', 0);
        $zero = (float) data_get($prefill, 'sales.zero_rated_sales', 0);
        $exempt = (float) data_get($prefill, 'sales.exempt_sales', 0);
        $outputTaxDue = $vatable * 0.12;

        $domestic = (float) data_get($prefill, 'purchases.domestic_purchases', 0);
        $servicesNr = (float) data_get($prefill, 'purchases.services_non_residents', 0);
        $importations = (float) data_get($prefill, 'purchases.importations', 0);
        $domNoInput = (float) data_get($prefill, 'purchases.domestic_no_input', 0);
        $vatExemptImport = (float) data_get($prefill, 'purchases.vat_exempt_importations', 0);

        $domInputTax = $domestic * 0.12;
        $servicesNrInputTax = $servicesNr * 0.12;
        $importationsInputTax = $importations * 0.12;
        $inputTaxCurrent = $domInputTax + $servicesNrInputTax + $importationsInputTax;
        $totalAllowable = $inputTaxCurrent;
        $netVat = $outputTaxDue - $totalAllowable;
        $withheld = (float) data_get($prefill, 'withheld', 0);
        $totalCredits = $withheld;
        $taxStill = $netVat - $totalCredits;

        return [
            'year_ended' => '12'.$year,
            'quarter' => (int) $period['from']->quarter,
            'period_from' => $period['from']->format('mdY'),
            'period_to' => $period['to']->format('mdY'),
            'amended' => false,
            'short_period' => false,
            'tin' => (string) ($organization->tin ?? ''),
            'rdo_code' => (string) ($organization->rdo_code ?? ''),
            'taxpayer_name' => (string) ($organization->name ?? ''),
            'address' => (string) ($organization->primary?->entry_display_for_form ?? ''),
            'zip_code' => (string) ($organization->primary?->zip ?? ''),
            'contact_number' => (string) ($organization->primary?->contact_number ?? ''),
            'email' => (string) ($organization->email ?? ''),
            'item_15' => $netVat,
            'item_16' => $withheld,
            'item_17' => 0,
            'item_18' => 0,
            'item_19' => 0,
            'item_20' => $totalCredits,
            'item_21' => $taxStill,
            'item_22' => 0,
            'item_23' => 0,
            'item_24' => 0,
            'item_25' => 0,
            'item_26' => $taxStill,
            'item_31a' => $vatable,
            'item_31b' => $outputTaxDue,
            'item_32a' => $zero,
            'item_33a' => $exempt,
            'item_34a' => $vatable + $zero + $exempt,
            'item_34b' => $outputTaxDue,
            'item_37b' => $outputTaxDue,
            'item_38b' => 0,
            'item_39b' => 0,
            'item_40b' => 0,
            'item_41b' => 0,
            'item_42b' => 0,
            'item_43b' => 0,
            'item_44a' => $domestic,
            'item_44b' => $domInputTax,
            'item_45a' => $servicesNr,
            'item_45b' => $servicesNrInputTax,
            'item_46a' => $importations,
            'item_46b' => $importationsInputTax,
            'item_47a' => 0,
            'item_47b' => 0,
            'item_48a' => $domNoInput,
            'item_49a' => $vatExemptImport,
            'item_50a' => $domestic + $servicesNr + $importations + $domNoInput + $vatExemptImport,
            'item_50b' => $inputTaxCurrent,
            'item_51b' => $inputTaxCurrent,
            'item_52b' => 0,
            'item_53b' => 0,
            'item_54b' => 0,
            'item_55b' => 0,
            'item_56b' => 0,
            'item_57b' => 0,
            'item_58b' => 0,
            'item_59b' => 0,
            'item_60b' => $totalAllowable,
            'item_61b' => $netVat,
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
            new Form2550qExport(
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

        return redirect()->route('portal.tax-reports.form-2550q', $request->except('file_name'))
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
        return '(Q'.$from->quarter.') '.$from->format('M').'-'.$to->format('M').' '.$from->format('Y');
    }

    protected function emptyPrefill(?Carbon $from = null, ?Carbon $to = null, string $status = 'Posted'): array
    {
        return [
            'sales' => [
                'vatable_sales' => 0,
                'zero_rated_sales' => 0,
                'exempt_sales' => 0,
            ],
            'purchases' => [
                'domestic_purchases' => 0,
                'domestic_purchases_input_tax' => 0,
                'services_non_residents' => 0,
                'services_non_residents_input_tax' => 0,
                'importations' => 0,
                'importations_input_tax' => 0,
                'domestic_no_input' => 0,
                'vat_exempt_importations' => 0,
                'capital_goods_input_tax' => 0,
            ],
            'withheld' => 0,
            'incomplete_rows' => [],
            'incomplete_count' => 0,
            'meta' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
                'entry_count' => 0,
                'status' => $status,
            ],
        ];
    }
}
