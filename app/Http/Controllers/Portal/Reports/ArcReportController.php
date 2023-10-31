<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ArcReportController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'ARC Report for ' . $organization->name],
        ];

        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');

        $search = $request->get('search', '');
        $invoices = Invoice::organizationWide()
            ->categoryWide('progress-billing')
            ->with('project')
            ->search($search)
            ->sortable()
            ->where('due_date', '<=', $reportDate)
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ->paginate(25)
            ->withQueryString();

        $invoiceRep = Invoice::organizationWide()
            ->categoryWide('progress-billing')
            ->where('due_date', '<=', $reportDate)
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->get();

        $reportDate = Carbon::parse($reportDate);
        $gross_amount = $invoiceRep->sum('total');
        $unpaid_amount = $invoiceRep->sum('total') - $invoiceRep->sum('ptd');

        // Clone the $reportDate to ensure it is not modified for each calculation
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $less_thirty = $invoiceRep->where('due_date', '>=', $thirtyDaysAgo)->sum('total');
        $thirty_sixty = $invoiceRep
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->sum('total');
        $sixty_ninety = $invoiceRep
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->sum('total');
        $more_ninety = $invoiceRep->where('due_date', '<', $ninetyDaysAgo)->sum('total');

        if ($request->ajax()) {
            return view('portal.reports.arc-report.table', compact('invoices'));
        }

        return view('portal.reports.arc-report.index', compact(
            'organization',
            'breadcrumbs',
            'invoices',
            'gross_amount',
            'unpaid_amount',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety'
        ));
    }
}
