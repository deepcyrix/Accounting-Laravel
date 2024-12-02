<?php

namespace App\Http\Controllers\Inflows;

use Illuminate\Http\Request;

class JobOrderController extends BaseOrderController
{
    public function __construct()
    {
        $this->setModuleName('job-orders');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Job_Order-{$data['order']->code}.pdf",
        ]);

    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Job_Order-{$data['order']->code}.pdf",
        ]);

    }

}
