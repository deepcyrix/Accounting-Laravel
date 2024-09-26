<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\TelexVoucherExport;
use App\Http\Requests\Core\ExportRequest;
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
        $status = session('status') ?? null;

        ProcessExport::dispatch(new TelexVoucherExport($organization->id, $startdate, $enddate, $status), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route(userSide().'.telex-vouchers.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
