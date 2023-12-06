<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
// use App\Http\Requests\AddressStoreRequest;
// use App\Http\Requests\AddressUpdateRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Models\ConversionRate;
use Illuminate\Http\Request;

class ConversionRateController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', ConversionRate::class);
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Conversion Rates'],
        ];

        $search = $request->get('search', '');
        $conversionRates = ConversionRate::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.conversion-rates.table', compact('conversionRates'));
        }

        return view('core.conversion-rates.index',
            compact('breadcrumbs', 'conversionRates', 'search'));
    }

    public function store(Request $request)
    {
        ConversionRate::create([
            'date' => $request->date,
            'amount' => $request->amount,
            'remarks' => $request->remarks
        ]);

        return redirect()
            ->route('core.conversion-rates.index')
            ->withSuccess('Rate added successfully!');
    }
}
