<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Invoice;
use App\Policies\OverpaymentPolicy;
use App\Services\Reports\Overpayment\OverpaymentReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OverpaymentController extends Controller
{

    public function prepareIndexData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Overpayments for '.$organization->name],
        ];

        $query = Invoice::organizationWide()->whereHas('histories', function ($query) {
            $query->where('credit', '>', 0);
        });

        $overpaymentReportService = new OverpaymentReportService();

        $invoices = $overpaymentReportService->sortAndPaginate($query, $isPaginated);

        return compact('organization', 'breadcrumbs', 'invoices');
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', OverpaymentPolicy::class);

        $data = $this->prepareIndexData(request());
        // if ($request->ajax()) {
        //     return view('reports.overpayments.table', compact('invoices'));
        // }

        return view('reports.overpayments.index', $data);
    }

    public function preparePdf()
    {
        $data = $this->prepareIndexData(request(), false);
        $documentView = "reports.overpayments.document-table";
        $filename = "{$data['organization']->name} Overpayments Report";

        $reportTitle = "Overpayments Report";

        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        $fullHtml = $html;

        $pdf = Pdf::loadHTML($fullHtml);

        $pdf->setPaper('A2', 'landscape');


        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 10,
            'margin-left' => 8,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf();

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=". $data['filename'] .".pdf",
        ]);
    }
}
