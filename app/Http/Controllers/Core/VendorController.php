<?php

namespace App\Http\Controllers\Core;

use App\Exports\Masterlist\VendorExport;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExport;

class VendorController extends MasterlistController
{
    public function __construct()
    {
        $this->setModuleName('vendors');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new VendorExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');
        
        return redirect()
            ->route('core.vendors.index');
            
    }
}
