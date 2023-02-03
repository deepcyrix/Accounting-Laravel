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
    public function index($folder,$model,$id)
    {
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
        $modelClass = $modelClass::find($id);


        return view('portal.upload', compact('breadcrumbs','modelClass','folder'));
    }

    public function multipleStore(Request $request,$folder,$model,$id)
    {
        $modelClass = 'App\\Models\\' . $folder .'\\'. ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::find($id);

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
}
