<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\ConversionRate;
use App\Models\Currency;
use Illuminate\Http\Request;

class ConversionRateController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', ConversionRate::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Conversion Rates'],
        ];

        $search = $request->get('search', '');
        $conversionRates = ConversionRate::search($search)
            ->orderBy('date', 'desc')
            ->paginate(20)
            ->withQueryString();

        $currencies = Currency::all();

        if ($request->ajax()) {
            return view('core.conversion-rates.table', compact('conversionRates', 'currencies'));
        }

        return view(
            'core.conversion-rates.index',
            compact('breadcrumbs', 'conversionRates', 'search', 'currencies')
        );
    }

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
            ->route('core.conversion-rates.index')
            ->withSuccess('Rate added successfully!');
    }
}
