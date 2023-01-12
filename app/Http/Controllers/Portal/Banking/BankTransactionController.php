<?php

namespace App\Http\Controllers\Portal\Banking;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Organization;

class BankTransactionController extends Controller
{
    public function index()
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => $org->name],
            ['name' => 'Banks List'],
            ['name' => 'Bank Transactions'],
        ];

        $bank_accounts = BankAccount::select('id','account_num','label')->get();

        return view('portal.banking.transactions.index',
        compact('breadcrumbs', 'org', 'bank_accounts'));
    }
}
