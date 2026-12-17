<?php

namespace App\Http\Controllers\Reports\TaxReports;

use App\Helpers\BIR1702RTHelper;
use App\Http\Controllers\Controller;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\Form1702rtPrefillService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class Form1702rtController extends Controller
{
    public function index(Request $request, Form1702rtPrefillService $prefill)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;

        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $deductionMethod = $request->input('deduction_method', 'itemized');
        if (! in_array($deductionMethod, ['itemized', 'osd'], true)) {
            $deductionMethod = 'itemized';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);

        $periods = $this->resolvePeriods($year, $asOfDate);
        $from = Carbon::create($year, 1, 1)->startOfYear();
        $to = $asOfDate->copy()->endOfDay();

        $prefilled = $organization
            ? $prefill->build($organization->id, $from, $to, $postingStatus, $deductionMethod)
            : $this->emptyPrefill($year, $asOfDate, $postingStatus, $deductionMethod);

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => '1702-RT'],
        ];

        return view('reports.tax-reports.form-1702rt', [
            'breadcrumbs' => $breadcrumbs,
            'prefilled' => $prefilled,
            'periods' => $periods,
            'asOfDate' => $asOfDate,
            'selectedYear' => $year,
            'postingStatus' => $postingStatus,
            'deductionMethod' => $deductionMethod,
            'organization' => $organization,
        ]);
    }

    public function generatePdf(Request $request, Form1702rtPrefillService $prefill)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;

        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $deductionMethod = $request->input('deduction_method', 'itemized');
        if (! in_array($deductionMethod, ['itemized', 'osd'], true)) {
            $deductionMethod = 'itemized';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $from = Carbon::create($year, 1, 1)->startOfYear();
        $to = $asOfDate->copy()->endOfDay();

        $prefilled = $organization
            ? $prefill->build($organization->id, $from, $to, $postingStatus, $deductionMethod)
            : $this->emptyPrefill($year, $asOfDate, $postingStatus, $deductionMethod);

        $data = $this->buildPdfData($organization, $year, $prefilled, $deductionMethod);

        $tempDir = storage_path('app/temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $fileName = 'Form_1702RT_'.($organization->code ?? 'report').'_'.$year.'_'.now()->format('Ymd_His').'.pdf';
        $tempPath = $tempDir.'/'.$fileName;

        BIR1702RTHelper::generate($data, $tempPath);

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    protected function buildPdfData($organization, int $year, array $prefilled, string $deductionMethod = 'itemized'): array
    {
        $p4 = data_get($prefilled, 'part4', []);

        $item14 = (float) data_get($p4, 'item_43', 0);
        $item15 = collect([44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54])->sum(fn ($n) => (float) data_get($p4, "item_{$n}", 0));
        $item16 = $item14 - $item15;
        $item17 = 0.0;
        $item18 = 0.0;
        $item19 = 0.0;
        $item20 = $item17 + $item18 + $item19;
        $item21 = $item16 + $item20;

        $item55 = $item15;
        $item56 = $item14 - $item55;
        $item57 = 0.0;
        $item58 = (float) data_get($p4, 'item_52', 0);
        $item59 = $item57 + $item58;

        return [
            'calendar_type' => 'calendar',
            'year_ended' => '12'.$year,
            'amended' => false,
            'short_period' => false,
            'mcit' => false,
            'tin' => (string) ($organization->tin ?? ''),
            'rdo_code' => (string) ($organization->rdo_code ?? ''),
            'taxpayer_name' => (string) ($organization->name ?? ''),
            'address' => (string) ($organization->primary?->entry_display_for_form ?? ''),
            'zip_code' => (string) ($organization->primary?->zip ?? ''),
            'contact_number' => (string) ($organization->primary?->contact_number ?? ''),
            'email' => (string) ($organization->email ?? ''),
            'deduction_method' => $deductionMethod,

            // Part II
            'item_14' => $item14,
            'item_15' => $item15,
            'item_16' => $item16,
            'item_17' => $item17,
            'item_18' => $item18,
            'item_19' => $item19,
            'item_20' => $item20,
            'item_21' => $item21,

            // Part IV (items 27-59)
            'item_27' => data_get($p4, 'item_27', 0),
            'item_28' => data_get($p4, 'item_28', 0),
            'item_29' => data_get($p4, 'item_29', 0),
            'item_30' => data_get($p4, 'item_30', 0),
            'item_31' => data_get($p4, 'item_31', 0),
            'item_32' => data_get($p4, 'item_32', 0),
            'item_33' => data_get($p4, 'item_33', 0),
            'item_34' => data_get($p4, 'item_34', 0),
            'item_35' => data_get($p4, 'item_35', 0),
            'item_36' => data_get($p4, 'item_36', 0),
            'item_37' => data_get($p4, 'item_37', 0),
            'item_38' => data_get($p4, 'item_38', 0),
            'item_39' => data_get($p4, 'item_39', 0),
            'item_40' => data_get($p4, 'item_40', 0),
            'item_41' => data_get($p4, 'item_41', 0),
            'item_42' => data_get($p4, 'item_42', 0),
            'item_43' => data_get($p4, 'item_43', 0),
            'item_44' => data_get($p4, 'item_44', 0),
            'item_45' => data_get($p4, 'item_45', 0),
            'item_46' => data_get($p4, 'item_46', 0),
            'item_47' => data_get($p4, 'item_47', 0),
            'item_48' => data_get($p4, 'item_48', 0),
            'item_49' => data_get($p4, 'item_49', 0),
            'item_50' => data_get($p4, 'item_50', 0),
            'item_51' => data_get($p4, 'item_51', 0),
            'item_52' => data_get($p4, 'item_52', 0),
            'item_53' => data_get($p4, 'item_53', 0),
            'item_54' => data_get($p4, 'item_54', 0),
            'item_55' => $item55,
            'item_56' => $item56,
            'item_57' => $item57,
            'item_58' => $item58,
            'item_59' => $item59,
        ];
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

    protected function resolvePeriods(int $year, Carbon $asOfDate): array
    {
        $from = Carbon::create($year, 1, 1)->startOfYear();
        $to = $asOfDate->copy();

        return [[
            'label' => 'Year Ended Dec 31, '.$year,
            'from' => $from,
            'to' => $to,
        ]];
    }

    protected function emptyPrefill(int $year, Carbon $asOfDate, string $status, string $deductionMethod = 'itemized'): array
    {
        $zero = 0.0;

        return [
            'deduction_method' => $deductionMethod,
            'part2' => [
                'item_14' => $zero,
                'item_15' => $zero,
                'item_16' => $zero,
                'item_17' => $zero,
                'item_18' => $zero,
                'item_19' => $zero,
                'item_20' => $zero,
                'item_21' => $zero,
                'item_22' => $zero,
                'item_23' => $zero,
                'item_24' => $zero,
                'item_25' => $zero,
            ],
            'part4' => array_fill_keys(array_map(fn ($n) => 'item_'.$n, range(27, 59)), $zero) + ['item_40' => 0],
            'meta' => [
                'year' => $year,
                'as_of' => $asOfDate->toDateString(),
                'status' => $status,
            ],
        ];
    }
}
