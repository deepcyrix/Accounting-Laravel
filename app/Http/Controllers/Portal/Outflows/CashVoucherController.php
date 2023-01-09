<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CashVoucherController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', CashVoucher::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Cash Vouchers for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $cashVouchers = CashVoucher::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.cash-vouchers.table', compact('cashVouchers'));
        }

        return view('portal.outflows.cash-vouchers.index', compact('breadcrumbs', 'cashVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.cash-vouchers.index'), 'name'=>'Cash Vouchers'],
            ['name'=> 'Create Cash Voucher Entry for ' . $org->name],
        ];

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode($request->prid)->first();
            $prid = $pr->id;
        }

        return view('portal.outflows.cash-vouchers.create', compact('breadcrumbs', 'org', 'prid', 'pr'));
    }
}
