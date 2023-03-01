<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\PrfStoreRequest;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Project;
use App\Models\TaxCode;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

class PaymentRequestController extends Controller
{
    public function index(Request $request)
    {
        // Artisan::call('cache:forget spatie.permission.cache');
        $this->authorize('view-any', PaymentRequest::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Payment Requests for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $paymentRequests = PaymentRequest::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $paymentRequests = PaymentRequest::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('req_payment_date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }
        $request->session()->put('paymentRequests', $paymentRequests);

        if ($request->ajax()) {
            return view('portal.outflows.payment-requests.table', compact('paymentRequests'));
        }

        return view('portal.outflows.payment-requests.index', compact('breadcrumbs', 'paymentRequests', 'search'));
    }

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link' => route('portal.payment-requests.index'), 'name'=>'Payment Requests'],
            ['name'=>'Create PRF for ' . $org->name],
        ];

        $projects = Project::all();
        if ($request->has('caid')) {
            $ca = CashAdvance::whereCode(vaultout($request->caid))->first();
            if ($ca && $ca->payment_request_id == null) {
                if ($ca->status == 'submitted' || $ca->status == 'uploaded') {
                    $caid = $request->caid;

                    return view('portal.outflows.payment-requests.wca', compact('breadcrumbs', 'caid', 'ca', 'org', 'projects'));
                } else {
                    return redirect()->route('portal.payment-requests.show', $request->caid)->withDanger('Cannot create payment request for this cash advance entry.');
                }
            } else {
                return redirect()->route('portal.payment-requests.show', $request->caid)->withDanger('Cannot create payment request for this cash advance entry.');
            }
        }

        if ($request->has('pcaid')) {
            $pca = ProjectCashAdvance::whereCode($request->pcaid)->first();
            if ($pca && $pca->payment_request_id == null) {
                if ($pca->status == 'submitted') {
                    $pcaid = $request->pcaid;
                }

                return view('portal.outflows.payment-requests.wpca', compact('breadcrumbs', 'pcaid', 'pca', 'org', 'projects'));
            } else {
                return redirect()->route('portal.project-payment-requests.show', $request->pcaid)->withDanger('Cannot create payment request for this project cash advance entry.');
            }
        }

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()->whereStatus('uploaded')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()->whereStatus('uploaded')->get();

        return view('portal.outflows.payment-requests.create', compact('breadcrumbs', 'org', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'projects'));
    }

