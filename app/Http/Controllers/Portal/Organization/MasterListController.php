<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessImport;
use App\Imports\CustomerImport;
use App\Imports\VendorImport;
use App\Models\Address;
use App\Models\Approver;
use App\Models\Customer;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\ServiceItem;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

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
        $this->moduleClass = $classPrefix . kebabToPascal($this->kbModulePlural);
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? 'master-lists' : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    public function approvers(Request $request)
    {
        $this->authorize('view-any', Approver::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $approvers = Approver::organizationWide()
            ->sortable()
            ->search($search)
            ->paginate(10);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.approvers.table', compact('approvers'));
        }

        return view(
            'portal.organization.master-lists.approvers.index',
            compact(
                'breadcrumbs',
                'organization',
                'approvers'
            )
        );
    }

    public function customers(Request $request)
    {
        $this->authorize('view-any', Customer::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $customers = Customer::organizationWide()
            ->sortable()
            ->search($search)
            ->paginate(10);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.customers.table', compact('customers'));
        }

        return view(
            'portal.organization.master-lists.customers.index',
            compact(
                'breadcrumbs',
                'organization',
                'customers'
            )
        );
    }

    public function projects(Request $request)
    {
        $this->authorize('view-any', Project::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        //$customerIds = $organization->customers->pluck('id');
        $search = $request->get('search', '');

        $projects = Project::organizationWide()
            ->sortable()
            ->search($search)
            ->paginate(10);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.projects.table', compact('projects'));
        }

        return view(
            'portal.organization.master-lists.projects.index',
            compact(
                'breadcrumbs',
                'organization',
                'projects'
            )
        );
    }

    public function productItems(Request $request)
    {
        $this->authorize('view-any', ProductItem::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $productItems = ProductItem::organizationWide()
            ->sortable()
            ->whereNull('project_id')
            ->search($search)
            ->paginate(10);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.product-items.table', compact('productItems'));
        }

        return view(
            'portal.organization.master-lists.product-items.index',
            compact(
                'breadcrumbs',
                'organization',
                'productItems'
            )
        );
    }

    public function serviceItems(Request $request)
    {
        $this->authorize('view-any', ServiceItem::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $serviceItems = ServiceItem::organizationWide()
            ->sortable()
            ->whereNull('project_id')
            ->search($search)
            ->paginate(10);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.service-items.table', compact('serviceItems'));
        }

        return view(
            'portal.organization.master-lists.service-items.index',
            compact(
                'breadcrumbs',
                'organization',
                'serviceItems'
            )
        );
    }

    public function vendors(Request $request)
    {
        $this->authorize('view-any', Vendor::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $vendors = Vendor::organizationWide()
            ->sortable()
            // ->whereNull('project_id')
            ->search($search)
            ->paginate(10);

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

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx|max:30720', //30MB max size
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile')->storePublicly('imports/temp','local_public');
            $organization = auser()->organization;
            $creator = auser()->id;

            ProcessImport::dispatch(new CustomerImport($organization,$creator), $file, auth()->user(),'local_public')
                ->onConnection('redis')
                ->onQueue('import');
        }
        else{
            return redirect()
                ->route('portal.master-lists.customers')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.master-lists.customers')
            // ->withSuccess('Customer data has been imported! Existing entries were updated!');
            ->withInfo('Your Import has begun and will processed in background.');
    }

    public function importVendor(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx|max:30720', //30MB max size
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile')->storePublicly('imports/temp','local_public');
            $organization = auser()->organization;
            $creator = auser()->id;

            ProcessImport::dispatch(new VendorImport($organization,$creator), $file, auth()->user(),'local_public')
                ->onConnection('redis')
                ->onQueue('import');
        }
        else{
            return redirect()
                ->route('portal.master-lists.vendors')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.master-lists.vendors')
            ->withSuccess('Vendor data has been imported! Existing entries were updated!');
    }

    public function generateCustomers()
    {
        $organization = auser()->organization;

        $customers = Customer::query()->organizationWide();

        $list = collect([]);
        $customers->chunk(1000, function ($customers) use (&$list) {
            foreach ($customers as $customer) {
                if ($customer->addresses()->count() !== 0) {
                    foreach ($customer->addresses()->get() as $record) {
                        $record1 = [
                            'Code' => $customer->code ?? null,
                            'Company' => $customer->company_name ?? null,
                            'First Name' => $customer->first_name ?? null,
                            'Middle Name' => $customer->middle_name ?? null,
                            'Last Name' => $customer->last_name ?? null,
                            'Email' => $customer->email ?? null,
                            'Contact Num' => $customer->contact_num ?? null,
                            'TIN' => $customer->tin ?? null,
                            'Address ID' => generateMaskedId($customer->organization->name,$record->id) ?? null,
                            'Address Type' => $record->type ?? null,
                            'Line 1' => $record->line ?? null,
                            'Line 2' => $record->line2 ?? null,
                            'City' => $record->city ?? null,
                            'Region' => $record->region ?? null,
                            'Country' => $record->country ?? null,
                            'Zip' => $record->zip ?? null,
                            'Set As Default Address(yes or no)' => $record->is_active == 1 ? 'yes' : 'no',
                            // 'Address' => $record->activeAddress()->entry ?? null,
                            'Organization' => $customer->organization->name ?? null,
                        ];
                        $list->push($record1);
                    }
                } else {
                    $record1 = [
                        'Code' => $customer->code ?? null,
                        'Company' => $customer->company_name ?? null,
                        'First Name' => $customer->first_name ?? null,
                        'Middle Name' => $customer->middle_name ?? null,
                        'Last Name' => $customer->last_name ?? null,
                        'Email' => $customer->email ?? null,
                        'Contact Num' => $customer->contact_num ?? null,
                        'TIN' => $customer->tin ?? null,
                        'Address ID'  => $customer->activeAddress()->id ?? null,
                        'Address Type' => $customer->activeAddress()->type ?? null,
                        'Line 1' => $customer->activeAddress()->line ?? null,
                        'Line 2' => $customer->activeAddress()->line2 ?? null,
                        'City' => $customer->activeAddress()->city ?? null,
                        'Region' => $customer->activeAddress()->region ?? null,
                        'Country' => $customer->activeAddress()->country ?? null,
                        'Zip' => $customer->activeAddress()->zip ?? null,
                        'Set As Default Address(yes or no)' => 'no',
                        'Organization' => $customer->organization->name ?? null,
                    ];
                    $list->push($record1);
                }
            }
        });

        return (new FastExcel($list))->download($organization->name . '-customers-report.xlsx');
    }

    public function generateVendors()
    {
        $organization = auser()->organization;

        $vendors = Vendor::query()->organizationWide();

        $list = collect([]);
        $vendors->chunk(1000, function ($vendors) use (&$list) {
            foreach ($vendors as $vendor) {
                if ($vendor->addresses()->count() !== 0) {
                    foreach ($vendor->addresses()->get() as $record) {
                        $record1 = [
                            'Code' => $vendor->code ?? null,
                            'Company' => $vendor->company_name ?? null,
                            'First Name' => $vendor->first_name ?? null,
                            'Middle Name' => $vendor->middle_name ?? null,
                            'Last Name' => $vendor->last_name ?? null,
                            'Email' => $vendor->email ?? null,
                            'Contact Num' => $vendor->contact_num ?? null,
                            'TIN' => $vendor->tin ?? null,
                            'Address ID' => generateMaskedId($vendor->organization->name,$record->id) ?? null,
                            'Address Type' => $record->type ?? null,
                            'Line 1' => $record->line ?? null,
                            'Line 2' => $record->line2 ?? null,
                            'City' => $record->city ?? null,
                            'Region' => $record->region ?? null,
                            'Country' => $record->country ?? null,
                            'Zip' => $record->zip ?? null,
                            'Set As Default Address(yes or no)' => $record->is_active == 1 ? 'yes' : 'no',
                            // 'Address' => $record->activeAddress()->entry ?? null,
                            'Organization' => $vendor->organization->name ?? null,
                        ];
                        $list->push($record1);
                    }
                } else {
                    $record1 = [
                        'Code' => $vendor->code ?? null,
                        'Company' => $vendor->company_name ?? null,
                        'First Name' => $vendor->first_name ?? null,
                        'Middle Name' => $vendor->middle_name ?? null,
                        'Last Name' => $vendor->last_name ?? null,
                        'Email' => $vendor->email ?? null,
                        'Contact Num' => $vendor->contact_num ?? null,
                        'TIN' => $vendor->tin ?? null,
                        'Address ID'  => $vendor->activeAddress()->id ?? null,
                        'Address Type' => $vendor->activeAddress()->type ?? null,
                        'Line 1' => $vendor->activeAddress()->line ?? null,
                        'Line 2' => $vendor->activeAddress()->line2 ?? null,
                        'City' => $vendor->activeAddress()->city ?? null,
                        'Region' => $vendor->activeAddress()->region ?? null,
                        'Country' => $vendor->activeAddress()->country ?? null,
                        'Zip' => $vendor->activeAddress()->zip ?? null,
                        'Set As Default Address(yes or no)' => 'no',
                        'Organization' => $vendor->organization->name ?? null,
                    ];
                    $list->push($record1);
                }
            }
        });

        return (new FastExcel($list))->download($organization->name . '-vendors-report.xlsx');
    }
}
