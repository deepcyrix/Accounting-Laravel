<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Contracts\Compressable;
use App\Facades\Compressor;
use Str;

class MediaController extends Controller
{
    public function index($folder, $model, $cipher)
    {
        $decipher = vaultout($cipher);
        $modelClass = 'App\\Models\\' . $folder . '\\' . ucfirst($model);

        if (!class_exists($modelClass)) {
            abort(404);
        }

        //$modelClass = App::getNamespace() . $model;
        //$modelClass = "App\\Models\\" .$model;
        $modelClass = $modelClass::where('code', $decipher)->first();

        // $breadcrumbs = [
        //     ['link' => '/', 'name'=>'Home'],
        //     ['name' => 'Documents'],
        //     ['name' => $folder],
        //     ['name' => $modelClass->organization->name],
        //     ['name' => $model . ' Entry for ' . $model . ' #' . $modelClass->code],
        // ];
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Documents'],
            ['link'=> route(userSide() . '.' . underscoreToDash(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()) . '.index'), 'name'=> snakeToWords(singularize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))],
            ['link' => route(userSide() . '.' . underscoreToDash(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()) . '.show', vaultin($modelClass->code)), 'name' => snakeToWords(singularize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))
            . ' Entry for ' . snakeToWords(singularize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))
            . ' #' . $modelClass->code, ],
            ['name'=> 'Media Upload'],
        ];

        return view('core.uploader', compact('breadcrumbs', 'modelClass', 'folder'));
    }

    public function multipleStore(Request $request, $folder, $model, $cipher)
    {
        $request->validate([
            'attachment' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
        ]);
        $decipher = vaultout($cipher);
        $modelClass = 'App\\Models\\' . $folder . '\\' . ucfirst($model);

        if (!class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code', $decipher)->first();

        if ($request->hasFile('attachment')) {
            $uuid = Str::uuid();
            $file = $request->file('attachment');
            $extension = $file->getClientOriginalExtension();
            // Check if the file is an image
            if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                try {
                    $imageSize = getimagesize($file->path());
                } catch (\Exception $e) {
                    // Error occurred while checking image size
                    Storage::delete($file->path());

                    return response()->json(['error' => 'Invalid image file.'], 400);
                }
            }

            $filename = str_replace(' ', '_', $uuid) . '.' . $file->getClientOriginalExtension();

            // $path = '/' . auser()->id . '/' . date('Y') . '/' . date('Y.m') . '/' . $filename;
            // $request->attachment->storeAs($model.'/', $path);
            $path = $filename;
            $path = $file->storeAs($model . '/' . $modelClass->code, $path);

            $media = new MediaFile([
                'name' => $request->name,
                'uuid' => $uuid,
                'attachment' => $path,
                'remarks' => $request->remarks ?? '',
                'type' => 'sf',
                // 'creator_id' => auser()->id,
            ]);

            $modelClass->attachments()->save($media);

            $pathToFile = storage_path('app/' . $path);
            Compressor::compress($pathToFile, $pathToFile);

            return response()->json(['status'=>'success']);
        } else {
            return response()->json(['status'=>'error']);
        }
    }

    public function retrieve($uuid)
    {
        $file = MediaFile::whereUuid($uuid)->firstOrFail();
        if ($file->attachment != null) {
            $pathToFile = storage_path('app/' . $file->attachment);
            $extension = pathinfo($pathToFile, PATHINFO_EXTENSION);
            if ($extension === 'pdf') {
                return response()->file($pathToFile, [
                    'Content-Type' => 'application/pdf',
                ]);
            } else {
                return response()->file($pathToFile, [
                    'Content-Type' => 'image/' . $extension,
                ]);
            }
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function retrieveImg($uuid)
    {
        $file = MediaFile::whereUuid($uuid)->firstOrFail();
        if ($file->attachment != null) {
            $pathToFile = storage_path('app/' . $file->attachment);
            // return response()->file($pathToFile);
            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    private function isImageValid($path)
    {
        try {
            // Open the image using Intervention Image
            $image = Image::make($path);

            // Perform an operation to check image integrity
            // For example, accessing width and height to trigger any potential errors
            $width = $image->width();
            $height = $image->height();

            // If the code execution reaches here without any exception, the image is valid
            return true;
        } catch (\Exception $e) {
            // An exception occurred, indicating the image is corrupted or invalid
            return false;
        }
    }
}
