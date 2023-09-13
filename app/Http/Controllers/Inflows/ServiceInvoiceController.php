<?php

namespace App\Http\Controllers\Inflows;

class ServiceInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        $this->setModuleName('service-invoices');
    }
}
