<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizationProfileStoreRequest;
use App\Models\Organization;
use App\Models\OrgProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizationProfileController extends Controller
{
    public function store(OrganizationProfileStoreRequest $request, $cipher)
    {
        $organization = Organization::whereCode(decrypt($cipher))->first();

        $profile = OrgProfile::create([
            'tin' => $request->tin,
            'website' => $request->website,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'organization_id' => $organization->id,
        ]);

        return redirect()->route('deep.organizations.show', encrypt($organization->code))
            ->with('success', 'Profile Completed successfully!');
    }

    public function edit($cipher, $id)
    {
        $profile = OrgProfile::find($id);

        return response()->json($profile);
    }

    public function update(Request $request, $cipher, $id)
    {
        $validated = $request->validate([
            'tin' => 'nullable|string|max:40',
            'webiste' => 'nullable|string|max:50',
            'email' => ['required', 'email', 'max:255', Rule::unique('org_profiles')->ignore($id)],
            'telephone' => 'nullable',
        ]);

        $organization = Organization::whereCode(decrypt($cipher))->first();

        $profile = OrgProfile::find($id)
            ->update([
                'tin' => $request->tin,
                'website' => $request->website,
                'email' => $request->email,
                'telephone' => $request->telephone,
            ]);

        return redirect()->route('deep.organizations.show', encrypt($organization->code))
            ->with('success', 'Profile successfully Updated!');
    }

    public function destroy($cipher, $id)
    {
        // code...
    }
}
