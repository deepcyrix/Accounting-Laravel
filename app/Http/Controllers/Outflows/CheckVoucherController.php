<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\CheckVoucherExport;
use App\Http\Requests\Core\ExportRequest;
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
        $status = session('status') ?? null;

        ProcessExport::dispatch(new CheckVoucherExport($organization->id, $startdate, $enddate, $status), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.check-vouchers.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
