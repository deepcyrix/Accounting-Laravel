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
                deleteSftpFile($organization->logo);
            }
            $file = request()->file('logo');
            $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
            $filename = obfuscate($organization->code).'/logos'.'/'.$basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $organization->logo = $path;
        }
        $organization->save();

        return response()
            ->json([
                'success' => true,
                'path' => getSftpStaticFile($path),
                'message' => 'File uploaded successfully',
            ]);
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
                deleteSftpFile($organization->icon_logo);
            }
            $file = request()->file('icon');
            $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
            $filename = obfuscate($organization->code).'/iconlogos'.'/'.$basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $organization->icon_logo = $path;
        }
        $organization->save();

        return response()
            ->json([
                'success' => true,
                'path' => getSftpStaticFile($path),
                'message' => 'File uploaded successfully',
            ]);
    }
}
