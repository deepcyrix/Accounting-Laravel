<?php

namespace App\Http\Controllers\Outflows;
use Illuminate\Http\Request;

class CashAdvanceController extends BaseCashAdvanceController
{
    public function __construct()
    {
        $this->setModuleName('cash-advances');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Cash_Advance-{$data['advanceEntry']->code}.pdf",
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Cash_Advance-{$data['advanceEntry']->code}.pdf",
        ]);
    }
}
