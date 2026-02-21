<?php

namespace App\Livewire\Outflows\ProjectCashAdvance;

use App\Models\MediaFile;
use App\Models\Project;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\StatusFlag;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class LiquidationBreakdownInput extends Component
{

    use WithFileUploads;

    public ProjectCashAdvance $projectCashAdvance;
    public $total_actual = 0;
    public $total_budget = 0;
    public $budget_amount_from_entry = 0;
    public $total_variance = 0;
    public $itemArray = [];

    protected function stripCommaFormattedAmounts($index)
    {
        if (isset($this->itemArray[$index]['lq_budget_amt'])) {
            $this->itemArray[$index]['lq_budget_amt'] = floatval(
                str_replace(',', '', $this->itemArray[$index]['lq_budget_amt'])
            );
        }

        if (isset($this->itemArray[$index]['lq_actual_amt'])) {
            $this->itemArray[$index]['lq_actual_amt'] = floatval(
                str_replace(',', '', $this->itemArray[$index]['lq_actual_amt'])
            );
        }
    }

    protected function customRules($index): array
    {
        $rules = [
            "itemArray.$index.lq_budget_item" => 'required|string|max:255',
            "itemArray.$index.lq_purpose" => 'required|string|max:255',
            "itemArray.$index.lq_date" => 'required|date',
            "itemArray.$index.lq_budget_amt" => [
                'required',
                'numeric',
                'min:1',
                'max:999999999999999.99',
                function ($attribute, $value, $fail) use ($index) {
                    $total = 0;

                    foreach ($this->itemArray as $i => $item) {
                        // Include the current value being validated
                        $amount = $i == $index ? $value : floatval(str_replace(',', '', $item['lq_budget_amt'] ?? 0));
                        $total += $amount;
                    }

                    if ($total > $this->budget_amount_from_entry) {
                        $fail("Invalid. Total Budget amount must not exceed: " . format2Dec($this->budget_amount_from_entry));
                    }
                }
            ],
            "itemArray.$index.lq_actual_amt" => 'required|numeric|min:1|max:999999999999999.99',
            "itemArray.$index.lq_supplier" => 'required|string|max:255',
            "itemArray.$index.lq_ref" => 'required|string|max:255',
            "itemArray.$index.lq_project_id" => 'required|exists:projects,id',
            "itemArray.$index.lq_vat_category" => 'required|in:domestic_purchase_of_goods,domestic_purchase_of_services,purchases_not_qualified_for_input_vat,non_deductible',
            "itemArray.$index.lq_deductibility" => 'required|in:deductible,non_deductible',
            // "itemArray.$index.lq_attachment" => "nullable|required_if:itemArray.$index.lq_mode,create|file|mimes:docx,doc,txt,jpg,jpeg,png,pdf|max:10240",
            "itemArray.$index.lq_attachment" => [
                'nullable',
                // "required_if:itemArray.$index.lq_mode,create",
                "required_without:itemArray.$index.lq_document_link",
                'file',
                'mimes:docx,doc,txt,jpg,jpeg,png,pdf',
                'max:10240',
            ],
            "itemArray.$index.lq_document_link" => [
                'nullable',
                "required_without:itemArray.$index.lq_attachment",
                'url',
            ],
        ];

        return $rules;
    }

    protected function customValidationMessage($index): array
    {
        $messages = [
            "itemArray.*.lq_budget_item.required" => "The budget item is required.",
            "itemArray.*.lq_budget_item.max" => "The budget item must not exceed 255 characters.",

            "itemArray.*.lq_purpose.required" => "The purpose is required.",
            "itemArray.*.lq_purpose.max" => "The purpose must not exceed 255 characters.",

            "itemArray.*.lq_date.required" => "The date is required.",
            "itemArray.*.lq_date.date" => "The date must be a valid date format.",

            "itemArray.*.lq_budget_amt.required" => "The budget amount is required.",
            "itemArray.*.lq_budget_amt.numeric" => "The budget amount must be a number.",
            "itemArray.*.lq_budget_amt.min" => "The budget amount must be at least 1.",
            "itemArray.*.lq_budget_amt.max" => "The budget amount may not be greater than 999,999,999,999,999.99.",

            "itemArray.*.lq_actual_amt.required" => "The actual amount is required.",
            "itemArray.*.lq_actual_amt.numeric" => "The actual amount must be a number.",
            "itemArray.*.lq_actual_amt.min" => "The actual amount must be at least 1.",
            "itemArray.*.lq_actual_amt.max" => "The actual amount may not be greater than 999,999,999,999,999.99.",

            "itemArray.*.lq_supplier.required" => "The supplier is required.",
            "itemArray.*.lq_supplier.max" => "The supplier must not exceed 255 characters.",

            "itemArray.*.lq_ref.required" => "The reference number is required.",
            "itemArray.*.lq_ref.max" => "The reference number must not exceed 255 characters.",

            "itemArray.*.lq_project_id.required" => "Project is required.",
            "itemArray.*.lq_project_id.exists" => "Project doesn't exist.",

            "itemArray.*.lq_vat_category.required" => "The VAT category is required.",
            "itemArray.*.lq_vat_category.in" => "The selected VAT category is invalid.",

            "itemArray.*.lq_deductibility.required" => "The deductibility option is required.",
            "itemArray.*.lq_deductibility.in" => "The selected deductibility option is invalid.",

            "itemArray.*.lq_attachment.required_if" => "An attachment is required.",
            'itemArray.*.lq_attachment.required_without' => 'Please enter a document link or upload a file.',
            "itemArray.*.lq_attachment.file" => "The attachment must be a valid file.",
            "itemArray.*.lq_attachment.mimes" => "The attachment must be a file of type: docx, doc, txt, jpg, jpeg, png, or pdf.",
            "itemArray.*.lq_attachment.max" => "The attachment must not be greater than 10MB.",

            'itemArray.*.lq_document_link.required_without' => 'Please enter a document link or upload a file.',
            'itemArray.*.lq_document_link.url' => 'The document link must be a valid URL (e.g., https://example.com).',
        ];
        return $messages;
    }

    public function mount(ProjectCashAdvance $projectCashAdvance, $budget_amount_from_entry)
    {
        $this->projectCashAdvance = $projectCashAdvance;
        $this->budget_amount_from_entry = $budget_amount_from_entry;
        // $this->total_actual = $total_actual;

        if ($this->projectCashAdvance->liquidations->count() > 0) {
            $liquidations = $this->projectCashAdvance->liquidations;
            foreach ($liquidations as $liquidation) {
                $this->itemArray[] = [
                    'lq_id' => $liquidation->id,
                    'lq_code' => $liquidation->code,
                    'lq_budget_item' => $liquidation->budget_item,
                    'lq_purpose' => $liquidation->purpose,
                    'lq_date' => $liquidation->date,
                    'lq_budget_amt' => decimy($liquidation->budget_amt),
                    'lq_actual_amt' => decimy($liquidation->actual_amt),
                    'lq_supplier' => $liquidation->supplier,
                    'lq_ref' => $liquidation->ref_no,
                    'lq_project_id' => $liquidation->project_id,
                    'lq_vat_category' => $liquidation->vat_category,
                    'lq_deductibility' => $liquidation->deductibility,
                    'lq_attachment_collections' => $liquidation->attachments,
                    'lq_attachment' => null,
                    'lq_document_link' => $liquidation->document_link,
                    'lq_mode' => 'saved'
                ];
            }
            $this->calculateTotals();
        } else if ($this->projectCashAdvance->projectBudgetItems->count() > 0) {
            $budget_items = $this->projectCashAdvance->projectBudgetItems;
            foreach ($budget_items as $item) {
                $this->itemArray[] = [
                    'lq_id' => null,
                    'lq_code' => null,
                    'lq_budget_item' => $item->budget_item,
                    'lq_purpose' => $item->purpose,
                    'lq_date' => $item->date,
                    'lq_budget_amt' => decimy($item->budget_amt),
                    'lq_actual_amt' => null,
                    'lq_supplier' => null,
                    'lq_ref' => null,
                    'lq_project_id' => $this->projectCashAdvance->project_id,
                    'lq_vat_category' => '',
                    'lq_deductibility' => '',
                    'lq_attachment_collections' => null,
                    'lq_attachment' => null,
                    'lq_document_link' => null,
                    'lq_mode' => 'create'
                ];
            }
            $this->calculateTotals();
        }
        else {
            $this->addRowDefault();
        }
    }

    public function addrowDefault()
    {
        // $this->resetValidation();
        $this->itemArray[] = [
            'lq_id' => null,
            'lq_code' => null,
            'lq_budget_item' => null,
            'lq_purpose' => null,
            'lq_date' => null,
            'lq_budget_amt' => null,
            'lq_actual_amt' => null,
            'lq_supplier' => null,
            'lq_ref' => null,
            'lq_project_id' => $this->projectCashAdvance->project_id,
            'lq_vat_category' => '',
            'lq_deductibility' => '',
            'lq_attachment_collections' => null,
            'lq_attachment' => null,
            'lq_document_link' => null,
            'lq_mode' => 'create',
        ];

        $count_index = array_key_last($this->itemArray); 

        $this->dispatch('populate_project', [
            'item_index' => $count_index,
            'project_id' => $this->projectCashAdvance->project_id
        ]);
    }

    protected function calculateTotals()
    {
        $total_budget = 0;
        $total_actual = 0;
        
        foreach ($this->itemArray as $key => $item) {
            $lq_budget_amt = floatval(
                str_replace(',', '', $item['lq_budget_amt'])
            );
            
            $total_budget += $lq_budget_amt;

            $lq_actual_amt = floatval(
                str_replace(',', '', $item['lq_actual_amt'])
            );
            
            $total_actual += $lq_actual_amt;
        }

        $variance = abs($total_actual - $total_budget);

        $this->total_budget = $total_budget;
        $this->total_actual = $total_actual;
        $this->total_variance = $variance;
    }

    #[On('remove-item')] 
    public function removeItem($index)
    {
        // $this->resetValidation();
        $item = $this->itemArray[$index];
        if ($item['lq_mode'] == 'create') {
            unset($this->itemArray[$index]);
            $this->itemArray = array_values($this->itemArray);
        }
        else {
            $this->destroyLiquidation($item);
            session()->flash('info', "Liquidation item #{$item['lq_budget_item']} deleted!");

            unset($this->itemArray[$index]);
            $this->itemArray = array_values($this->itemArray);

        }
        $this->calculateTotals();
        $this->dispatch('populate_project', [
            'item_index' => $index,
            // 'project_id' => $this->itemArray[$index]['lq_project_id']
        ]);
    }

    public function updatedItemArray()
    {
        $this->calculateTotals();
    }

    public function toggleEdit($index)
    {
        if ($this->itemArray[$index]['lq_mode'] == 'saved') {
            $this->itemArray[$index]['lq_mode'] = 'edit';
            $this->dispatch('populate_project', [
                'item_index' => $index,
                'project_id' => $this->itemArray[$index]['lq_project_id']
            ]);
        }
    }

    #[On('setProject')]
    public function setProject($item_index, $value)
    {
        $this->itemArray[$item_index]['lq_project_id'] = $value;
    }

    public function storeItem($index)
    {
        $this->stripCommaFormattedAmounts($index);

        $rules = $this->customRules($index);
        $messages = $this->customValidationMessage($index);
        
        $this->validate($rules, $messages);
        // $this->validate();

        $item = $this->itemArray[$index];

        $liquidation = $this->storeLiquidation($item);
        
        $this->itemArray[$index] = [
            'lq_id' => $liquidation->id,
            'lq_code' => $liquidation->code,
            'lq_budget_item' => $liquidation->budget_item,
            'lq_purpose' => $liquidation->purpose,
            'lq_date' => $liquidation->date,
            'lq_budget_amt' => decimy($liquidation->budget_amt),
            'lq_actual_amt' => decimy($liquidation->actual_amt),
            'lq_supplier' => $liquidation->supplier,
            'lq_ref' => $liquidation->ref_no,
            'lq_project_id' => $liquidation->project_id,
            'lq_vat_category' => $liquidation->vat_category,
            'lq_deductibility' => $liquidation->deductibility,
            'lq_attachment_collections' => $liquidation->attachments,
            'lq_attachment' => null,
            'lq_document_link' => $liquidation->document_link,
            'lq_mode' => 'saved',
        ];
        if ($this->projectCashAdvance->liquidations->count() >= 1) {
            $status = new StatusFlag([
                'name' => 'post-liquidated',
                'date' => date('Y-m-d H:i:s'),
                'remarks' => "Project cash advance post liquidated",
            ]);
            $this->projectCashAdvance->statusFlags()->save($status);
            tracelog($this->projectCashAdvance, 'set to post liquidations');
            // session()->flash('info', "#{$this->projectCashAdvance->code} has been saved as Post Liquidation!");
        }

        $this->calculateTotals();
        $this->dispatch('disable_project_select', [
            'item_index' => $index,
        ]);
        session()->flash('info', "Liquidation item #{$item['lq_budget_item']} saved!");
    }
    
    public function updateItem($index)
    {
        $this->stripCommaFormattedAmounts($index);
        $rules = $this->customRules($index);
        $messages = $this->customValidationMessage($index);
        
        $this->validate($rules, $messages);

        $item = $this->itemArray[$index];

        $liquidation = $this->updateLiquidation($item);

        $this->itemArray[$index] = [
            'lq_id' => $liquidation->id,
            'lq_code' => $liquidation->code,
            'lq_budget_item' => $liquidation->budget_item,
            'lq_purpose' => $liquidation->purpose,
            'lq_date' => $liquidation->date,
            'lq_budget_amt' => decimy($liquidation->budget_amt),
            'lq_actual_amt' => decimy($liquidation->actual_amt),
            'lq_supplier' => $liquidation->supplier,
            'lq_ref' => $liquidation->ref_no,
            'lq_project_id' => $liquidation->project_id,
            'lq_vat_category' => $liquidation->vat_category,
            'lq_deductibility' => $liquidation->deductibility,
            'lq_attachment_collections' => $liquidation->attachments,
            'lq_attachment' => null,
            'lq_document_link' => $liquidation->document_link,
            'lq_mode' => 'saved',
        ];

        $this->calculateTotals();
        $this->dispatch('disable_project_select', [
            'item_index' => $index,
        ]);
        session()->flash('info', "Liquidation item #{$item['lq_budget_item']} saved!");
    }

    public function render()
    {
        $projects = Project::organizationWide()
            ->select(['id', 'code', 'name'])
            ->get()
            ->sortByDesc(function($project) {
                // Ensures the data ending with 00000 is first
                return Str::endsWith($project->code, '00000') ? 1 : 0;
            });;

        return view('livewire.outflows.project-cash-advance.liquidation-breakdown-input', [
            'projects' => $projects
        ]);
    }

    public function storeLiquidation($item): ProjectLiquidation
    {
        $liquidation = new ProjectLiquidation();
        $liquidation->project_cash_advance_id = $this->projectCashAdvance->id;
        $liquidation->organization_id = auser()->organization->id;

        $budget_amt = $item['lq_budget_amt'];
        $actual_amt = $item['lq_actual_amt'];

        $liquidation->budget_item = $item['lq_budget_item'];
        $liquidation->budget_amt = $budget_amt;
        $liquidation->purpose = $item['lq_purpose'];
        $liquidation->supplier = $item['lq_supplier'];
        $liquidation->date = $item['lq_date'];
        $liquidation->ref_no = $item['lq_ref'];
        $liquidation->project_id = $item['lq_project_id'];
        $liquidation->vat_category = $item['lq_vat_category'];
        $liquidation->deductibility = $item['lq_deductibility'];
        $liquidation->actual_amt = $actual_amt;

        if ($budget_amt > $actual_amt) {
            $liquidation->variance = 'under';
        } else {
            $liquidation->variance = 'over';
        }
        $liquidation->variance_value = floatval($budget_amt) - floatval($actual_amt);
        $liquidation->save();

        $uuid = Str::uuid();
        $obfusedEntryCode = obfuscate($this->projectCashAdvance->code);
        $originalFilename = null;
        $path = null;
        $basicName = null;
        if ($item['lq_attachment']) {
            foreach ($liquidation->attachments()->whereType('sf')->get() as $lqsf) {
                if ($lqsf->attachment != null) {
                    if ($lqsf && sftpFileExists($lqsf->attachment)) {
                        $lqsf->delete();
                        deleteSftpFile($lqsf->attachment);
                    }
                }
            }

            $file = $item['lq_attachment'];
            $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $cleanFilename = Str::slug($originalFilename);
            $obfuscateFilename = obfuscate($liquidation->code);
            $combinedName = $cleanFilename . '_' . $obfuscateFilename;
            $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
            
            // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
            $filename = obfuscate($this->projectCashAdvance->organization->code)."/project-cash-advances/$obfusedEntryCode/liquidations/".obfuscate($liquidation->code)."/sf";
            
            $path = $filename.'/'.$basicName;

            // $this->photo->storeAs(path: 'photos', name: 'avatar', options: 's3');
            $item['lq_attachment']->storePubliclyAs(path: $filename, name: $basicName, options: 'sftp');

        }

        $media = new MediaFile([
            'name' => $originalFilename ?? "$liquidation->code - Document",
            'uuid' => $uuid,
            'attachment' => $path,
            'document_link' => $item['lq_document_link'],
            'type' => 'sf',
            'creator_id' => auser()->id,
        ]);
        $liquidation->attachments()->save($media);

        return $liquidation;
    }

    public function updateLiquidation($item): ProjectLiquidation
    {
        $liquidation = ProjectLiquidation::find($item['lq_id']);

        $budget_amt = $item['lq_budget_amt'];
        $actual_amt = $item['lq_actual_amt'];

        $liquidation->budget_item = $item['lq_budget_item'];
        $liquidation->budget_amt = $budget_amt;
        $liquidation->purpose = $item['lq_purpose'];
        $liquidation->supplier = $item['lq_supplier'];
        $liquidation->date = $item['lq_date'];
        $liquidation->ref_no = $item['lq_ref'];
        $liquidation->project_id = $item['lq_project_id'];
        $liquidation->vat_category = $item['lq_vat_category'];
        $liquidation->deductibility = $item['lq_deductibility'];
        $liquidation->actual_amt = $actual_amt;

        if ($budget_amt > $actual_amt) {
            $liquidation->variance = 'under';
        } else {
            $liquidation->variance = 'over';
        }
        $liquidation->variance_value = floatval($budget_amt) - floatval($actual_amt);
        $liquidation->save();

        $uuid = Str::uuid();
        $obfusedEntryCode = obfuscate($this->projectCashAdvance->code);
        $originalFilename = null;
        $path = null;
        $basicName = null;


        $media = MediaFile::where('uuid', $liquidation->attachment_uuid)->first();
        if ($media) {
            if ($item['lq_attachment']) {
                foreach ($liquidation->attachments()->whereType('sf')->get() as $lqsf) {
                    if ($lqsf->attachment != null) {
                        if ($lqsf && sftpFileExists($lqsf->attachment)) {
                            deleteSftpFile($lqsf->attachment);
                        }
                    }
                }

                $file = $item['lq_attachment'];
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($originalFilename);
                $obfuscateFilename = obfuscate($liquidation->code);
                $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();

                // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
                $filename = obfuscate($this->projectCashAdvance->organization->code)."/project-cash-advances/$obfusedEntryCode/liquidations/".obfuscate($liquidation->code)."/sf";
                
                $path = $filename.'/'.$basicName;

                $item['lq_attachment']->storePubliclyAs(path: $filename, name: $basicName, options: 'sftp');
            }

            $media->name = $originalFilename ?? $media->name;
            $media->document_link = $item['lq_document_link'];
            // $media->attachment = $media->attachment != null ? $media->attachment : $path;
            $media->attachment = $path != null ? $path : $media->attachment;
            $media->saveQuietly();
            
        
        } else {
            if ($item['lq_attachment']) {
                foreach ($liquidation->attachments()->whereType('sf')->get() as $lqsf) {
                    if ($lqsf->attachment != null) {
                        if ($lqsf && sftpFileExists($lqsf->attachment)) {
                            deleteSftpFile($lqsf->attachment);
                        }
                    }
                }

                $file = $item['lq_attachment'];
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($originalFilename);
                $obfuscateFilename = obfuscate($liquidation->code);
                $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                
                // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
                $filename = obfuscate($this->projectCashAdvance->organization->code)."/project-cash-advances/$obfusedEntryCode/liquidations/".obfuscate($liquidation->code)."/sf";
                
                $path = $filename.'/'.$basicName;

                $item['lq_attachment']->storePubliclyAs(path: $filename, name: $basicName, options: 'sftp');

            }

            $media = new MediaFile([
                'name' => $originalFilename ?? "$liquidation->code - Document",
                'uuid' => $uuid,
                'attachment' => $path,
                'document_link' => $item['lq_document_link'],
                'type' => 'sf',
                'creator_id' => auser()->id,
            ]);
            $liquidation->attachments()->save($media);
        }

        return $liquidation;
    }

    public function destroyLiquidation($item)
    {
        $liquidation = ProjectLiquidation::find($item['lq_id']);
        foreach ($liquidation->attachments()->whereType('sf')->get() as $lqsf) {
            if ($lqsf->attachment != null) {
                if ($lqsf && sftpFileExists($lqsf->attachment)) {
                    $lqsf->delete();
                    deleteSftpFile($lqsf->attachment);
                }
            }
        }
        $liquidation->delete();
    }
}