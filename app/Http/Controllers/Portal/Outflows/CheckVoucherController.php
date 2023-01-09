<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Models\Bank;
use App\Models\Outflows\CheckVoucher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckVoucherController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', CheckVoucher::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Check Vouchers for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $checkVouchers = CheckVoucher::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.check-vouchers.table', compact('checkVouchers'));
        }

        return view('portal.outflows.check-vouchers.index', compact('breadcrumbs', 'checkVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.check-vouchers.index'), 'name'=>'Check Vouchers'],
            ['name'=> 'Create Check Voucher Entry for ' . $org->name],
        ];

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode($request->prid)->first();
            $prid = $pr->id;
        }

        $banks = Bank::all();

        return view('portal.outflows.check-vouchers.create', compact('banks', 'breadcrumbs', 'org', 'prid', 'pr'));
    }
}
