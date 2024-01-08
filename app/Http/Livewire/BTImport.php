<?php

namespace App\Http\Livewire;

use App\Jobs\BTImportJob;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use App\Imports\BankTransactionImport;

class BTImport extends Component
{
    use WithFileUploads;

    public $batchId;
    public $importFile;
    public $importing = false;
    public $importFilePath;
    public $importFinished = false;

    protected $rules = [
        'importFile' => 'required|file|mimes:xlsx', // Define the validation rule
    ];

    public function import()
    {
        $this->validate();

        $this->importing = true;
        $this->importFilePath = $this->importFile->store('imports');

        $organization = auser()->organization;
        $bank_account_id = session('bank_account_id');
        $creator = auser()->id;

        $batch = Bus::batch([
            new BTImportJob($this->importFilePath,$bank_account_id,$organization->id,$creator),
        ])->dispatch();

        $this->batchId = $batch->id;
    }

    public function getImportBatchProperty()
    {
        if (!$this->batchId) {
            return null;
        }

        return Bus::findBatch($this->batchId);
    }

    public function updateImportProgress()
    {
        $this->importFinished = $this->importBatch->finished();
        if ($this->importFinished) {
            Storage::delete($this->importFilePath);
            $this->importing = false;
        }
    }

    public function render()
    {
        $bankAcct = session('bank_account_id');
        return view('livewire.b-t-import',compact('bankAcct'));
    }
}
