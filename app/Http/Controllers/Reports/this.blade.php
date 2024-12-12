public function detailedReport(Request $request)
{
    $this->authorize('view-any', AgingReportPolicy::class);
    $organization = auser()->organization;
    $breadcrumbs = [
        ['link' => '/', 'name' => 'Home'],
        ['name' => 'Reports'],
        ['name' => 'Detailed Account Receivables Aging Report for '.$organization->name],
    ];

    session()->forget('reportDate');
    $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
    session()->put('reportDate', $reportDate);
    $reportDate = Carbon::parse($reportDate);

    $search = $request->get('search', '');
    session()->forget('category');
    $category = $request->get('select_invoices', '');
    session()->put('category', $category);
    $invoices = Invoice::organizationWide()
        ->search($search)
        ->with('customer')
        ->where('inv_date', '<=', $reportDate->copy())
        ->when($category, function ($query, $category) {
            return $query->where('category', $category);
        })
        ->sortable()
        // ->whereIn('collection_status', ['unpaid', 'partial'])
        ->whereHas('statusFlags', function ($q) {
            $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                ->where('id', function ($q) {
                    $q->selectRaw('MAX(id)')
                        ->from('status_flags')
                        ->whereColumn('flaggable_id', 'invoices.id')
                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                });
        })
        ->where(function ($query) {
            $query->whereHas('statusFlags', function ($q) {
                $q->where('name', 'Fully collected')
                    ->whereNotNull('tax_code_id');
            })
            ->orWhereDoesntHave('statusFlags', function ($q) {
                $q->where('name', 'Fully collected');
            });
        })        
        ->orderBy('due_date')
        ->paginate(150)
        ->withQueryString();

    $invoiceRep = Invoice::organizationWide()
        // ->whereIn('collection_status', ['unpaid', 'partial'])
        ->with('histories')
        ->whereHas('statusFlags', function ($q) {
            $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                ->where('id', function ($q) {
                    $q->selectRaw('MAX(id)')
                        ->from('status_flags')
                        ->whereColumn('flaggable_id', 'invoices.id')
                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                });
        })
        ->where(function ($query) {
            $query->whereHas('statusFlags', function ($q) {
                $q->where('name', 'Fully collected')
                    ->whereNotNull('tax_code_id');
            })
            ->orWhereDoesntHave('statusFlags', function ($q) {
                $q->where('name', 'Fully collected');
            });
        })        
        ->when($category, function ($query, $category) {
            return $query->where('category', $category);
        })
        ->search($search)
        ->get();

    $taxCred = $invoiceRep->where('inv_date', '<=', $reportDate->copy())->sum('ewt');
    $gross_amount = $invoiceRep->where('inv_date', '<=', $reportDate->copy())->sum('total');
    // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
    $unpaid_amount = $gross_amount - $invoiceRep->where('inv_date', '<=', $reportDate->copy())
    ->flatMap(function ($invoice) use($reportDate){
        return $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount');
    })->sum();
    $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

    // Clone the $reportDate to ensure it is not modified for each calculation
    $oneDayAgo = $reportDate->copy()->subDays(1);
    $thirtyDaysAgo = $reportDate->copy()->subDays(30);
    $sixtyDaysAgo = $reportDate->copy()->subDays(60);
    $ninetyDaysAgo = $reportDate->copy()->subDays(90);

    $current = $invoiceRep
        ->where('inv_date', '<=', $reportDate->copy())
        ->where('due_date', '>=', $reportDate->copy())
        ->map(function ($item) use($reportDate) {
            return $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
        })
        ->sum();
    $less_thirty = $invoiceRep
        ->where('inv_date', '<=', $reportDate->copy())
        ->where('due_date', '<=', $oneDayAgo)
        ->where('due_date', '>=', $thirtyDaysAgo)
        ->map(function ($item) use($reportDate) {
            $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

            return $amount;
        })
        ->sum();
    $thirty_sixty = $invoiceRep
        ->where('inv_date', '<=', $reportDate->copy())
        ->where('due_date', '<', $thirtyDaysAgo)
        ->where('due_date', '>=', $sixtyDaysAgo)
        ->map(function ($item) use($reportDate) {
            $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

            return $amount;
        })
        ->sum();
    $sixty_ninety = $invoiceRep
        ->where('inv_date', '<=', $reportDate->copy())
        ->where('due_date', '<', $sixtyDaysAgo)
        ->where('due_date', '>=', $ninetyDaysAgo)
        ->map(function ($item) use($reportDate) {
            $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

            return $amount;
        })
        ->sum();
    $more_ninety = $invoiceRep
        ->where('inv_date', '<=', $reportDate->copy())
        ->where('due_date', '<', $ninetyDaysAgo)
        ->map(function ($item) use($reportDate) {
            $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

            return $amount;
        })
        ->sum();

    if ($request->ajax()) {
        return view('reports.aging-report.detailed.table', compact('invoices'));
    }

    return view('reports.aging-report.detailed.index', compact(
        'organization',
        'breadcrumbs',
        'invoices',
        'gross_amount',
        'unpaid_amount',
        'current',
        'less_thirty',
        'thirty_sixty',
        'sixty_ninety',
        'more_ninety',
        'ninetyDaysAgo',
        'reportDate',
        'taxCred'
    ));
}
