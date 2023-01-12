<?php

namespace App\Http\Controllers\Portal\Banking;

use App\Http\Controllers\Controller;
use App\Models\Organization;

class BankTransactionController extends Controller
{
    public function index()
    {
        return view('portal.banking.transactions.index');
    }
}
