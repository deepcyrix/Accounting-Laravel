<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\CurrencyStoreRequest;
use App\Http\Requests\CurrencyUpdateRequest;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Currency::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Currencies'],
        ];

        $search = $request->get('search', '');
        $currencies = Currency::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.currencies.table', compact('currencies'));
        }

        return view('core.currencies.index', compact('breadcrumbs', 'currencies', 'search'));
    }

    public function store(CurrencyStoreRequest $request)
    {
        $this->authorize('create', Currency::class);

        $currency = new Currency();
        $currency->priority = $request->priority;
        $currency->iso_code = $request->iso_code;
        $currency->name = $request->name;
        $currency->symbol = $request->symbol;
        $currency->subunit = $request->subunit;
        $currency->subunit_to_unit = $request->subunit_to_unit;
        $currency->symbol_first = $request->symbol_first;
        $currency->html_entity = $request->html_entity;
        $currency->decimal_mark = $request->decimal_mark;
        $currency->thousands_separator = $request->thousands_separator;
        $currency->iso_numeric = $request->iso_numeric;
        $currency->save();

        return redirect()
            ->route('core.currencies.index')
            ->withSuccess('Currency added successfully!');
    }

    public function edit($id)
    {
        $currency = Currency::find($id);

        return response()->json($currency);
    }

    public function update(CurrencyUpdateRequest $request, $id)
    {
        $currency = Currency::find($id);
        $this->authorize('update', $currency);

        $validated = $request->validated();
        $currency->priority = $request->priority;
        $currency->iso_code = $request->iso_code;
        $currency->name = $request->name;
        $currency->symbol = $request->symbol;
        $currency->subunit = $request->subunit;
        $currency->subunit_to_unit = $request->subunit_to_unit;
        $currency->symbol_first = $request->symbol_first;
        $currency->html_entity = $request->html_entity;
        $currency->decimal_mark = $request->decimal_mark;
        $currency->thousands_separator = $request->thousands_separator;
        $currency->iso_numeric = $request->iso_numeric;
        $currency->save();

        return redirect()
            ->route('core.currencies.index')
            ->withSuccess('Currency updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $currency = Currency::find($id);
        $this->authorize('delete', $currency);

        $currency->delete();

        return redirect()
            ->route('core.currencies.index')
            ->withSuccess('Currency deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Currency::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.currencies.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
