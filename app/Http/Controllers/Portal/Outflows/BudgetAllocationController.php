<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\AllocationStoreRequest;
use App\Http\Requests\Portal\AllocationUpdateRequest;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\BudgetAllocation;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

class BudgetAllocationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', BudgetAllocation::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['name' => 'Budget Allocation for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $allocations = BudgetAllocation::organizationWide()
            ->sortable()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $request->session()->put('allocations', $allocations);
        if ($request->ajax()) {
            return view('portal.outflows.budget-allocations.table', compact('allocations'));
        }

        return view('portal.outflows.budget-allocations.index', compact('breadcrumbs', 'allocations', 'search'));
    }
}
