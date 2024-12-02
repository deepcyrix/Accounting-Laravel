<?php

namespace App\Http\Controllers\Inflows;
use Illuminate\Http\Request;

class ServiceInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        $this->setModuleName('service-invoices');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Service_Invoice-{$data['invoice']->code}.pdf",
        ]);

    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Service_Invoice-{$data['invoice']->code}.pdf",
        ]);

    }
}
