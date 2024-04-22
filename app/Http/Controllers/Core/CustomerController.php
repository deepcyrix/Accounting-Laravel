<?php

namespace App\Http\Controllers\Core;

use App\Exports\Masterlist\CustomerExport;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExport;

class CustomerController extends MasterlistController
{
    public function __construct()
    {
        $this->setModuleName('customers');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new CustomerExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');
        
        return redirect()
            ->route('core.customers.index');
            
    }
}
