<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', Invoice::class);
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
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $request->session()->forget('startdate');
        $request->session()->forget('enddate');

        if($request->has('daterange')){
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $invoices = Invoice::organizationWide()
                ->search($search)
                ->whereBetween('inv_date',[$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }
        
        $request->session()->put('invoices', $invoices);

        return view('portal.inflows.invoices.index', compact('breadcrumbs', 'org', 'invoices', 'customers'));
    }

    public function destroy($id)
    {
        $invoice = Invoice::organizationWide()
            ->where('id', $id)->first();

        // foreach($salesOrder->salesOrderItems() as $so){
        //     $so->delete();
        // }
        $invoice->delete();

        return redirect()->route('portal.invoices.index')
                ->with('success', 'Sales Order entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::find($bulkids);
        foreach ($invoices as $inv) {
            //$so->salesOrderItems()->delete();
            $inv->delete();
        }

        return redirect()->route('portal.invoices.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
