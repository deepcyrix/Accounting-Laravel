<?php

namespace App\Http\Controllers\Portal;

use App\Models\MediaFile;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Str;

class MediaController extends Controller
{
    public function index($folder,$model,$cipher)
    {
        $decipher = vaultout($cipher);
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => $model . ' Entry']
        ];
        $modelClass = 'App\\Models\\' . $folder .'\\'. ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        //$modelClass = App::getNamespace() . $model;
        //$modelClass = "App\\Models\\" .$model;
        $modelClass = $modelClass::where('code',$decipher)->first();


        return view('portal.upload', compact('breadcrumbs','modelClass','folder'));
    }

    public function multipleStore(Request $request,$folder,$model,$cipher)
    {
        $decipher = vaultout($cipher);
        $modelClass = 'App\\Models\\' . $folder .'\\'. ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code',$decipher)->first();

        if($request->hasFile('attachment')){
            $uuid = Str::uuid();
            $file = $request->file('attachment');
            $filename = str_replace(" ", "_", $uuid).'.'.$file->getClientOriginalExtension();

            $path = '/'.auser()->id.'/'.date('Y').'/'.date('Y.m').'/'.$filename;
            $request->attachment->storeAs('documents', $path);

            $media = new MediaFile([
                'name' => $request->name,
                'uuid' => $uuid,
                'attachment' => $path,
                'remarks' => $request->remarks, 
                'type' => 'sf'
            ]);

            $modelClass->mediaFiles()->save($media);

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
            return response()->file($pathToFile, [
                'Content-Type' => 'application/pdf',
            ]);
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
}
