<?php

namespace App\Http\Controllers\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advances\RefundRequest;
use App\Models\MediaFile;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\ProjectCashAdvance;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BaseRefundController extends Controller
{
    //cash advance types: cash-advances, project-cash-advances
    protected $moduleClass; //CashReturn, Reimbursement

    protected $subModuleClass; //ProjectCashReturn, ProjectReimbursement

    protected $moduleRequestClass; //CashReturnStoreRequest, ReimbursementStoreRequest

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected function setModuleName($kbModulePlural)
    {
        $classPrefix = 'App\Models\Outflows\\';
        $requestClassPrefix = 'App\Http\Requests\Advances\\';
        $this->kbModulePlural = $kbModulePlural;
        $this->moduleClass = $classPrefix.kebabToPascal($this->kbModulePlural);
        $this->subModuleClass = $classPrefix.'Project'.kebabToSubModule($this->kbModulePlural);
        $this->moduleRequestClass = $requestClassPrefix.
            kebabToPascal($this->kbModulePlural).'StoreRequest';
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getCashAdvanceField($moduleType)
    {
        return ($moduleType == 'ca') ? 'cash_advance_id' : 'project_cash_advance_id';
    }

    private function getModuleType($moduleType)
    {
        return ($moduleType == 'ca') ? 'cash-advances' : 'project-cash-advances';
    }

    public function getAdvanceModuleEntry($moduleType, $moduleTypeId)
    {
        $advanceEntry = ($moduleType == 'ca') ?
            CashAdvance::whereCode($moduleTypeId)->firstOrFail() :
            ProjectCashAdvance::whereCode($moduleTypeId)->firstOrFail();

        return $advanceEntry;
    }

    public function getModuleEntry($moduleType, $code = null)
    {
        $model = ($moduleType == 'ca') ? $this->moduleClass : $this->subModuleClass;

        if ($code) {
            return $model::where('id', $code)->firstOrFail();
        }

        return new $model();
    }

    public function store(RefundRequest $request)
    {
        $moduleType = $request->type;
        $advanceEntry = $this->getAdvanceModuleEntry($moduleType, $request->cacode);
        $entry = $this->getModuleEntry($moduleType);
        $field = $this->getCashAdvanceField($moduleType);

        if ($advanceEntry) {
            $entry->$field = $advanceEntry->id;
            if ($this->kbModulePlural == 'cash-returns') {
                $entry->cash_returned = $request->cash_returned;
                $entry->received_by = $request->receiver;
                $entry->returned_date = $request->returned_date;
                $entry->variance = ($advanceEntry->variance_value > $entry->cash_returned) ?
                    'under' : 'over';
                $entry->variance_value = abs(floatval($advanceEntry->variance_value)) -
                    abs(floatval($request->cash_returned));
            } else {
                $entry->cash_reimbursed = $request->cash_reimbursed;
                $entry->reimbursed_by = $request->reimburser;
                $entry->reimbursed_date = $request->reimbursed_date;
                $entry->variance = ($advanceEntry->variance_value > $entry->cash_reimbursed) ?
                    'under' : 'over';
                $entry->variance_value = abs(floatval($advanceEntry->variance_value)) -
                    abs(floatval($request->cash_reimbursed));
            }

            $entry->organization_id = $advanceEntry->organization_id;
            $entry->save();

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($advanceEntry->code);
            $originalFilename = null;
            $path = null;
            $basicName = null;
            if ($request->has('attachment')) {
                if ($request->hasFile('attachment')) {
                    foreach ($entry->attachments()->whereType('sf')->get() as $lqsf) {
                        if ($lqsf && sftpFileExists($lqsf->attachment)) {
                            $lqsf->delete();
                            deleteSftpFile($lqsf->attachment);
                        }
                    }

                    $file = request()->file('attachment');
                    $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $cleanFilename = Str::slug($originalFilename);
                    $obfuscateFilename = obfuscate($entry->code);
                    $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                    $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                    
                    $parentFolder =  isset($entry->parent_folder) ? $entry->parent_folder : '';
                    // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
                    $filename = obfuscate($advanceEntry->organization->code)."/$parentFolder".""."$this->kbModulePlural/".obfuscate($entry->code)."/sf/$basicName";
                    
                    $path = $filename;
                    storeSftpFile($path, $file);

                }
            }

            $media = new MediaFile([
                'name' => $originalFilename ?? "$entry->code - Document",
                'uuid' => $uuid,
                'attachment' => $path,
                'document_link' => $request->document_link,
                'type' => 'sf',
                'creator_id' => auser()->id,
            ]);
            $entry->attachments()->save($media);

            // $advanceEntry->status = 'liquidated';
            $advanceEntry->save();
            tracelog($entry, 'added');
        }
        tracelog($advanceEntry, 'updated with cash return/reimbursement');

        return redirect()
            ->route(
                userside().'.'.$this->getModuleType($moduleType).'.show',
                encrypt($advanceEntry->code)
            )
            ->withSuccess("$this->ucModuleSingle entry saved!");
    }

    public function update(RefundRequest $request, $cipher)
    {
        $moduleType = $request->type;
        $decipher = decrypt($cipher);
        $advanceEntry = $this->getAdvanceModuleEntry($moduleType, $request->cacode);
        $entry = $this->getModuleEntry($moduleType, $decipher);
        $field = $this->getCashAdvanceField($moduleType);

        if ($advanceEntry) {
            $entry->$field = $advanceEntry->id;
            if ($this->kbModulePlural == 'cash-returns') {
                $entry->cash_returned = $request->cash_returned;
                $entry->received_by = $request->receiver;
                $entry->returned_date = $request->returned_date;
                $entry->variance = ($advanceEntry->variance_value > $entry->cash_returned) ?
                    'under' : 'over';
                $entry->variance_value = abs(floatval($advanceEntry->variance_value)) -
                    abs(floatval($request->cash_returned));
            } else {
                $entry->cash_reimbursed = $request->cash_reimbursed;
                $entry->reimbursed_by = $request->reimburser;
                $entry->reimbursed_date = $request->reimbursed_date;
                $entry->variance = ($advanceEntry->variance_value > $entry->cash_reimbursed) ?
                    'under' : 'over';
                $entry->variance_value = abs(floatval($advanceEntry->variance_value)) -
                    abs(floatval($request->cash_reimbursed));
            }

            // $entry->organization_id = $advanceEntry->organization_id;
            $entry->save();

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($advanceEntry->code);
            $originalFilename = null;
            $path = null;
            $basicName = null;

            $media = MediaFile::where('uuid', $entry->attachment_uuid)->first();
            if ($media) {
                if ($request->has('attachment')) {
                    if ($request->hasFile('attachment')) {
                        foreach ($entry->attachments()->whereType('sf')->get() as $lqsf) {
                            if ($lqsf && sftpFileExists($lqsf?->attachment)) {
                                deleteSftpFile($lqsf->attachment);
                            }
                        }

                        $file = request()->file('attachment');
                        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        $cleanFilename = Str::slug($originalFilename);
                        $obfuscateFilename = obfuscate($entry->code);
                        $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                        $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                        
                        $parentFolder =  isset($entry->parent_folder) ? $entry->parent_folder : '';
                        // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
                        $filename = obfuscate($advanceEntry->organization->code)."/$parentFolder".""."$this->kbModulePlural/".obfuscate($entry->code)."/sf/$basicName";
                        
                        
                        $path = $filename;
                        storeSftpFile($path, $file);
                    }
                }

                $media->name = $originalFilename ?? $media->name;
                $media->document_link = $request->document_link;
                // $media->attachment = $media->attachment != null ? $media->attachment : $path;
                $media->attachment = $path != null ? $path : $media->attachment;
                $media->saveQuietly();
            }
            

            // $advanceEntry->status = 'liquidated';
            $advanceEntry->save();
            tracelog($entry, 'updated');
        }
        tracelog($advanceEntry, 'updated with cash return/reimbursement');

        return redirect()
            ->route(
                userside().'.'.$this->getModuleType($moduleType).'.show',
                encrypt($advanceEntry->code)
            )
            ->withSuccess("$this->ucModuleSingle entry updated!");
    }
}
