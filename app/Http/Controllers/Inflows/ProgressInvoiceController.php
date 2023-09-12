<?php

namespace App\Http\Controllers\Inflows;

class ProgressInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        parent::__construct('progress-billing-invoices');
    }
}
