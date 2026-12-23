<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\FinancialStatements\BalanceSheetExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\FinancialReportGenerateRequest;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessPDFExport;
use App\Models\Reports\BalanceSheetReportSetting;
use App\Services\Reports\FinancialReportPeriodService;
use App\Services\Reports\FinancialStatements\BalanceSheetService;
use RuntimeException;
use Spatie\LaravelPdf\Facades\Pdf;

class BalanceSheetReportController extends Controller
{
    public function index(
        FinancialReportGenerateRequest $request,
        FinancialReportPeriodService $periodService,
        BalanceSheetService $balanceSheetService
    ) {
        return view('reports.financial-statements.balance-sheet', $this->buildReportData(
            $request->validated(),
            $periodService,
            $balanceSheetService
        ));
    }

    public function generatePdf(FinancialReportGenerateRequest $request)
    {
        $filters = $request->validated();
        $fileName = $this->validatedExportFileName($request, 'pdf');
        $user = auser();

        ProcessPDFExport::dispatch(
            self::class,
            'preparePdf',
            $filters,
            $fileName,
            $user,
            $user->organization->id,
            [$filters],
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route('portal.financial-reports.balance-sheet', $filters)
            ->withInfo('Your PDF Export has begun and will be processed in the background. You will receive a notification when it is ready.');
    }

    public function preparePdf(array $filters): array
    {
        $reportData = $this->buildReportData(
            $filters,
            app(FinancialReportPeriodService::class),
            app(BalanceSheetService::class)
        );
        $pdf = Pdf::view('exports.reports.financial-statements.balance-sheet-pdf', $reportData)
            ->format('A4');

        if (\count($reportData['comparisonPeriods']) > 5) {
            $pdf = $pdf->landscape();
        }

        $pdfContent = $pdf
            ->margins(10, 10, 10, 10)
            ->base64();
        $decodedPdfContent = base64_decode($pdfContent, true);

        if ($decodedPdfContent === false || $decodedPdfContent === '') {
            throw new RuntimeException('The generated Balance Sheet PDF is empty or invalid.');
        }

        return [
            'pdfContent' => $decodedPdfContent,
            'filename' => 'Balance_Sheet_'.$reportData['reportDate']->format('Ymd').'.pdf',
        ];
    }

    public function exportExcel(
        FinancialReportGenerateRequest $request,
        FinancialReportPeriodService $periodService,
        BalanceSheetService $balanceSheetService
    ) {
        $filters = $request->validated();
        $fileName = $this->validatedExportFileName($request, 'xlsx');
        $reportData = $this->buildReportData($filters, $periodService, $balanceSheetService);
        $user = auser();

        ProcessExport::dispatch(
            new BalanceSheetExport($reportData),
            $fileName,
            $user,
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route('portal.financial-reports.balance-sheet', $filters)
            ->withInfo('Your Excel export has begun and will be processed in the background. You will receive a notification when it is ready.');
    }

    private function validatedExportFileName(FinancialReportGenerateRequest $request, string $extension): string
    {
        $validated = $request->validate([
            'file_name' => ['required', 'string', 'max:250', 'regex:/^[A-Za-z0-9][A-Za-z0-9 _.-]*$/'],
        ]);
        $fileName = $validated['file_name'];

        if (str_ends_with(strtolower($fileName), '.'.$extension)) {
            $fileName = substr($fileName, 0, -\strlen($extension) - 1);
        }

        return $fileName;
    }

    private function buildReportData(
        array $filters,
        FinancialReportPeriodService $periodService,
        BalanceSheetService $balanceSheetService
    ): array {
        $organization = auser()->organization;
        $reportData = $periodService->build($filters);
        $accountOrderOptions = $balanceSheetService->accountOrderOptions(
            $organization->id,
            $reportData['coaLevel']
        );
        $defaultAccountOrder = array_column($accountOrderOptions, 'id');
        $accountOrders = BalanceSheetReportSetting::query()
            ->where('organization_id', $organization->id)
            ->first()
            ?->account_orders ?? [];
        $savedAccountOrderForLevel = $accountOrders[(string) $reportData['coaLevel']] ?? [];
        $accountOrder = collect($savedAccountOrderForLevel)
            ->map(fn ($accountId) => (int) $accountId)
            ->filter(fn (int $accountId) => \in_array($accountId, $defaultAccountOrder, true))
            ->unique()
            ->values()
            ->all();
        $accountOrder = array_merge(
            $accountOrder,
            array_values(array_diff($defaultAccountOrder, $accountOrder))
        );

        return [
            'organization' => $organization,
            ...$reportData,
            'filters' => $filters,
            'balanceSheetAccountOrderOptions' => $accountOrderOptions,
            'balanceSheetAccountOrder' => $accountOrder,
            'coaLevels' => range(1, max(1, $balanceSheetService->maxLevel($organization->id))),
            ...$balanceSheetService->generate(
                $organization->id,
                $reportData['coaLevel'],
                $reportData['comparisonPeriods'],
                $accountOrder
            ),
        ];
    }
}
