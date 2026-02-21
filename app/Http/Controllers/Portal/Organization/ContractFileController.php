<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Masterlist\ContractFileStoreRequest;
use App\Http\Requests\Masterlist\ContractFileUpdateRequest;
use App\Models\ContractFile;
use App\Models\MediaFile;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

class ContractFileController extends Controller
{
    public function store(ContractFileStoreRequest $request)
    {
        $organization = auser()->organization;
        DB::beginTransaction();
        try {

            $project = Project::where('code', decrypt($request->project_cipher))
                ->lockForUpdate()->first();
            $cf = ContractFile::create([
                'project_id' => $project->id,
                'type' => $request->doc_type,
                'contract_date' => $request->contract_date,
                'is_active' => $request->is_active,
                'remarks' => $request->remarks,
                'organization_id' => $project->organization_id,
            ]);

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($project->code);
            $path = null;
            $basicName = null;
            if (request()->hasFile('contract_file')) {
                $file = request()->file('contract_file');
                
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($originalFilename);
                $obfuscateFilename = obfuscate($originalFilename);
                $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                
                // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
                $filename = obfuscate($organization->code)."/contract-files/$obfusedEntryCode/ff/".$basicName;
                
                $path = $filename;
                storeSftpFile($path, $file);

            }
            $media = new MediaFile([
                'name' => $basicName ?? "$cf->code - Document",
                'uuid' => $uuid,
                'attachment' => $path,
                'document_link' => $request->document_link,
                'type' => 'ff',
                'creator_id' => auser()->id,
            ]);
            $cf->attachments()->save($media);
            DB::commit();

            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withSuccess('Contract file added!');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Creating Contract File {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withDanger(
                "Contract file could not be added. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
    }
}

    public function edit($id)
    {
        $cf = ContractFile::find($id);
        $document_link = $cf->document_link;
        $path = basename($cf->filepath());

        return response()->json([
            'cf' => $cf,
            'document_link' => $document_link,
            'path' => $path,
        ]);
    }

    public function update(ContractFileUpdateRequest $request, $id)
    {
        $organization = auser()->organization;
        $project = Project::where('code', decrypt($request->project_cipher))->first();
        DB::beginTransaction();

        try {

            $cf = ContractFile::find($id);
            $cf->type = $request->doc_type;
            $cf->contract_date = $request->contract_date;
            $cf->is_active = $request->is_active;
            $cf->remarks = $request->remarks;
            $cf->save();

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($project->code);
            $originalFilename = null;
            $path = null;
            $basicName = null;

            $media = MediaFile::where('uuid', $cf->ff_uuid)->first();
            if ($media) {
                if (request()->hasFile('contract_file')) {
                    $cfff = $cf->attachments()->whereType('ff')->first();
                    if ($cfff && sftpFileExists($cfff->attachment)) {
                        deleteSftpFile($cfff->attachment);
                    }

                    $file = request()->file('contract_file');

                    $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $cleanFilename = Str::slug($originalFilename);
                    $obfuscateFilename = obfuscate($originalFilename);
                    $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                    $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                    
                    // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
                    $filename = obfuscate($organization->code)."/contract-files/$obfusedEntryCode/ff/".$basicName;

                    $path = $filename;
                    storeSftpFile($path, $file);
                }
            }

            $media->name = $originalFilename ?? $media->name;
            $media->document_link = $request->document_link;
            $media->attachment = $path != null ? $path : $media->attachment;
            $media->saveQuietly();

            DB::commit();

            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withSuccess('Contract file updated!');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Updating Contract File {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withDanger(
                "Contract file could not be updated. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
    }
}

    public function destroy($id)
    {
        DB::beginTransaction();
        
        try {

            $contractFile = ContractFile::findOrFail($id);
            $projectCipher = encrypt($contractFile->project->code);
            $contractFile->attachments()->delete();
            $contractFile->delete();

            DB::commit();

            return redirect()
                ->route('portal.projects.show', $projectCipher)
                ->withSuccess('Contract File Deleted');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Deleting Contract File {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()
            ->back()
            ->withDanger(
                "Contract file could not be deleted. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
         }   
    }
}