<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\PettyCashVoucherExport;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExport;
use Carbon\Carbon;

class PettyCashVoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('petty-cash-vouchers');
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
        $status = session('status') ?? null;

        ProcessExport::dispatch(new PettyCashVoucherExport($organization->id, $startdate, $enddate, $status), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.petty-cash-vouchers.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
