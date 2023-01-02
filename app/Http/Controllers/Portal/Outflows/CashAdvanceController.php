<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Models\Organization;
use App\Models\Outflows\CashAdvance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CashAdvanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', CashAdvance::class);

        $org = Organization::find(auser()->active_organization_id);
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Cash Advances for '. $org->name],
        ];

        $search = $request->get('search', '');
        $cashAdvances = CashAdvance::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.cash-advances.table', compact('cashAdvances'));
        }

        return view('portal.outflows.cash-advances.index', compact('breadcrumbs', 'cashAdvances', 'search'));
    }

    public function create()
    {
        $org = Organization::find(auser()->active_organization_id);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=> 'Create Cash Advance Entry for ' . $org->name],
        ];

        return view('portal.outflows.cash-advances.create', compact('breadcrumbs', 'org'));
    }
}
