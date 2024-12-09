<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\CheckVoucherExport;
use App\Exports\Outflows\CheckVoucherRecon;
use App\Http\Requests\Core\ExportRequest;
use Illuminate\Http\Request;
use App\Jobs\ProcessExport;
use Carbon\Carbon;

class CheckVoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('check-vouchers');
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

        ProcessExport::dispatch(new CheckVoucherExport($organization->id, $startdate, $enddate, $status), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.check-vouchers.index')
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

        ProcessExport::dispatch(new CheckVoucherRecon($organization->id, $startdate, $enddate, $status), $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.check-vouchers.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Check_Voucher-{$data['voucher']->code}.pdf",
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Check_Voucher-{$data['voucher']->code}.pdf",
        ]);
    }
}
