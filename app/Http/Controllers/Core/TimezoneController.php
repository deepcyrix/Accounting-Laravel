<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\TimezoneStoreRequest;
use App\Http\Requests\TimezoneUpdateRequest;
use App\Models\Timezone;
use Camroncade\Timezone\Facades\Timezone as Time;
use Countries;
use Illuminate\Http\Request;

class TimezoneController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Timezone::class);
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Modules'],
        ];

        $timezone_select = Time::selectForm(
            'Europe/London',
            '',
            ['class' => 'basic form-select',
            'name' => 'timezone', ]
        );
        $countries = Countries::getList('en', 'php');
        $search = $request->get('search', '');
        $timezones = Timezone::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.timezones.table', compact('timezones'));
        }

        return view('core.timezones.index', compact('breadcrumbs', 'timezones', 'countries', 'timezone_select', 'search'));
    }

    public function store(TimezoneStoreRequest $request)
    {
        $this->authorize('create', Timezone::class);

        $module = new Timezone();
        $module->name = $request->name;
        $module->save();

        return redirect()
            ->route('core.timezones.index')
            ->withSuccess('Timezone added successfully!');
    }

    public function edit($id)
    {
        $module = Timezone::find($id);

        return response()->json($module);
    }

    public function update(TimezoneUpdateRequest $request, $id)
    {
        $module = Timezone::find($id);
        $this->authorize('update', $module);

        $module->update($request->validated());

        return redirect()
            ->route('core.timezones.index')
            ->withSuccess('Timezone updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $module = Timezone::findOrFail($id);
        $this->authorize('delete', $module);

        $module->delete();

        return redirect()
            ->route('core.timezones.index')
            ->withSuccess('Timezone deleted successfully!');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        Timezone::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.timezones.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
