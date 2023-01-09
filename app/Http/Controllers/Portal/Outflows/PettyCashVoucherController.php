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

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.petty-cash-vouchers.index'), 'name'=>'Petty Cash Vouchers'],
            ['name'=> 'Create Petty Cash Voucher Entry for ' . $org->name],
        ];

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode($request->prid)->first();
            $prid = $pr->id;
        }

        return view('portal.outflows.petty-cash-vouchers.create', compact('breadcrumbs', 'org', 'prid', 'pr'));
    }
}
