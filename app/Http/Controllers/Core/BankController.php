<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BankStoreRequest;
use App\Http\Requests\BankUpdateRequest;
use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Bank::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Banks'],
        ];

        $search = $request->get('search', '');
        $banks = Bank::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.banks.table', compact('banks'));
        }

        return view('core.banks.index', compact('breadcrumbs', 'banks', 'search'));
    }

    public function store(BankStoreRequest $request)
    {
        $this->authorize('create', Bank::class);

        $bank = new Bank();
        $bank->name = $request->name;
        $bank->alias = $request->alias;
        $bank->save();

        return redirect()
            ->route('core.banks.index')
            ->withSuccess('Bank added successfully!');
    }

    public function edit($id)
    {
        $bank = Bank::find($id);

        return response()->json($bank);
    }

    public function update(BankUpdateRequest $request, $id)
    {
        $bank = Bank::find($id);
        $this->authorize('update', $bank);

        $validated = $request->validated();
        $bank->name = $request->name;
        $bank->alias = $request->alias;
        $bank->save();

        return redirect()
            ->route('core.banks.index')
            ->withSuccess('Bank updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $bank = Bank::find($id);
        $this->authorize('delete', $bank);

        $bank->delete();

        return redirect()
            ->route('core.banks.index')
            ->withSuccess('Bank deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Bank::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.banks.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
