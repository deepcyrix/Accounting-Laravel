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
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Conversion Rates'],
        ];

        [$primaryCurrency, $secondaryCurrency] = $this->getCurrencies();

        $search = $request->get('search', '');
        $conversionRates = ConversionRate::search($search)
            ->where([
                'base_currency_id' => $primaryCurrency->id,
                'target_currency_id' => $secondaryCurrency->id,
            ])
            ->orderBy('date', 'desc')
            ->paginate(20)
            ->withQueryString();
        $currencies = Currency::all();

        if ($request->ajax()) {
            return view('portal.organization.conversion-rates.table', compact('conversionRates', 'currencies'));
        }

        return view(
            'portal.organization.conversion-rates.index',
            compact('breadcrumbs', 'conversionRates', 'search', 'currencies', 'primaryCurrency', 'secondaryCurrency'),
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'remarks' => 'nullable',
        ]);

        [$primaryCurrency, $secondaryCurrency] = $this->getCurrencies();

        ConversionRate::create([
            'date' => $request->date,
            'base_currency_id' => $primaryCurrency->id,
            'amount' => $request->amount,
            'target_currency_id' => $secondaryCurrency->id,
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
            'conversion_rate' => $conversionRate,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'remarks' => 'nullable',
        ]);

        $rate = ConversionRate::findOrFail($id);
        $rate->update([
            'date' => $request->date,
            'amount' => $request->amount,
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

    protected function getCurrencies()
    {
        $defaultCurrency = Currency::find(111);
        $defaultSecondaryCurrency = Currency::find(147);
        $primaryCurrency = auser()->organization?->currency ?? $defaultCurrency;
        $secondaryCurrency = auser()->organization?->secondary ?? $defaultSecondaryCurrency;

        return [$primaryCurrency, $secondaryCurrency];
    }
}
