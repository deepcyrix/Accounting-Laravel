<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Models\Outflows\PettyCashVoucher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PettyCashVoucherController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', PettyCashVoucher::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Petty Cash Vouchers for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $pettyCashVouchers = PettyCashVoucher::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.petty-cash-vouchers.table', compact('pettyCashVouchers'));
        }

        return view('portal.outflows.petty-cash-vouchers.index', compact('breadcrumbs', 'pettyCashVouchers', 'search'));
    }
}
