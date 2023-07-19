<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Models\DefaultSignatory;
use App\Models\Signatory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Str;

class SettingsController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $modules = getDocModules();
        $defaultSignatories = DefaultSignatory::organizationWide()->get()->sortBy('level');
        return view('portal.organization.document-settings', compact('breadcrumbs', 'defaultSignatories', 'organization', 'modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'title' => 'required|string',
            'name' => 'required|string',
            'position' => 'required|string',
            'level' => 'nullable|numeric'
        ]);

        $existsLevel = DefaultSignatory::organizationWide()->where('document_type', $request->document_type)->where('level', $request->level)->first();
        if ($existsLevel) {
            return redirect()->route('portal.organization.document-settings.index')
            ->withDanger('Entry with level ' . $request->level . ' already exists!');
        }

        $lastLevel = DefaultSignatory::organizationWide()->where('document_type', $request->document_type)->max('level');
        DefaultSignatory::create([
            'organization_id' => auser()->active_organization_id,
            'document_type' => $request->document_type,
            'title' => $request->title,
            'name' => $request->name,
            'position' => $request->position,
            'level' => $lastLevel ? $lastLevel + 1 : 1,
        ]);

        return redirect()->route('portal.organization.document-settings.index')
            ->withSuccess('Document settings saved successfully!');
    }

    public function edit($id)
    {
        $signatory = DefaultSignatory::find(vaultout($id));
        return response()->json(['signatory' => $signatory]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'document_type' => 'required|string',
            'title' => 'required|string',
            'name' => 'required|string',
            'position' => 'required|string',
            'level' => 'nullable|numeric'
        ]);

        $existsLevel = DefaultSignatory::organizationWide()->where('document_type', $request->document_type)->where('level', $request->level)->first();
        if ($existsLevel) {
            return redirect()->route('portal.organization.document-settings.index')
            ->withDanger('Entry with level ' . $request->level . ' already exists!');
        }

        $lastLevel = DefaultSignatory::organizationWide()->where('document_type', $request->document_type)->max('level');
        $entry = DefaultSignatory::find(vaultout($id));
        $entry->document_type = $request->document_type;
        $entry->title = $request->title;
        $entry->name = $request->name;
        $entry->position = $request->position;
        $entry->level = $lastLevel ? $lastLevel + 1 : 1;
        $entry->save();
        return redirect()->route('portal.organization.document-settings.index')
            ->withSuccess('Document settings updated successfully!');
    }

    public function destroy($id)
    {
        $entry = DefaultSignatory::find(vaultout($id));
        $entry->delete();

        return redirect()->route('portal.organization.document-settings.index')
                ->with('success', 'Signatory entry deleted!');
    }
}
