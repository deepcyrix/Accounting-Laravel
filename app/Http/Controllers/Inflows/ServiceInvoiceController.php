<?php

namespace App\Http\Controllers\Inflows;

class ServiceInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        parent::__construct('service-invoices');
    }
}
