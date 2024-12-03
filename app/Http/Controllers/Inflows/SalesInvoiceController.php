<?php

namespace App\Http\Controllers\Inflows;
use Illuminate\Http\Request;

class SalesInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        $this->setModuleName('sales-invoices');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Sales_Invoice-{$data['invoice']->code}.pdf",
        ]);

    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Sales_Invoice-{$data['invoice']->code}.pdf",
        ]);

    }

}
