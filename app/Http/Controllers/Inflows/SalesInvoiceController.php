<?php

namespace App\Http\Controllers\Inflows;

class SalesInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        parent::__construct('sales-invoices');
    }
}
