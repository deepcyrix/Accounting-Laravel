<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Str;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Invoice::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Invoices for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        $search = $request->get('search', '');
        $invoices = Invoice::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $request->session()->forget('startdate');
        $request->session()->forget('enddate');

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $invoices = Invoice::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('inv_date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $request->session()->put('invoices', $invoices);

        if ($request->ajax()) {
            return view('portal.inflows.invoices.table', compact('invoices'));
        }

        return view('portal.inflows.invoices.index', compact('breadcrumbs', 'org', 'invoices', 'customers'));
    }

    public function destroy($id)
    {
        $invoice = Invoice::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete',$invoice, Invoice::class);

        // foreach($saleinvrder->saleinvrderItems() as $inv){
        //     $inv->delete();
        // }
        $invoice->delete();

        activity()
                    ->performedOn($invoice)
                    ->useLog('inv')
                    ->causedBy(auser()->id)
                    ->log('deleted');

        return redirect()->route('portal.invoices.index')
                ->with('success', 'Sales Order entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', Invoice::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::find($bulkids);
        foreach ($invoices as $inv) {
            //$inv->saleinvrderItems()->delete();
            $inv->delete();
            activity()
                    ->performedOn($inv)
                    ->useLog('inv')
                    ->causedBy(auser()->id)
                    ->log('deleted');
        }

        return redirect()->route('portal.invoices.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function submit($cipher)
    {
        $inv = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($inv) {
            $inv->status = 'submitted';
            $inv->save();

            activity()
                ->performedOn($inv)
                ->useLog('inv')
                ->causedBy(auser()->id)
                ->log('for printing');

            // notify approver here
            // $recipient = User::find($request->approver);
            // $details = [
            //     'full_name' => $recipient->full_name,
            //     'code' => $ca->code,
            // ];
            // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
            // Notification::send(auser(), new CashAdvanceSubmittedNotification($ca));
            // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
        }
        if ($inv->type == 'ExVAT') {
            return redirect()->route('portal.invoices.showEx', vaultin($inv->code))->withSuccess('Invoice Entry has been submitted for printing.');
        }
        if ($inv->type == 'IncVAT') {
            return redirect()->route('portal.invoices.showInc', vaultin($inv->code))->withSuccess('Invoice Entry has been submitted for printing.');
        }
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'attachment' => 'required|file',
        ]);

        $inv = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($inv) {
            $inv->status = 'approved';
            $inv->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            //$inv->uuid = $uuid;
            if (request()->hasFile('attachment')) {
                $file = request()->file('attachment');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('invoices/' . $inv->organization->code, $path, 's3');
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path
                ]);
                $inv->mediaFiles()->save($media);
                //$inv->attachment = $path;
            }
            $inv->save();

            activity()
                ->performedOn($inv)
                ->useLog('inv')
                ->causedBy(auser()->id)
                ->log('uploaded');

            // notify approver here
            // $recipient = User::find($request->approver);
            // $details = [
            //     'full_name' => $recipient->full_name,
            //     'code' => $inv->code,
            // ];
            // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
            // Notification::send(auser(), new CashAdvanceSubmittedNotification($inv));
            // Notification::send($recipient, new CashAdvanceForApprovalNotification($inv));
        }
        if ($inv->type == 'ExVAT') {
            return redirect()->route('portal.invoices.showEx', $cipher)->withSuccess('Invoice offline file has been uploaded.');
        }
        if ($inv->type == 'IncVAT') {
            return redirect()->route('portal.invoices.showInc', $cipher)->withSuccess('Invoice offline file has been uploaded.');
        }
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.invoices.index'), 'name'=>'Invoices'],
            ['name'=>'Invoices Archives for ' . $org->name],
        ];
        $search = $request->get('search', '');

        $invoices = Invoice::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.inflows.invoices.table', compact('invoices'));
        }

        return view('portal.inflows.invoices.archives', compact('breadcrumbs', 'invoices'));
    }

    public function forceDelete($id)
    {
        $invoice = Invoice::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('delete',$invoice, Invoice::class);
        foreach ($invoice->downpayments() as $dw) {
            $dw->delete();
        }

        $invoice->forceDelete();

        return redirect()->route('portal.invoices.archives')
                ->with('success', 'Invoice entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('delete-any', Invoice::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::withTrashed()->find($bulkids);
        foreach ($invoices as $inv) {
            $inv->downpayments()->delete();
            $inv->forceDelete();
        }

        return redirect()->route('portal.invoices.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $inv = Invoice::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore',$inv, Invoice::class);
        $inv->restore();
        activity()
            ->performedOn($inv)
            ->useLog('inv')
            ->causedBy(auser()->id)
            ->log('restored');
        
        session()->flash('success', 'Invoice entry has been restored successfully!');

        return redirect()->route('portal.invoices.archives');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', Invoice::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::withTrashed()->find($bulkids);
        foreach ($invoices as $inv) {
            $inv->restore();
            activity()
                ->performedOn($inv)
                ->useLog('inv')
                ->causedBy(auser()->id)
                ->log('restored');
        }

        return redirect()->route('portal.invoices.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
