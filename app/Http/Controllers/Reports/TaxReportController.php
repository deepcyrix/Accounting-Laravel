<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\Form2550qPrefillService as TaxReportQueryService;

class TaxReportController extends Controller
{
    public function index(TaxReportQueryService $queryService)
    {
        $this->authorize('viewAny', JournalEntry::class);

        return redirect()
            ->route('portal.tax-reports.form-2550q')
            ->withInfo('Redirected to BIR Form 2550-Q.');
    }

    public function form2550Q(TaxReportQueryService $queryService)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;
        $orgProfile = $organization?->profile ?? $organization?->orgProfile ?? null;
        $primaryAddress = $organization?->primary ?? $organization?->addresses()->whereType('primary')->first();

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => 'Form 2550Q'],
        ];

        return view('reports.tax-reports.form-2550q', compact('breadcrumbs', 'organization', 'orgProfile', 'primaryAddress'));
    }
}
