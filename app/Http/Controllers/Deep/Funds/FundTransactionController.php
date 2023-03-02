<?php

namespace App\Http\Controllers\Deep\Funds;

use App\Http\Controllers\Controller;
use App\Models\Funds\FundTransaction;
use Illuminate\Http\Request;

class FundTransactionController extends Controller
{
    public function index(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Company'],
            ['name' => $org->name],
            ['name'=> 'Fund Transactions'],
        ];

        $search = $request->get('search', '');
        $fundTransactions = FundTransaction::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.funds.fund-transactions.table', compact('fundTransactions'));
        }

        return view(
            'deep.funds.fund-transactions.index',
            compact('breadcrumbs', 'fundTransactions')
        );
    }
}
