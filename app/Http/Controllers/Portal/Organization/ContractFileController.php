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
            if (request()->hasFile('contract_file')) {
                $cfff = $cf->attachments()->whereType('ff')->first();
                $file = request()->file('contract_file');
                $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                $filename = obfuscate($organization->code)."/contract-files/$obfusedEntryCode/ff/".$basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $cf->attachments()->save($media);
            }
            DB::commit();

            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withSuccess('Contract file added!');
        } catch (\Throwable $e) {
            DB::rollback();

            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger($e.'Something went wrong. Please try again.');
        }
    }

    public function edit($id)
    {
        $cf = ContractFile::find($id);
        $path = basename($cf->filepath());

        return response()->json([
            'cf' => $cf,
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
            if (request()->hasFile('contract_file')) {
                $cfff = $cf->attachments()->whereType('ff')->first();
                if ($cfff && sftpFileExists($cfff->attachment)) {
                    deleteSftpFile($cfff->attachment);
                }

                $file = request()->file('contract_file');
                $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                $filename = obfuscate($organization->code)."/contract-files/$obfusedEntryCode/ff/".$basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $cf->attachments()->save($media);
            }
            DB::commit();

            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withSuccess('Contract file updated!');
        } catch (\Throwable $e) {
            DB::rollback();

            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger($e.'Something went wrong. Please try again.');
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
        } catch (QueryException $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withDanger($e.'Something went wrong. Please try again.');
        }
    }
}
