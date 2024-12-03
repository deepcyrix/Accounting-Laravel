<?php

namespace App\Http\Controllers\Inflows;

use Illuminate\Http\Request;

class SalesOrderController extends BaseOrderController
{
    // protected $documentView = 'portal.inflows.sales-orders.document';

    public function __construct()
    {
        $this->setModuleName('sales-orders');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Sales_Order-{$data['order']->code}.pdf",
        ]);

    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Sales_Order-{$data['order']->code}.pdf",
        ]);

    }

}
