<?php

namespace App\Http\Controllers\Outflows;
use Illuminate\Http\Request;

class ProjectCashAdvanceController extends BaseCashAdvanceController
{
    public function __construct()
    {
        $this->setModuleName('project-cash-advances');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Project_CashAdvance-{$data['advanceEntry']->code}.pdf",
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Project_CashAdvance-{$data['advanceEntry']->code}.pdf",
        ]);
    }
}
