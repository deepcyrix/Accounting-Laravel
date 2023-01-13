<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaxCodeStoreRequest;
use App\Http\Requests\TaxCodeUpdateRequest;
use App\Models\TaxCode;
use Illuminate\Http\Request;

class TaxCodeController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', TaxCode::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'TaxCodes'],
        ];

        $search = $request->get('search', '');
        $taxCodes = TaxCode::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.tax-codes.table', compact('taxCodes'));
        }

        return view('core.tax-codes.index', compact('breadcrumbs', 'taxCodes', 'search'));
    }

    public function store(TaxCodeStoreRequest $request)
    {
        $this->authorize('create', TaxCode::class);

        $taxCode = new TaxCode();
        $taxCode->rate = $request->rate;
        $taxCode->code = $request->code;
        $taxCode->description = $request->description;
        $taxCode->save();

        return redirect()
            ->route('core.tax-codes.index')
            ->withSuccess('Tax Code added successfully!');
    }

    public function edit($id)
    {
        $taxCode = TaxCode::find($id);

        return response()->json($taxCode);
    }

    public function update(TaxCodeUpdateRequest $request, $id)
    {
        $taxCode = TaxCode::find($id);
        $this->authorize('update', $taxCode);

        $validated = $request->validated();
        $taxCode->rate = $request->rate;
        $taxCode->code = $request->code;
        $taxCode->description = $request->description;
        $taxCode->save();

        return redirect()
            ->route('core.tax-codes.index')
            ->withSuccess('Tax Code updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $taxCode = TaxCode::find($id);
        $this->authorize('delete', $taxCode);

        $taxCode->delete();

        return redirect()
            ->route('core.tax-codes.index')
            ->withSuccess('Tax Code deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        TaxCode::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.tax-codes.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
