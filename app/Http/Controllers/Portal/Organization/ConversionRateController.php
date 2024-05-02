<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\ConversionRate;
use App\Models\Currency;
use Illuminate\Http\Request;

class ConversionRateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Conversion Rates'],
        ];

        $search = $request->get('search', '');
        $conversionRates = ConversionRate::search($search)
            ->orderBy('date', 'desc')
            ->paginate(20)
            ->withQueryString();

        $currencies = Currency::all();
        $defaultCurrency = Currency::find(111);
        $defaultSecondaryCurrency = Currency::find(147);
        $primaryCurrency = auser()->organization->currency_id ?? $defaultCurrency->id;
        $secondaryCurrency = auser()->organization->other_currency_id ?? $defaultSecondaryCurrency->id;

        if ($request->ajax()) {
            return view('portal.organization.conversion-rates.table', compact('conversionRates', 'currencies'));
        }

        return view(
            'portal.organization.conversion-rates.index',
            compact('breadcrumbs', 'conversionRates', 'search', 'currencies', 'primaryCurrency', 'secondaryCurrency')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'base_currency_id' => 'required|numeric|exists:mysql2.currencies,id',
            'amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'target_currency_id' => 'required|numeric|exists:mysql2.currencies,id',
            'remarks' => 'nullable',
        ]);

        ConversionRate::create([
            'date' => $request->date,
            'base_currency_id' => $request->base_currency_id,
            'amount' => $request->amount,
            'target_currency_id' => $request->target_currency_id,
            'remarks' => $request->remarks,
        ]);

        return redirect()
            ->route('portal.conversion-rates.index')
            ->withSuccess('Rate added successfully!');
    }

    public function edit($id)
    {
        $conversionRate = ConversionRate::findOrFail($id);
        $conversionRate->load(['baseCurrency', 'targetCurrency']);
        return response()->json([
            'conversion_rate' => $conversionRate
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'base_currency_id' => 'required|numeric|exists:mysql2.currencies,id',
            'amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'target_currency_id' => 'required|numeric|exists:mysql2.currencies,id',
            'remarks' => 'nullable',
        ]);

        $rate = ConversionRate::findOrFail($id);
        $rate->update([
            'date' => $request->date,
            'base_currency_id' => $request->base_currency_id,
            'amount' => $request->amount,
            'target_currency_id' => $request->target_currency_id,
            'remarks' => $request->remarks,
        ]);

        return redirect()
            ->route('portal.conversion-rates.index')
            ->withSuccess('Rate updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ConversionRate $conversionRate)
    {
        $conversionRate->delete();

        return redirect()
            ->route('portal.conversion-rates.index')
            ->withSuccess('Rate deleted successfully!');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        ConversionRate::whereIn('id', $bulkids)->delete();
        return redirect()
            ->route('portal.conversion-rates.index')
            ->withSuccess('Rate deleted successfully!');
    }
}
