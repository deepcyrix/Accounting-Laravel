<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Models\Organization;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Str;

class ProfileController extends Controller
{
    public function uploadLogo(Request $request)
    {
        $validatedData = $request->validate([
            'logo' => 'required|image|max:2048'
        ]);

        $org = auser()->organization;
        $uuid = Str::uuid();
        if($org->uuid){
            $uuid = $org->uuid;
        }
        if (request()->hasFile('logo')) {
            if ($org->logo) {
                deleteLocalFile($org->logo);
            }
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 'public');
            $org->logo = $path;
        }
        $org->save();

        return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
    }

    public function uploadIcon(Request $request)
    {
        $validatedData = $request->validate([
            'icon' => 'required|image|max:2048'
        ]);

        $org = auser()->organization;
        $uuid = Str::uuid();
        if($org->uuid){
            $uuid = $org->uuid;
        }
        if (request()->hasFile('icon')) {
            if ($org->icon_logo) {
                deleteLocalFile($org->icon_logo);
            }
            $file = request()->file('icon');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 'public');
            $org->icon_logo = $path;
        }
        $org->save();

        return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
    }
}
