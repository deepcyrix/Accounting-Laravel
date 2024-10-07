<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Exports\Masterlist\CustomerExport;
use App\Exports\Masterlist\VendorExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Core\ExportRequest;
use App\Imports\CustomerImport;
use App\Imports\VendorImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Activity;
use App\Models\Approver;
use App\Models\Customer;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\ServiceItem;
use App\Models\PaymentTerm;
use App\Models\Project;
use App\Models\Vendor;
use Illuminate\Http\Request;

class MasterListController extends Controller
{
    protected $moduleClass;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected function setModuleName($kbModulePlural)
    {
        $classPrefix = 'App\Models\\';
        $this->kbModulePlural = $kbModulePlural;
        $this->moduleClass = $classPrefix.kebabToPascal($this->kbModulePlural);
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? 'master-lists' : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    public function vendors(Request $request)
    {
        // $this->authorize('view-any', Vendor::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $vendors = Vendor::organizationWide()
            ->sortable()
            // ->whereNull('project_id')
            ->search($search)
            ->paginate(50);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.vendors.table', compact('vendors'));
        }

        return view(
            'portal.organization.master-lists.vendors.index',
            compact(
                'breadcrumbs',
                'organization',
                'vendors'
            )
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $entity = $this->moduleClass::findOrFail($id);
        $this->authorize('delete', $entity, $this->moduleClass);
        $entity->delete();

        return redirect()
            ->route($this->getReturnPath($this->kbModulePlural, 1))
            ->withSuccess("Successfully deleted $this->ucModuleSingle");
    }


    public function importVendor(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx,xls|max:30720', //30MB max size
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile')->storePublicly('imports/temp', 'local_public');
            $organization = auser()->organization;
            $creator = auser()->id;

            ProcessImport::dispatch(new VendorImport($organization, $creator), $file, auth()->user(), 'local_public')
                ->onConnection('redis')
                ->onQueue('import');
        } else {
            return redirect()
                ->route('portal.master-lists.vendors')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.master-lists.vendors')
            ->withSuccess('Vendor data has been imported! Existing entries were updated!');
    }

    public function generateVendors(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new VendorExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route('portal.master-lists.vendors')
            ->withInfo('Your Export has begun and will processed in background.');
    }

}
