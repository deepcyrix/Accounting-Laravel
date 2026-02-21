<?php

namespace App\Livewire\Outflows\PaymentRequest;

use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequestItem;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class ItemUploadFile extends Component
{
    use WithFileUploads;
    public PaymentRequestItem $paymentRequestItem;
    public $mode = 'saved';
    public $attachment;
    public $document_link;
    public $saved_attachment;

    public function mount(PaymentRequestItem $paymentRequestItem)
    {
        $this->paymentRequestItem = $paymentRequestItem;

        if ($paymentRequestItem->attachments->count() > 0) {
            $this->saved_attachment = $paymentRequestItem->attachments->first();
        }
    }

    protected function rules()
    {
        $rules = [
            'attachment' => [
                'nullable',
                'required_without:document_link',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:10240' // 10 MB
            ],
            'document_link' => [
                'nullable',
                'required_without:attachment',
                'url',
            ],
        ];

        return $rules;
    }

    protected function messages()
    {
        $messages = [
            'attachment.required_without' => 'Please enter a document link or upload a file.',
            // 'attachment.required' => 'Expense file is required, when type of request is Invoice Payment or Reimbursement',
            'attachment.mimes' => 'The file must be a JPG, JPEG, PNG, PDF, DOC, or DOCX file.',
            "attachment.max" => "The file must not be greater than 10MB.",

            'document_link.required_without' => 'Please enter a document link or upload a file.',
            'document_link.url' => 'The document link must be a valid URL (e.g., https://example.com).',
        ];

        return $messages;
    }

    public function toggleEdit()
    {
        if ($this->mode == 'saved') {
            $this->mode = 'edit';
        }
    }

    public function storeFile()
    {
        $this->validate();

        $paymentRequestItem = $this->paymentRequestItem;

        $uuid = Str::uuid();
        $obfusedEntryCode = obfuscate($this->paymentRequestItem->paymentRequest->code);
        $originalFilename = null;
        $path = null;
        $basicName = null;
        if ($this->attachment) {
            foreach ($this->paymentRequestItem->attachments()->whereType('sf')->get() as $lqsf) {
                if ($lqsf && sftpFileExists($lqsf->attachment)) {
                    $lqsf->delete();
                    deleteSftpFile($lqsf->attachment);
                }
            }

            $file = $this->attachment;
            $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $cleanFilename = Str::slug($originalFilename);
            $obfuscateFilename = obfuscate($paymentRequestItem->code);
            $combinedName = $cleanFilename . '_' . $obfuscateFilename;
            $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
            // Structure: Organization code / Model Parent Folder / Parent Code / Current Model Folder / Current Code / sf
            $filename = obfuscate($this->paymentRequestItem->organization->code)."/payment-requests/$obfusedEntryCode/payment-request-items/".obfuscate($this->paymentRequestItem->code)."/sf";
            $path = $filename.'/'.$basicName;
            $this->attachment->storePubliclyAs(path: $filename, name: $basicName, options: 'sftp');
        }

        $media = new MediaFile([
            'name' => $originalFilename ?? "$paymentRequestItem->code - Document",
            'uuid' => $uuid,
            'attachment' => $path,
            'document_link' => $this->document_link,
            'type' => 'sf',
            'creator_id' => auser()->id,
        ]);
        $paymentRequestItem->attachments()->save($media);
        $this->saved_attachment = $media;

        $this->mode = 'saved';
        session()->flash('info', "Expense File for #$paymentRequestItem->code uploaded!");
        $this->dispatch('file-upload-success');
    }

    public function render()
    {
        return view('livewire.outflows.payment-request.item-upload-file');
    }
}
