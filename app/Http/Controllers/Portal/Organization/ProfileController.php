<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function uploadLogo(Request $request)
    {
        $validatedData = $request->validate([
            'logo' => 'required|image|max:2048',
        ]);

        $organization = auser()->organization;
        $uuid = Str::uuid();
        if ($organization->uuid) {
            $uuid = $organization->uuid;
        }
        if (request()->hasFile('logo')) {
            if ($organization->logo) {
                deleteLocalFile($organization->logo);
            }
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 'public');
            $organization->logo = $path;
        }
        $organization->save();

        return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
    }

    public function uploadIcon(Request $request)
    {
        $validatedData = $request->validate([
            'icon' => 'required|image|max:2048',
        ]);

        $organization = auser()->organization;
        $uuid = Str::uuid();
        if ($organization->uuid) {
            $uuid = $organization->uuid;
        }
        if (request()->hasFile('icon')) {
            if ($organization->icon_logo) {
                deleteLocalFile($organization->icon_logo);
            }
            $file = request()->file('icon');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 'public');
            $organization->icon_logo = $path;
        }
        $organization->save();

        return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
    }
}
