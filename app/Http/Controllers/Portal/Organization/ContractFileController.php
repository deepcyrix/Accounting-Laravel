<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Masterlist\ContractFileStoreRequest;
use App\Http\Requests\Masterlist\ContractFileUpdateRequest;
use App\Models\ContractFile;
use App\Models\MediaFile;
use App\Models\Project;
use DB;
use Illuminate\Database\QueryException;
use Storage;
use Str;

class ContractFileController extends Controller
{
    public function store(ContractFileStoreRequest $request)
    {
        $organization = auser()->organization;
        DB::beginTransaction();
        try {
            $project = Project::where('code', vaultout($request->project_cipher))->first();
            $cf = ContractFile::create([
                'project_id' => $project->id,
                'type' => $request->doc_type,
                'contract_date' => $request->contract_date,
                'is_active' => $request->is_active,
                'remarks' => $request->remarks,
            ]);

            $uuid = Str::uuid();
            if (request()->hasFile('contract_file')) {
                $file = request()->file('contract_file');
                $filename = $organization->code . '/contract-files/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();

                // if($request->hasFile('profile_image')) {
                //     $filenamewithextension = $request->file('profile_image')->getClientOriginalName();
                //     $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);
                //     $extension = $request->file('profile_image')->getClientOriginalExtension();
                //     $filenametostore = $filename.'_'.uniqid().'.'.$extension;
                //     Storage::disk('ftp')->put($filenametostore, fopen($request->file('profile_image'), 'r+'));
                // }

                try {
                    Storage::disk('ftp')->put($filenametostore, fopen($file, 'r+'));
                    // Storage::disk('sftp')->put($filename, file_get_contents($file));
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $filename, // Modify this if needed
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);

                    $cf->attachments()->save($media);
                } catch (\Exception $e) {
                    return response()->json(['error' => $e->getMessage()], 500);
                }
            }

            // $uuid = Str::uuid();
            // if (request()->hasFile('contract_file')) {
            //     $cfff = $cf->attachments()->whereType('ff')->first();
            //     $file = request()->file('contract_file');
            //     $filename = $organization->code . '/contract-files/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            //     $path = $filename;
            //     $path = $file->storeAs('attachments', $path);

            //     $media = new MediaFile([
            //         'name' => $filename,
            //         'uuid' => $uuid,
            //         'attachment' => $path,
            //         'type' => 'ff',
            //         'creator_id' => auser()->id,
            //     ]);
            //     $cf->attachments()->save($media);
            // }

            DB::commit();

            return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withSuccess('Contract file added!');
        } catch (\Throwable $e) {
            DB::rollback();

            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger($e . 'Something went wrong. Please try again.');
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
        DB::beginTransaction();
        try {
            $cf = ContractFile::find($id);
            $cf->type = $request->doc_type;
            $cf->contract_date = $request->contract_date;
            $cf->is_active = $request->is_active;
            $cf->remarks = $request->remarks;
            $cf->save();

            $uuid = Str::uuid();
            if (request()->hasFile('contract_file')) {
                $cfff = $cf->attachments()->whereType('ff')->first();
                if ($cfff && Storage::disk('attachments')->exists($cfff->attachment)) {
                    Storage::disk('attachments')->delete($cfff->attachment);
                }

                $file = request()->file('contract_file');
                $filename = $organization->code . '/contract-files/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('attachments', $path);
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
                ->withDanger($e . 'Something went wrong. Please try again.');
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $contractFile = ContractFile::findOrFail($id);
            $projectCipher = vaultin($contractFile->project->code);
            $contractFile->attachments()->delete();
            $contractFile->delete();
            DB::commit();

            return redirect()
                ->route('portal.projects.show', $projectCipher)
                ->with('success', 'Contract File Deleted');
        } catch(QueryException $e) {
            DB::rollBack();

            return redirect()
                ->route('portal.projects.show', $projectCipher)
                ->withDanger($e . 'Something went wrong. Please try again.');
        }
    }
}
