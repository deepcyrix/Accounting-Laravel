<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Core\Category;
use App\Services\Reports\GeneralLedgerDetail\QueryService;
use Illuminate\Http\Request;

class GeneralLedgerDetailController extends Controller
{

    public function index(Request $request)
    {
        // $this->authorize('view-any', GeneralLedgerSummaryPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'General Ledger Detail for '.$organization->name],
        ];

        $type = 'detail';

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        
        $prepareQuery = new QueryService();
        $summaryData = $prepareQuery->prepareShowData(
            organization_id: $organization->id,
            isPaginated: true,
            allCategoryIds: $allCategoryIds
        );

        return view('reports.general-ledger-details.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
        ], $summaryData));
    }
}
