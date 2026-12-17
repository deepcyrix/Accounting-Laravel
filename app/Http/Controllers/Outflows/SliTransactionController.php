<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\SliTransactionExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Outflows\SliTransactionImportRequest;
use App\Imports\SliTransactionImport;
use App\Models\Outflows\SliTransaction;
use Maatwebsite\Excel\Facades\Excel;

class SliTransactionController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', SliTransaction::class);

        return view('portal.outflows.sli-transactions.index');
    }

    public function import(SliTransactionImportRequest $request)
    {
        $this->authorize('import', SliTransaction::class);

        Excel::import(
            new SliTransactionImport(auser()->active_organization_id, auser()->id),
            $request->file('import_file')
        );

        return redirect()->back()->withSuccess('SLI transactions imported successfully.');
    }

    public function export()
    {
        $this->authorize('export', SliTransaction::class);

        return Excel::download(
            new SliTransactionExport(auser()->active_organization_id),
            'sli-transactions.xlsx'
        );
    }
}
