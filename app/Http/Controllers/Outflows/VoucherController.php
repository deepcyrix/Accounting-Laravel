<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\VoucherExport;
use App\Exports\Outflows\VoucherReconExport;
use App\Http\Requests\Core\ExportRequest;
use Illuminate\Http\Request;
use App\Jobs\ProcessExport;
use Carbon\Carbon;

class VoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('vouchers');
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

        $exportClass = new VoucherExport(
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
            ->route(userSide().'.vouchers.index', array_merge(request()->all()))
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

        $exportClass = new VoucherReconExport(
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
            ->route(userSide().'.vouchers.index', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Disbursement_Voucher-{$data['voucher']->code}.pdf",
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Disbursement_Voucher-{$data['voucher']->code}.pdf",
        ]);
    }
}
