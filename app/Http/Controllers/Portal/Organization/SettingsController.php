<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Approver;
use App\Models\DefaultSignatory;
use App\Models\Signatory;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $modules = getDocModules([
            'include_groups' => [
                'transactional',
            ],
            'exclude' => [
                'Journal Entry',
                'Debit Note'
            ]
        ]);
        $defaultSignatories = DefaultSignatory::organizationWide()->get()->sortBy('level');
        $approvers = Approver::organizationWide()->get();

        $activities = Activity::organizationWide()
            ->where('subject_type', DefaultSignatory::class)
            ->orWhere('subject_type', Approver::class)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('portal.organization.document-settings', 
            compact('breadcrumbs',
            'defaultSignatories', 
            'organization', 
            'modules', 
            'approvers',
            'activities'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'title' => 'required|string',
            'name' => 'required|string',
            'position' => 'required|string',
            'level' => 'nullable|numeric',
            'force' => 'nullable|boolean',
        ]);

        $lastLevel = DefaultSignatory::organizationWide()->where('document_type', $request->document_type)->max('level') ?? 0;
        DB::beginTransaction();

        try {

            $this->createSignatory($request, $lastLevel);

            DB::commit();

            return redirect()->route('portal.organization.document-settings.index')
                ->withSuccess('Document settings saved successfully!');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Creating Document Signatory {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()->route('portal.organization.document-settings.index')
            ->withDanger(
                "Document settings could not be saved. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
    }
}

    public function edit($id)
    {
        $signatory = DefaultSignatory::find(decrypt($id));

        return response()->json(['signatory' => $signatory]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'document_type' => 'required|string',
            'title' => 'required|string',
            'name' => 'required|string',
            'position' => 'required|string',
            'level' => 'nullable|numeric',
        ]);

        DB::beginTransaction();

        try {

            $signatory = DefaultSignatory::query()->findOrFail(decrypt($id));
            $lastLevel = DefaultSignatory::organizationWide()->where('document_type', $request->document_type)->max('level');

            $signatory->update([
                'organization_id' => auser()->active_organization_id,
                'document_type' => $request->document_type,
                'title' => $request->title,
                'name' => $request->name,
                'position' => $request->position,
            ]);

            // Switch when only two signatories left
            if ($signatory->level != $request->level && $request->document_type == $signatory->document_type) {
                $signatoryTwo = DefaultSignatory::organizationWide()
                    ->where('document_type', $request->document_type)
                    ->whereLevel($request->level ?? $lastLevel)
                    ->first();

                $this->switchSignatoryLevel($signatory, $signatoryTwo);

                DB::commit();

                return redirect()->route('portal.organization.document-settings.index')
                    ->withSuccess('Document settings updated successfully!');
            }

            if (($signatory->document_type != $request->document_type) || $request->level == null) {
                $signatory->delete();
                $this->createSignatory($request, $lastLevel);

                DB::commit();

                return redirect()->route('portal.organization.document-settings.index')
                    ->withSuccess('Document settings updated successfully!');
            }

            DB::commit();

            return redirect()->route('portal.organization.document-settings.index')
                ->withSuccess('Document settings updated successfully!');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Updating Document Signatory {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()->route('portal.organization.document-settings.index')
            ->withDanger(
                "Document settings could not be updated. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
    }
}


    public function destroy($id)
    {
        $entry = DefaultSignatory::query()->findOrFail(decrypt($id));
        DB::beginTransaction();

        try {

            $documentType = $entry->document_type;
            $entry->delete();

            $defaultSignatories = DefaultSignatory::organizationWide()
                ->where('document_type', $documentType)
                ->orderBy('level')
                ->get();

            $defaultSignatories->map(function ($signatory, $index) {
                $signatory->level = $index + 1;
                $signatory->save();
            });

            DB::commit();

            return redirect()->route('portal.organization.document-settings.index')
                ->withSuccess('Document settings saved successfully!');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Deleting Document Signatory {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()->route('portal.organization.document-settings.index')
            ->withDanger(
                "Document settings could not be deleted. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
    }
}

    protected function createSignatory(Request $request, $lastLevel)
    {
        // If the level is on the far end of signatory level
        if (($request->level && $request->level >= $lastLevel) || $request->level == null) {
            $level = $request->level == $lastLevel ?
                $lastLevel + 1 : $lastLevel;
            DefaultSignatory::create([
                'organization_id' => auser()->active_organization_id,
                'document_type' => $request->document_type,
                'title' => $request->title,
                'name' => $request->name,
                'position' => $request->position,
                'level' => $level,
            ]);

            $defaultSignatories = DefaultSignatory::organizationWide()
                ->where('document_type', $request->document_type)
                ->orderBy('level')
                ->get();

            $defaultSignatories->map(function ($signatory, $index) {
                $signatory->level = $index + 1;
                $signatory->save();
            });

            return;
        }

        $defaultSignatories = DefaultSignatory::organizationWide()
            ->where('document_type', $request->document_type)
            ->orderBy('level')
            ->get();

        // Push all levels by one if the signatory level is greater than or equal the request level
        $defaultSignatories->map(function ($signatory, $index) use ($request) {
            if (($signatory->level >= $request->level) && $request->level == 1) {
                $signatory->level = $index + 2;
                $signatory->save();
            } elseif ($signatory->level >= $request->level) {
                $signatory->level = $index + 1;
                $signatory->save();
            }
        });

        DefaultSignatory::create([
            'organization_id' => auser()->active_organization_id,
            'document_type' => $request->document_type,
            'title' => $request->title,
            'name' => $request->name,
            'position' => $request->position,
            'level' => $request->level,
        ]);
    }

    protected function switchSignatoryLevel(DefaultSignatory $signatoryOne, DefaultSignatory $signatoryTwo)
    {
        $levelOne = $signatoryOne->level;
        $levelTwo = $signatoryTwo->level;

        $signatoryOne->update(['level' => $levelTwo]);
        $signatoryTwo->update(['level' => $levelOne]);
    }
}
