<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\UploadFileRequest;
use App\Models\MediaFile;
use App\Models\Inflows\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request, $folder, $model, $cipher)
    {
        $decipher = decrypt($cipher);
        $modelClass = 'App\\Models\\'.$folder.'\\'.ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code', $decipher)->first();

        if ($request->has('breadcrumbs')) {
            $past_breadcrumbs = json_decode($request->get('breadcrumbs'), true);
            $breadcrumbs = array_merge($past_breadcrumbs, [
                ['name' => 'Media Upload'],
            ]);
        } else {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route(userside().'.'.underscoreToDash(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()).'.index'), 'name' => snakeToWords(singularize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))],
                ['link' => route(userside().'.'.underscoreToDash(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()).'.show', encrypt($modelClass->code)), 'name' => snakeToWords(singularize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))
                .' Entry for '.snakeToWords(singularize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))
                .' #'.$modelClass->code, ],
                ['name' => 'Media Upload'],
            ];

        }

        return view('core.uploader', compact('breadcrumbs', 'modelClass', 'folder'));
    }

    public function emailRecord($folder, $model, $cipher)
    {
        $decipher = decrypt($cipher);
        $modelClass = 'App\\Models\\'.$folder.'\\'.ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code', $decipher)->first();
        $moduleTitleSingular = snakeToWords(singularize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()));
        $moduleTitlePlural = snakeToWords(pluralize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()));

        if ($moduleTitleSingular == 'Service Invoice') {
            $moduleTitleSingular = 'Service Billing';
            $moduleTitlePlural = 'Service Billings';
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route(userside().'.'.underscoreToDash(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()).'.index'), 'name' => $moduleTitlePlural],
            ['link' => route(userside().'.'.underscoreToDash(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()).'.show', encrypt($modelClass->code)), 'name' => $moduleTitleSingular.' Entry for '.$moduleTitleSingular.' #'.$modelClass->code],
            ['name' => 'Email Upload'],
        ];

        return view('core.email-uploader', compact('breadcrumbs', 'modelClass', 'folder'));
    }

    public function multipleEmailStore(Request $request, $folder, $model, $cipher)
    {
        $organization = auser()->organization;
        $request->validate([
            'attachment' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
        ]);
        $decipher = decrypt($cipher);
        $modelClass = 'App\\Models\\'.$folder.'\\'.ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code', $decipher)->first();

        if ($request->hasFile('attachment')) {
            $uuid = Str::uuid();
            $file = $request->file('attachment');
            $extension = $file->getClientOriginalExtension();
            if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                try {
                    $imageSize = getimagesize($file->path());
                } catch (\Exception $e) {
                    Storage::delete($file->path());

                    return response()->json(['error' => 'Invalid image file.'], 400);
                }
            }

            $basicName = filePrefix($request->name).$file->getClientOriginalExtension();
            $cleanFilename = Str::slug($basicName);
            $directoryPath = obfuscate($organization->code).'/'.pascalToKebab($model).'/'.obfuscate($modelClass->code);
            $path = $directoryPath.'/'.$cleanFilename;
            storeSftpFile($path, $file);

            $media = new MediaFile([
                'name' => $request->name,
                'uuid' => $uuid,
                'attachment' => $path,
                'remarks' => $request->remarks ?? '',
                'type' => 'ef',
                'creator_id' => auser()->id,
            ]);

            $modelClass->attachments()->save($media);

            tracelog($modelClass, 'uploaded with supporting files');

            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function multipleStore(Request $request, $folder, $model, $cipher)
    {
        $organization = auser()->organization;
        $request->validate([
            'attachment' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
        ]);
        $decipher = decrypt($cipher);
        $modelClass = 'App\\Models\\'.$folder.'\\'.ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code', $decipher)->first();

        if ($request->hasFile('attachment')) {
            $uuid = Str::uuid();
            $file = $request->file('attachment');
            $extension = $file->getClientOriginalExtension();
            if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                try {
                    $imageSize = getimagesize($file->path());
                } catch (\Exception $e) {
                    Storage::delete($file->path());

                    return response()->json(['error' => 'Invalid image file.'], 400);
                }
            }

            $originalFilename = $request->name;
            $obfuscateFilename = obfuscate($originalFilename);
            $cleanFilename = Str::slug($originalFilename);
            $combinedName = $cleanFilename . '_' . $obfuscateFilename;
            $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
            $directoryPath = obfuscate($organization->code).'/'.pascalToKebab($model).'/'.obfuscate($modelClass->code);
            $path = $directoryPath.'/'.$basicName;
            storeSftpFile($path, $file);

            $media = new MediaFile([
                'name' => $request->name,
                'uuid' => $uuid,
                'attachment' => $path,
                'remarks' => $request->remarks ?? '',
                'type' => 'sf',
                'creator_id' => auser()->id,
            ]);

            $modelClass->attachments()->save($media);

            tracelog($modelClass, 'uploaded with supporting files');

            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function attachLinks(Request $request, $folder, $model, $cipher)
    {
        $request->validate([
            'links' => ['required', 'array', 'min:1'],
            'links.*.name' => ['required', 'string', 'max:255'],
            'links.*.link' => ['required', 'url', 'active_url'],
        ], [
            'links.*.link.url' => 'Please enter a valid URL for the document link, for example https://example.com.',
            'links.*.link.active_url' => 'Please enter an active document link URL that can be reached from the internet.',
        ]);

        $decipher = decrypt($cipher);
        $modelClass = 'App\\Models\\'.$folder.'\\'.ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelEntry = $modelClass::where('code', $decipher)->firstOrFail();

        foreach ($request->input('links', []) as $linkData) {
            $name = trim($linkData['name'] ?? '');
            $link = trim($linkData['link'] ?? '');

            if ($name === '' || $link === '') {
                continue;
            }

            $modelEntry->attachments()->create([
                'name' => $name,
                'uuid' => Str::uuid(),
                'document_link' => $link,
                'remarks' => 'link',
                'type' => 'sf',
                'creator_id' => auser()->id,
            ]);
        }

        tracelog($modelEntry, 'attached document links');

        return redirect()->back()
            ->withSuccess('Document link(s) attached successfully.');
    }

    public function replacewt(Request $request, $uuid)
    {
        $request->validate([
            'replacementFile' => 'required|file|max:10240|mimes:pdf,png,jpg',
        ]);
        $media = MediaFile::where('uuid', $uuid)
            ->lockForUpdate()->first();
        if ($media && $media->remarks == 'wt_doc') {
            deleteSftpFile($media->attachment);
            if (request()->hasFile('replacementFile')) {
                $file = request()->file('replacementFile');
                $last_slash_position = strrpos($media->attachment, '/');
                if ($last_slash_position !== false) {
                    $result_string = substr($media->attachment, 0, $last_slash_position);
                    $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $obfuscateFilename = obfuscate($originalFilename);
                    $combinedName = $originalFilename . '_' . $obfuscateFilename;
                    $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                    $path = $result_string.'/'.$basicName;
                    storeSftpFile($path, $file);

                    $media->attachment = $path;
                    $media->name = $originalFilename;
                    $media->save();

                    return redirect()->back()
                        ->withSuccess('Bank/Wire transfer file has been reuploaded.');
                } else {
                    return redirect()->back()
                        ->withDanger('Invalid media path.');
                }
            }
        } else {
            return redirect()->back()
                ->withDanger('No Media to be updated.');
        }
    }

    public function rename(Request $request, $uuid)
    {
        $request->validate([
            'rename' => 'required|string',
        ]);
        $media = MediaFile::where('uuid', $uuid)->first();
        $media->name = $request->rename;
        $media->save();

        $this->renameTheFile($uuid);

        return redirect()->back()
            ->withSuccess('Media File has been renamed.');
    }

    public function replace(UploadFileRequest $request, $uuid)
    {
        if (request()->get('type') == 'replace-file') {
            $this->reupload($uuid);
            $module = singularize(ucwords(kebabToWords(request()->modelClass)));

            return redirect()->back()
                ->withSuccess("$module file has been reuploaded.");
        }
        else if (request()->get('type') == 'replace-link') {
            $this->changeLink($uuid);
            $module = singularize(ucwords(kebabToWords(request()->modelClass)));

            return redirect()->back()
                ->withSuccess("$module reference link has been updated.");
        }
        else {
            return redirect()->back()
                ->withWarning("Invalid. Unknown replace type");
        }

    }

    protected function changeLink($uuid)
    {
        $organization = auser()->organization;
        $decipher = decrypt(request()->modelCode);
        $obfusedEntryCode = obfuscate($decipher);
        $modelClass = 'App\\Models\\'.request()->modelFolder.'\\'.ucfirst(request()->modelClass);
        $modelName = Str::kebab(Str::plural(request()->modelClass));

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelEntry = $modelClass::where('code', $decipher)->first();
        $media = MediaFile::where('uuid', $uuid)->firstOrFail();

        if ($media) {
            if (request()->filled('entity_link_name')) {
                $media->name = trim(request()->get('entity_link_name'));
            }

            if (request()->filled('entity_document_link')) {
                $media->document_link = request()->get('entity_document_link');
            }

            if (request()->filled('entity_link_name') || request()->filled('entity_document_link')) {
                $media->saveQuietly();
                tracelog($modelEntry, 'updated alternative doc reference link');
            }
        }
    }

    protected function reupload($uuid)
    {
        $organization = auser()->organization;
        $decipher = decrypt(request()->modelCode);
        $obfusedEntryCode = obfuscate($decipher);
        $modelClass = 'App\\Models\\'.request()->modelFolder.'\\'.ucfirst(request()->modelClass);
        $modelName = Str::kebab(Str::plural(request()->modelClass));

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelEntry = $modelClass::where('code', $decipher)->first();
        $media = MediaFile::where('uuid', $uuid)->firstOrFail();

        if ($media) {
            $ftype = $media->type == 'ff' ? 'ff' : 'sf';
            if (sftpFileExists($media->attachment)) {
                deleteSftpFile($media->attachment);
            }
            // $media->delete();
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($originalFilename);
                $obfuscateFilename = obfuscate($modelEntry->code);
                $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();

                $parentFolder =  isset($modelEntry->parent_folder) ? $modelEntry->parent_folder : '';
                $categoryFolder = isset($modelEntry->category_folder) ? $modelEntry->category_folder : $modelName;

                $folderStructure = obfuscate($organization->code) . "/{$parentFolder}{$categoryFolder}/{$obfusedEntryCode}/{$ftype}";
                // Structure: Organization code / Current Model Folder / Current Code / Type / Filename
                $filename = $folderStructure."/".$basicName;


                $path = $filename;
                storeSftpFile($path, $file);

                $media->name = $originalFilename;
                $media->attachment = $path;
                $media->saveQuietly();

                tracelog($modelEntry, 'reuploaded file');
            }
        }
    }

    public function destroy(Request $request, $id)
    {
        $media = MediaFile::findOrFail(decrypt($id));
        if ($media->attachment != null) {
            deleteSftpFile($media->attachment);
        }

        $media->delete();

        return redirect()->back()
            ->withSuccess('Media file deleted successfully!');
    }

    public function destroyFile(Request $request, string $modelType, string $model_id, $uuid)
    {
        $media = MediaFile::where('uuid', decrypt($uuid))
            ->lockForUpdate()->firstOrFail();

        $modelMap = $this->modelMap();

        abort_unless(array_key_exists($modelType, $modelMap), 404);

        $modelClass = $modelMap[$modelType];
        $model = $modelClass::findOrFail(decrypt($model_id));
        $current_status = $model->latestStatus->name;
        if (
                in_array(
                    $current_status,
                    [
                        'Received'
                        // add more status
                    ]
                )
            ) {
            $model->revertStatus();
        }

        deleteSftpFile($media->attachment);
        $media->delete();

        return redirect()->back()
            ->withSuccess('Media file deleted successfully!');
    }

    public function destroyCwt(Request $request, $invoice, $id)
    {
        // $media = MediaFile::findOrFail(decrypt($id));
        $media = MediaFile::where('uuid', decrypt($id))
            ->lockForUpdate()->firstOrFail();
        $invoice = Invoice::findOrFail(decrypt($invoice));
        $current_status = $invoice->currentStatus()->name;
        if($current_status == 'Tax certificate on-hand') {
            $status = $invoice->currentStatus();
            $status->delete();
            tracelog($invoice, 'reverse to tax certificate receivable');
        }

        deleteSftpFile($media->attachment);
        $media->delete();

        return redirect()->back()
            ->withSuccess('Media file deleted successfully!');
    }

    public function retrieve($uuid)
    {
        $file = MediaFile::where('uuid',$uuid)->firstOrFail();

        if ($file->attachment != null && sftpFileExists($file->attachment)) {
            $pathToFile = getSftpFile($file);

            return redirect()->away($pathToFile);
        } else {
            $pathToFile = public_path().'/doi/assets/branding/maxima-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function retrieveImg($uuid)
    {
        $file = MediaFile::whereUuid($uuid)->firstOrFail();
        if ($file->attachment != null) {
            $pathToFile = getSftpFile($file);

            return redirect()->away($pathToFile);
        } else {
            $pathToFile = public_path().'/doi/assets/branding/maxima-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    protected function renameTheFile ($uuid)
    {
        $file = MediaFile::whereUuid($uuid)->firstOrFail();

        if ($file->attachment != null && sftpFileExists($file->attachment)) {
            $currentPath = $file->attachment;

            // Generate the new file name (keeping the same folder structure)
            $newFileName = request()->rename; // Change this as needed
            $obfuscateFilename = obfuscate($file->id);
            $combinedName = $newFileName . '_' . $obfuscateFilename;
            $extension = pathinfo($file->attachment, PATHINFO_EXTENSION);
            $newPath = dirname($currentPath) . '/' . $combinedName . '.' . $extension;

            Storage::disk('sftp')->move($currentPath, $newPath);

            $file->attachment = $newPath;
            $file->save();
        }
    }

    protected function modelMap(): array
    {
        $modelMap = [
            // Inflow
            'OtherInflow' => \App\Models\Inflows\OtherInflow::class,
            'user' => \App\Models\User::class,
            // Outflow
            'BudgetAllocation' => \App\Models\Outflows\BudgetAllocation::class,
        ];

        return $modelMap;
    }
}
