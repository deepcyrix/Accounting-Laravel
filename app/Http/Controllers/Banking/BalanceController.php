<?php

namespace App\Http\Controllers\Banking;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function index(Request $request, $cipher)
    {
        $this->authorize('view-any', BankAccount::class);

        $bankAccount = BankAccount::find(vaultout($cipher));
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Banking'],
            ['link' => route(userside() . '.bank-accounts.index'), 'name' => 'Banks Accounts'],
            ['name'=> 'Bank Balances for '. $bankAccount->bank_filter],
        ];

        $search = $request->get('search', '');
        $balances = BankBalance::organizationWide()
            ->accountWide($bankAccount->id)
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('banking.balances.table', compact('balances'));
        }

        return view('banking.balances.index', compact('breadcrumbs', 'balances'));
    }
}
