<?php

namespace App\Http\Controllers\Core;

use App\Exports\Masterlist\CustomerExport;
use App\Helpers\CollectionHelper;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Imports\CustomerImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\PaymentTerm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends MasterlistController
{
    public function __construct()
    {
        $this->setModuleName('customers');
    }

    public function index(Request $request)
    {
        // $this->authorize('view-any', Customer::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['name' => 'Customers']
        ];

        $search = $request->get('search', '');

        // Start with base query
        $query = Customer::organizationWide();

        // Apply search if present
        if (!empty($search)) {
            $query->search($search);
        }

        // Apply filter from widget clicks
        $dupDetails = [];

        // Status filter (active/inactive)
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'deactivated') {
                $query->where('is_active', false);
            }
        }

        // Type filter (individual/corporate)
        if ($request->filled('type')) {
            if ($request->type === 'corporate') {
                $query->whereNotNull('company_name')
                    ->where('company_name', '!=', '');
            } elseif ($request->type === 'individual') {
                $query->where(function($q) {
                    $q->whereNull('company_name')
                        ->orWhere('company_name', '');
                });
            }
        }

        // Data quality filter (missing_files/duplicates)
        if ($request->filled('data_quality')) {
            if ($request->data_quality === 'missing_files') {
                $query->whereDoesntHave('customerFiles');
            } elseif ($request->data_quality === 'duplicates') {
                $allCustomers = \App\Models\Customer::organizationWide()->get([
                    'id', 'code', 'email', 'tin', 'contact_num',
                    'company_name', 'first_name', 'middle_name', 'last_name',
                ]);

                $grouped = ['email' => [], 'tin' => [], 'contact_num' => [], 'name' => []];

                foreach ($allCustomers as $c) {
                    if (!empty($c->email)) {
                        $grouped['email'][strtolower($c->email)][] = $c;
                    }
                    if (!empty($c->tin)) {
                        $grouped['tin'][strtolower($c->tin)][] = $c;
                    }
                    if (!empty($c->contact_num)) {
                        $grouped['contact_num'][strtolower($c->contact_num)][] = $c;
                    }
                    $entry = $c->company_name ?? trim("{$c->first_name} {$c->middle_name} {$c->last_name}");
                    if (!empty($entry)) {
                        $grouped['name'][strtolower($entry)][] = $c;
                    }
                }

                $dupIds = [];
                $dupDetails = [];

                foreach ($grouped as $field => $groups) {
                    foreach ($groups as $key => $records) {
                        if (count($records) > 1) {
                            $codes = array_map(fn($r) => $r->code, $records);
                            foreach ($records as $r) {
                                $dupIds[] = $r->id;
                                $others = array_values(array_filter($codes, fn($c) => $c !== $r->code));
                                if (!isset($dupDetails[$r->id])) {
                                    $dupDetails[$r->id] = [];
                                }
                                $dupDetails[$r->id][] = [
                                    'field' => $field,
                                    'value' => $key,
                                    'others' => $others,
                                ];
                            }
                        }
                    }
                }

                $query->whereIn('customers.id', array_unique($dupIds));
            }
        }

        // Document type filter
        if ($request->filled('document_type')) {
            switch ($request->document_type) {
                case 'sales_order':
                    $query->whereHas('salesOrders', function($q) {
                        $q->where('category', 'sales');
                    });
                    break;
                case 'job_order':
                    $query->whereHas('salesOrders', function($q) {
                        $q->where('category', 'service');
                    });
                    break;
                case 'sales_invoice':
                    $query->whereHas('invoices', function($q) {
                        $q->where('category', 'sales');
                    });
                    break;
                case 'service_invoice':
                    $query->whereHas('invoices', function($q) {
                        $q->where('category', 'service');
                    });
                    break;
                case 'progress_billing':
                    $query->whereHas('invoices', function($q) {
                        $q->where('category', 'progress-billing');
                    });
                    break;
                case 'acknowledgement_receipt':
                    $query->whereHas('acknowledgementReceipts');
                    break;
            }
        }

        // Apply sorting and pagination
        $customers = $query->sortable()
            ->orderBy('id','desc')
            ->paginate(50);

        $terms = PaymentTerm::organizationWide()->get();

        setPermissionsTeamId($organization->id);

        if ($request->ajax()) {
            return view('portal.organization.master-lists.customers.table', compact('customers', 'dupDetails'));
        }

        return view(
            'portal.organization.master-lists.customers.index',
            compact(
                'breadcrumbs',
                'organization',
                'customers',
                'terms',
                'dupDetails'
            )
        );
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $customer = Customer::organizationWide()
            ->where('code', $decipher)
            ->with([
                'addresses',
                'projects',
                'paymentTerm'
            ])
            ->firstOrFail();
        $this->authorize('view', $customer, Customer::class);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.customers.index'), 'name' => 'Customers'],
            ['name' => $customer->entry],
        ];

        $activities = Activity::where('subject_type', 'App\Models\Customer')
                ->where('subject_id', $customer->id)
                ->orderBy('created_at','desc')
                ->get();

        return view('portal.organization.master-lists.customers.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'customer',
            'activities'
        ));
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $this->authorize('delete', $customer, Customer::class);
        $customer->delete();

        return redirect()->route('portal.customers.index')->with('success', 'Successfully Deleted Customer');
    }

    public function archives(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => "{$organization->name}"],
            ['link' => route('portal.customers.index'), 'name' => 'Customers'],
            ['name' => "Customer Archives for $organization->name"],
        ];

        $search = $request->get('search', '');

        $customers = Customer::organizationWide()
            ->sortable()
            ->onlyTrashed()
            ->search($search)
            ->orderBy('id','desc')
            ->paginate(50);

        if ($request->ajax()) {
            return view('portal.organization.master-lists.customers.table', compact('customers'));
        }

        return view(
            'portal.organization.master-lists.customers.archives',
            compact(
                'breadcrumbs',
                'organization',
                'customers',
            )
        );

    }

    public function restore(Request $request, $cipher)
    {
        $customer = Customer::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $customer->restore();

        return redirect()
            ->route('portal.customers.archives')
            ->withSuccess("Customer entry has been restored successfully!");
    }

    public function forceDelete(Request $request, $cipher)
    {
        $customer = Customer::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $customer->forceDelete();

        return redirect()
            ->route('portal.customers.archives')
            ->withSuccess("Customer entry has been deleted successfully!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Customer::class);
        $bulkids = explode(',', $request->bulkids);
        $customers = Customer::find($bulkids);

        foreach ($customers as $customer) {
            $customer->delete();
        }

        return redirect()->route('portal.customers.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new CustomerExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route(userSide().'.customers.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx,xls|max:30720', //30MB max size
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile')->storePublicly('imports/temp', 'local_public');
            $organization = auser()->organization;
            $creator = auser()->id;

            ProcessImport::dispatch(new CustomerImport($organization, $creator), $file, auth()->user(), 'local_public')
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_import');
        } else {
            return redirect()
                ->route('portal.customers.index')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.customers.index')
            // ->withSuccess('Customer data has been imported! Existing entries were updated!');
            ->withInfo('Your Import has begun and will processed in background.');
    }

    public function getCustomer($id): JsonResponse
    {
        $customer = Customer::find($id);
        $address = $customer?->primaryAddress()?->entry_display;
        $term = $customer?->paymentTerm;

        return response()->json([
            'customer' => $customer, 'address' => $address,
            'term' => $term
        ]);
    }
}
