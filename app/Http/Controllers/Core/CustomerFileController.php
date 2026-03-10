<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Masterlist\ContractUploadFormRequest;
use App\Models\Customer;
use App\Models\CustomerFile;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerFileController extends Controller
{
    public function store(ContractUploadFormRequest $request, $customer_code)
    {
        $organization = auser()->organization;
        DB::beginTransaction();
        try {

            $customer = Customer::where('code', decrypt($customer_code))
                ->lockForUpdate()->first();
            $cf = CustomerFile::create([
                'customer_id' => $customer->id,
                'name' => $request->name,
                'type' => $request->doc_type,
                'contract_date' => $request->contract_date,
                'is_active' => $request->is_active,
                'remarks' => $request->remarks,
                'organization_id' => $customer->organization_id,
            ]);

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($customer->code);
            $path = null;
            $basicName = null;
            if (request()->hasFile('contract_file')) {
                $file = request()->file('contract_file');
                
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($request->name);
                $obfuscateFilename = obfuscate($request->name);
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
                ->route('portal.customers.show', $customer_code)
                ->withSuccess('Contract file added!');
        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error("Error Creating Contract File {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('portal.customers.show', $customer_code)
                ->withDanger(
                    "Contract file could not be added. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
        }
    }

    public function update(ContractUploadFormRequest $request, $customer_code, $id)
    {
        $organization = auser()->organization;
        $customer = Customer::where('code', decrypt($customer_code))
                ->lockForUpdate()->first();
        DB::beginTransaction();

        try {

            $cf = CustomerFile::find($id);
            $cf->type = $request->doc_type;
            $cf->name = $request->name;
            $cf->contract_date = $request->contract_date;
            $cf->is_active = $request->is_active;
            $cf->remarks = $request->remarks;
            $cf->save();

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($customer->code);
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
                    $cleanFilename = Str::slug($request->name);
                    $obfuscateFilename = obfuscate($request->name);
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
                ->route('portal.customers.show', $customer_code)
                ->withSuccess('Contract file updated!');
        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error("Error Updating Contract File {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('portal.customers.show', $customer_code)
                ->withDanger(
                    "Contract file could not be updated. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
        }
    }

    public function edit($id)
    {
        $cf = CustomerFile::find($id);
        $document_link = $cf->document_link;
        $path = basename($cf->filepath());

        return response()->json([
            'cf' => $cf,
            'document_link' => $document_link,
            'path' => $path,
        ]);
    }

    public function destroy($customer_code, $id)
    {
        DB::beginTransaction();
        
        try {

            $contractFile = CustomerFile::findOrFail($id);
            // $projectCipher = encrypt($contractFile->project->code);
            $contractFile->attachments()->delete();
            $contractFile->delete();

            DB::commit();

            return redirect()
                ->route('portal.customers.show', $customer_code)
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
