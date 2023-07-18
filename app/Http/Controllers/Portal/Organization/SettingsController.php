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
        $defaultSignatories = DefaultSignatory::organizationWide()->get()->sortBy('level');
        return view('portal.organization.document-settings', compact('defaultSignatories', 'organization'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'logo' => 'required|image|max:2048',
        ]);
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'logo' => 'required|image|max:2048',
        ]);
    }
}
