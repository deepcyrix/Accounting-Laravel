<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\TelexVoucherExport;
use App\Exports\Outflows\TelexVoucherReconExport;
use App\Http\Requests\Core\ExportRequest;
use Illuminate\Http\Request;
use App\Jobs\ProcessExport;
use Carbon\Carbon;

class TelexVoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('telex-vouchers');
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $search = $request->get('search', '');

        $status = $request->get('status', '');
        $has_journal_entry = $request->get('has_journal_entry');
        $selectedApprover = $request->get('approver_select', '');
        $selectedReviewer = $request->get('reviewer_select', '');

        $exportClass = new TelexVoucherExport(
            $organization->id, 
            $search,
            $startdate, 
            $enddate, 
            $status,
            $has_journal_entry,
            $selectedApprover,
            $selectedReviewer,
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.telex-vouchers.index', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportBankRecon(ExportRequest $request)
    {
        $organization = auser()->organization;

        // Filter
        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new TelexVoucherReconExport(
            $organization->id, 
            $search,
            $startdate, 
            $enddate, 
            $status
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.telex-vouchers.index', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Telex_Voucher-{$data['voucher']->code}.pdf",
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Telex_Voucher-{$data['voucher']->code}.pdf",
        ]);
    }
}
