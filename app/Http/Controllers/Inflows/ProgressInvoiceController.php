<?php

namespace App\Http\Controllers\Inflows;

class ProgressInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        $this->setModuleName('progress-billing-invoices');
    }
}
