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

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }
        $status = session('status') ?? '';

        ProcessExport::dispatch(new TelexVoucherExport($organization->id, $startdate, $enddate, $status), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.telex-vouchers.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportBankRecon(ExportRequest $request)
    {
        $organization = auser()->organization;

        // Filter
        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }

        $status = session('status') ?? '';

        ProcessExport::dispatch(new TelexVoucherReconExport($organization->id, $startdate, $enddate, $status), $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.telex-vouchers.index')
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
