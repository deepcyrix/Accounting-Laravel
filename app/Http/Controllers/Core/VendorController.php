<?php

namespace App\Http\Controllers\Core;

use App\Exports\Masterlist\VendorExport;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Imports\VendorImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Activity;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends MasterlistController
{
    public function __construct()
    {
        $this->setModuleName('vendors');
    }

    protected function setAdditionalFields($entry, Request $request): void
    {
        $entry->bank_type = $request->bank_type;
        $entry->bank_name = $request->bank_name;
        $entry->bank_number = $request->bank_number;
    }

    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['name' => 'Vendors']
        ];

        $search = $request->get('search', '');

        // Start with base query
        $query = Vendor::organizationWide();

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
                $query->whereDoesntHave('vendorFiles');
            } elseif ($request->data_quality === 'duplicates') {
                $allVendors = \App\Models\Vendor::organizationWide()->get([
                    'id', 'code', 'email', 'tin', 'contact_num',
                    'company_name', 'first_name', 'middle_name', 'last_name',
                ]);

                $grouped = ['email' => [], 'tin' => [], 'contact_num' => [], 'name' => []];

                foreach ($allVendors as $v) {
                    if (!empty($v->email)) {
                        $grouped['email'][strtolower($v->email)][] = $v;
                    }
                    if (!empty($v->tin)) {
                        $grouped['tin'][strtolower($v->tin)][] = $v;
                    }
                    if (!empty($v->contact_num)) {
                        $grouped['contact_num'][strtolower($v->contact_num)][] = $v;
                    }
                    $entry = $v->company_name ?? trim("{$v->first_name} {$v->middle_name} {$v->last_name}");
                    if (!empty($entry)) {
                        $grouped['name'][strtolower($entry)][] = $v;
                    }
                }

                $dupIds = [];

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

                $query->whereIn('vendors.id', array_unique($dupIds));
            }
        }

        // Document type filter
        if ($request->filled('document_type')) {
            switch ($request->document_type) {
                case 'acknowledgement_receipt':
                    $query->whereHas('acknowledgementReceipts');
                    break;
                case 'cash_voucher':
                    $query->whereHas('cashVouchers');
                    break;
                case 'check_voucher':
                    $query->whereHas('checkVouchers');
                    break;
                case 'petty_cash_voucher':
                    $query->whereHas('pettyCashVouchers');
                    break;
                case 'telex_voucher':
                    $query->whereHas('telexVouchers');
                    break;
                case 'disbursement_voucher':
                    $query->whereHas('disbursementVouchers');
                    break;
                case 'payment_request':
                    $query->whereHas('paymentRequests');
                    break;
                case 'budget_allocation':
                    $query->whereHas('budgetAllocations');
                    break;
            }
        }

        // Apply sorting and pagination
        $vendors = $query->sortable()
            ->orderBy('id','desc')
            ->search($search)
            ->paginate(50);

        setPermissionsTeamId($organization->id);

        if ($request->ajax()) {
            return view('portal.organization.master-lists.vendors.table', compact('vendors', 'dupDetails'));
        }

        return view(
            'portal.organization.master-lists.vendors.index',
            compact('breadcrumbs', 'organization', 'vendors', 'dupDetails')
        );
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);

        $vendor = Vendor::organizationWide()
            ->where('code', $decipher)
            ->firstOrFail();
        $this->authorize('view', $vendor, Vendor::class);
        $bankNumber = $vendor->bank_number;
        $vendorBankDetails = [
            'bankType' => $vendor->bank_type,
            'bankName' => $vendor->bank_name,
            'maskedAccountNumber' => filled($bankNumber)
                ? '****' . substr($bankNumber, -4)
                : null,
            'hasDetails' => filled($vendor->bank_type) || filled($vendor->bank_name) || filled($bankNumber),
        ];

        $paymentRequests = $vendor->paymentRequests()->paginate(10);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.vendors.index'), 'name' => 'Vendors'],
            ['name' => $vendor->entry],
        ];

        $activities = Activity::where('subject_type', 'App\Models\Vendor')
                ->where('subject_id', $vendor->id)
                ->orderBy('created_at','desc')
                ->get();

        return view('portal.organization.master-lists.vendors.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'vendor',
            'vendorBankDetails',
            'paymentRequests',
            'activities'
        ));
    }

    public function bankNumber($cipher)
    {
        $vendor = Vendor::organizationWide()
            ->where('code', decrypt($cipher))
            ->firstOrFail();
        $this->authorize('view', $vendor, Vendor::class);

        abort_if(blank($vendor->bank_number), 404, 'Vendor bank account number not found.');

        return response()->json([
            'bank_number' => $vendor->bank_number,
        ]);
    }

    public function archives(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => "{$organization->name}"],
            ['link' => route('portal.vendors.index'), 'name' => 'Vendors'],
            ['name' => "Vendor Archives for $organization->name"],
        ];

        $search = $request->get('search', '');

        $vendors = Vendor::organizationWide()
            ->sortable()
            ->onlyTrashed()
            ->search($search)
            ->orderBy('id','desc')
            ->paginate(50);

        if ($request->ajax()) {
            return view('portal.organization.master-lists.vendors.table', compact('vendors'));
        }

        return view(
            'portal.organization.master-lists.vendors.archives',
            compact(
                'breadcrumbs',
                'organization',
                'vendors'
            )
        );
    }

    public function restore(Request $request, $cipher)
    {
        $vendor = Vendor::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $vendor->restore();

        return redirect()
            ->route('portal.vendors.archives')
            ->withSuccess("Vendor entry has been restored successfully!");
    }

    public function forceDelete(Request $request, $cipher)
    {
        $vendor = Vendor::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $vendor->forceDelete();

        return redirect()
            ->route('portal.vendors.archives')
            ->withSuccess("Vendor entry has been deleted successfully!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Vendor::class);
        $bulkids = explode(',', $request->bulkids);
        $lists = Vendor::find($bulkids);
        foreach ($lists as $entry) {
            $entry->delete();
        }

        return redirect()
            // ->route($this->getReturnPath('index'))
            ->route('portal.vendors.index')
            ->withSuccess('Selected entries have been deleted!');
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

            ProcessImport::dispatch(new VendorImport($organization, $creator), $file, auth()->user(), 'local_public')
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_import');
        } else {
            return redirect()
                ->route('portal.vendors.index')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.vendors.index')
            ->withSuccess('Vendor data has been imported! Existing entries were updated!');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new VendorExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route('portal.vendors.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