    public function store(PrfStoreRequest $request)
    {
        $org = auser()->organization;
        DB::beginTransaction();
        try {
            $pr = new PaymentRequest();
            $pr->organization_id = $org->id;
            $pr->creator_id = auser()->id;
            $pr->request_date = $request->request_date;
            $pr->mop = $request->mop;
            $pr->type = $request->request_type;
            $pr->status = $request->status;
            $pr->req_payment_date = $request->req_payment_date;
            $pr->instructions = $request->instructions;
            $pr->payee = $request->payee;
            $pr->tax_code_id = $request->tax_code_id;
            $pr->save();

            if (is_numeric($request->project)) {
                $project = Project::find($request->project);
                if (!$project) {
                    return redirect()->route('portal.payment-requests.index')
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }

            switch($request->request_type) {
                case 'ca':
                    $ca = CashAdvance::find($request->cash_advance_id);
                    $ca->payment_request_id = $pr->id;
                    // $ca->status = 'liquidated';
                    $ca->save();

                    $pr->total_amt = $ca->budget_amt;
                    $pr->purpose = $ca->purpose;
                    $pr->requestor = $ca->requestor;
                    $pr->project_id = $project->id;
                    $pr->save();

                    activity()
                    ->performedOn($pr)
                    ->useLog('pr')
                    ->causedBy(auser()->id)
                    ->withProperties([
                        'cash_advance_id' => $ca->id,
                    ])->log('created from cash advance');

                    activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->withProperties([
                        'payment_request_id' => $pr->id,
                    ])->log('linked with payment request');

                    break;
                case 'pca':
                    $pca = ProjectCashAdvance::find($request->project_cash_advance_id);
                    $pca->payment_request_id = $pr->id;
                    $pca->save();

                    $pr->total_amt = $pca->budget_amt;
                    $pr->purpose = $pca->purpose;
                    $pr->requestor = $pca->requestor;
                    $pr->project_id = $project->id;
                    $pr->save();

                    activity()
                    ->performedOn($pr)
                    ->useLog('pr')
                    ->causedBy(auser()->id)
                    ->log('created from invoice payment');

                    activity()
                    ->performedOn($pca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->withProperties([
                        'payment_request_id' => $pr->id,
                    ])->log('linked with payment request');

                    break;
                default:
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
                    $pr->project_id = $project->id;
                    $pr->total_amt = $request->total_amt_breakdown_inp;
                    $pr->save();

                    if($request->mop == 'ip'){
                        activity()
                        ->performedOn($pr)
                        ->useLog('pr')
                        ->causedBy(auser()->id)
                        ->log('created from invoice payment');
                    }

                    if($request->mop == 'wt'){
                        activity()
                        ->performedOn($pr)
                        ->useLog('pr')
                        ->causedBy(auser()->id)
                        ->log('created from wire transfer');
                    }
                    
                    $count = count($request->pr_item_group);
                    for ($i = 0; $i < $count; $i++) {
                        $pri = new PaymentRequestItem();
                        $pri->organization_id = $org->id;
                        $pri->payment_request_id = $pr->id;
                        $pri->name = $request->pr_item_group[$i]['expense_item'];
                        $pri->amt = $request->pr_item_group[$i]['expense_item_amt'];
                        $strFile = 'pr_item_group.' . $i . '.expense_item_file';

                        $uuid = Str::uuid();
                        $pri->save();
                        // $pri->uuid = $uuid;
                        if (request()->hasFile($strFile)) {
                            $file = request()->file($strFile);
                            $filename = $pri->organization->code . '/payment-request-items/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                            $path = $filename;
                            $path = $file->storeAs('attachments', $path);
                            $media = new MediaFile([
                                'name' => $filename,
                                'uuid' => $uuid,
                                'attachment' => $path,
                                'type' => 'ff',
                            ]);
                            $pri->attachments()->save($media);
                        }
                    }
                    break;
            }

            if ($pr->status == 'draft') {
                $pr->drafted_date = date('Y-m-d H:i:s');
                $pr->save();
                DB::commit();

                activity()
                    ->performedOn($pr)
                    ->useLog('pr')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                // $recipient = User::find($request->reviewer_id);
                $pr->submitted_date = date('Y-m-d H:i:s');
                $pr->save();
                DB::commit();

                activity()
                    ->performedOn($pr)
                    ->useLog('pr')
                    ->causedBy(auser()->id)
                    ->log('submitted');
            }

            $status_msg = [
                'draft' => 'Payment Request form saved as draft!',
                'submitted' => 'Payment Request form saved for printing!',
            ];

            return redirect()->route('portal.payment-requests.show', vaultin($pr->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.payment-requests.index')->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $org = auser()->organization;
        $pr = PaymentRequest::organizationWide()->whereCode(vaultout($cipher))->first();

        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.payment-requests.index'), 'name'=>'Payment Request Forms'],
                ['name'=>   'Payment Request Form details'],
            ];

            $activities = Activity::where('subject_type', PaymentRequest::class)->where('subject_id', $pr->id)->get();

            $model = $pr;
            if ($pr->tax_code_id) {
                $steps = [
                    ['status' => 'draft', 'date' => humanify($model->drafted_date), 'display' => 'Draft'],
                    ['status' => 'submitted', 'date' => humanify($model->submitted_date), 'display' => 'For Printing'],
                    ['status' => 'uploaded', 'date' => humanify($model->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                    ['status' => 'released', 'date' => humanify($model->released_date), 'display' => 'EWT Released'],
                    ['status' => 'approved', 'date' => humanify($model->approved_date), 'display' => 'Closed'],
                ];
            } else {
                $steps = [
                    ['status' => 'draft', 'date' => humanify($model->drafted_date), 'display' => 'Draft'],
                    ['status' => 'submitted', 'date' => humanify($model->submitted_date), 'display' => 'For Printing'],
                    ['status' => 'uploaded', 'date' => humanify($model->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                    ['status' => 'approved', 'date' => humanify($model->approved_date), 'display' => 'Closed'],
                ];
            }

            $cashVouchers = CashVoucher::organizationWide()->whereStatus('approved')->get();
            $checkVouchers = CheckVoucher::organizationWide()->whereStatus('approved')->get();
            $pettyCashVouchers = PettyCashVoucher::organizationWide()->whereStatus('approved')->get();

            return view('portal.outflows.payment-requests.show', compact(
                'breadcrumbs',
                'org',
                'pr',
                'steps',
                'cipher',
                'activities',
                'cashVouchers',
                'checkVouchers',
                'pettyCashVouchers'
            ));
        } else {
            return redirect()->route('portal.payment-requests.index')
                ->with('danger', 'Invalid payment request entry..');
        }
    }

    public function edit(Request $request, $cipher)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.payment-requests.index'), 'name'=>'Payment Requests'],
            ['name'=> 'Edit Payment Request Entry for ' . $org->name],
        ];

        $pr = PaymentRequest::organizationWide()->whereCode(vaultout($cipher))->first();
        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            return view('portal.outflows.payment-requests.edit', compact('breadcrumbs', 'org', 'pr'));
        } else {
            return redirect()->back()
                ->with('danger', 'Invalid action..');
        }
    }

    public function update(PrfStoreRequest $request, $cipher)
    {
        $organization = auser()->organization;
        $pr = PaymentRequest::organizationWide()->whereCode(vaultout($cipher))->first();
        $pr->organization_id = $organization->id;
        $pr->request_date = $request->request_date;
        $pr->requestor = $request->requestor;
        $pr->type = $request->request_type;
        $pr->purpose = $request->purpose;
        $pr->status = $request->status;
        $pr->req_payment_date = $request->req_payment_date;
        $pr->instructions = $request->instructions;
        $pr->payee = $request->payee;
        $pr->project = $request->project;
        $pr->save();

        if ($request->cash_advance_id) {
            $ca = CashAdvance::find($request->cash_advance_id);
            $ca->payment_request_id = $pr->id;
            $ca->save();
        } else {
            $pr->total_amt = $request->total_amt_breakdown_inp;
            $pr->save();
            PaymentRequestItem::where('payment_request_id', $pr->id)->delete();
            $count = count($request->pr_item_group);
            for ($i = 0; $i < $count; $i++) {
                $pri = new PaymentRequestItem();
                $pri->organization_id = $organization->id;
                $pri->payment_request_id = $pr->id;
                $pri->name = $request->pr_item_group[$i]['expense_item'];
                $pri->amt = $request->pr_item_group[$i]['expense_item_amt'];
                $pri->attachment = $request->pr_item_group[$i]['expense_item_file'];
                $pri->save();

                $uuid = Str::uuid();
                
                $strFile = 'pr_item_group.' . $i . '.expense_item_file';
                if ($request->hasFile($strFile)) {
                    $file = $request->file($strFile);
                    $filename = str_replace(' ', '_', $uuid) . '.' . $file->getorganizationOriginalExtension();
                    $path = '/' . $organization->cipher . '/' . date('Y') . '/' . date('Y.m') . '/pri/' . $filename;
                    $request->pr_item_group[$i]['expense_item_file']->storeAs('attachments', $path);
                    $pri->attachment = $path;
                }
            }
        }

        if ($pr->status == 'draft') {
            $pr->drafted_date = date('Y-m-d H:i:s');
            $pr->save();
        } else {
            $recipient = User::find($request->approver_id);
            $pr->submitted_date = date('Y-m-d H:i:s');
            $pr->save();
        }

        $status_msg = [
            'draft' => 'Payment Request form saved as draft!',
            'submitted' => 'Payment Request form saved for printing!',
        ];

        return redirect()->route('portal.payment-requests.show', $cipher)
            ->withSuccess($status_msg[$request->status]);
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);

        DB::beginTransaction();
        try {
            $pr = PaymentRequest::whereCode(vaultout($cipher))->firstOrFail();
            if ($pr && $pr->creator_id == auser()->id) {
                $pr->status = 'uploaded';
                $pr->uploaded_date = date('Y-m-d H:i:s');

                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->attachments()->whereType('ff')->first();
                    if ($prff && Storage::disk('attachments')->exists($prff->attachment)) {
                        Storage::disk('attachments')->delete($prff->attachment);
                    }

                    $file = request()->file('entity_upload_file');
                    $filename = $pr->organization->code . '/payment-requests/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                    ]);
                    $pr->attachments()->save($media);
                }
                $pr->save();
                DB::commit();

                activity()
                    ->performedOn($pr)
                    ->useLog('pr')
                    ->causedBy(auser()->id)
                    ->log('uploaded');
            }

            return redirect()->route('portal.payment-requests.show', $cipher)->withSuccess('Payment Request offline file has been uploaded.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.payment-requests.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function uploadwt(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);

        DB::beginTransaction();
        try {
            $pr = PaymentRequest::whereCode(vaultout($cipher))->firstOrFail();
            if ($pr && $pr->creator_id == auser()->id) {
                $pr->status = 'uploaded';
                $pr->uploaded_date = date('Y-m-d H:i:s');
                $pr->save();

                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->getWtFile();
                    if ($prff && Storage::disk('attachments')->exists($prff->attachment)) {
                        Storage::disk('attachments')->delete($prff->attachment);
                    }

                    $file = request()->file('entity_upload_file');
                    $filename = $pr->organization->code . '/payment-requests/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'remarks' => 'wt_doc',
                    ]);
                    $pr->attachments()->save($media);
                }
                DB::commit();

                activity()
                    ->performedOn($pr)
                    ->useLog('pr')
                    ->causedBy(auser()->id)
                    ->log('uploaded with bank/wire transfer document');
            }

            return redirect()->route('portal.payment-requests.show', $cipher)->withSuccess('Bank/Wire Transfer file has been uploaded.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.payment-requests.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function approve($cipher)
    {
        $pr = PaymentRequest::whereCode(vaultout($cipher))->firstOrFail();
        if ($pr && $pr->creator_id == auser()->id) {
            $pr->status = 'approved';
            $pr->approved_date = date('Y-m-d H:i:s');
            $pr->save();
            activity()
                ->performedOn($pr)
                ->useLog('pr')
                ->causedBy(auser()->id)
                ->log('approved');
        }

        return redirect()->route('portal.payment-requests.show', $cipher)->withSuccess('Payment Request entry has been approved.');
    }

    public function destroy($id)
    {
        PaymentRequest::findOrFail($id)->delete();
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $paymentRequestss = PaymentRequest::find($bulkids);
        foreach ($paymentRequestss as $pri) {
            if ($pri->paymentRequestItems) {
                $pri->paymentRequestItems()->delete();
            }
            $pri->delete();

            activity()
                ->performedOn($pri)
                ->useLog('pri')
                ->causedBy(auser()->id)
                ->log('deleted');
        }

        return redirect()->route('portal.payment-requests.index')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.payment-requests.index'), 'name'=>'Payment Requests'],
            ['name'=>'Payment Request Archives for ' . $org->name],
        ];
        $search = $request->get('search', '');

        $paymentRequests = PaymentRequest::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.payment-requests.table', compact('paymentRequests'));
        }

        return view('portal.outflows.payment-requests.archives', compact('breadcrumbs', 'paymentRequests'));
    }

    public function forceDelete($id)
    {
        $paymentRequest = PaymentRequest::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        foreach ($paymentRequest->paymentRequestItems() as $pri) {
            $pri->withTrashed()->forceDelete();
        }
        $paymentRequest->forceDelete();

        return redirect()->route('portal.payment-requests.archives')
                ->withSuccess('Payment Request entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $paymentRequests = PaymentRequest::withTrashed()->find($bulkids);
        foreach ($paymentRequests as $pri) {
            $pri->paymentRequestItems()->forceDelete();
            $pri->forceDelete();
        }

        return redirect()->route('portal.payment-requests.archives')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        PaymentRequest::organizationWide()->withTrashed()->find($id)->restore();

        return redirect()->route('portal.payment-requests.archives')
            ->withSuccess('Payment Request entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $paymentRequests = PaymentRequest::withTrashed()->find($bulkids);
        foreach ($paymentRequests as $pri) {
            $pri->paymentRequestItems()->restore();
            $pri->restore();
        }

        return redirect()->route('portal.payment-requests.archives')
            ->withSuccess('Selected entries have been restored!');
    }
}
