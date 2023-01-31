<?php

namespace App\Http\Controllers\Core;

use App\Models\Inflows\InvoicePeriod;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoicePeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Service Items'],
        ];

        $search = $request->get('search', '');
        $invoice_periods = InvoicePeriod::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();


        if ($request->ajax()) {
            return view('core.invoice-periods.table', compact('invoice_periods'));
        }

        return view('core.invoice-periods.index', compact('breadcrumbs', 'invoice_periods','search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:invoice_periods|max:255',
        ]);

        $ip = new InvoicePeriod();
        $ip->name = $request->name;
        $ip->save();

        return redirect()->route('core.invoice-periods.index')->with('success', 'Successfully Created Invoice Period');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ip = InvoicePeriod::find($id);

        return response()->json($ip);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $ip = InvoicePeriod::find($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:invoice_periods,name,'.$ip->id,
        ]);

        $ip->name = $request->name;
        $ip->save();

        return redirect()->route('core.invoice-periods.index')->with('success', 'Successfully Updated Invoice Period');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ip = InvoicePeriod::find($id)->delete();

        return redirect()->route('core.invoice-periods.index')->with('success', 'Successfully Deleted Invoice Period');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $ips = InvoicePeriod::find($bulkids);

        foreach ($ips as $ip) {
            $ip->delete();
        }

        return redirect()->route('core.invoice-periods.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
