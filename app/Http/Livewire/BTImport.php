<?php

namespace App\Http\Livewire;

use App\Imports\BankTransactionImport;
use App\Jobs\BTImportJob;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use Illuminate\Support\Facades\Bus;
use Livewire\Component;
use Livewire\WithFileUploads;

class BTImport extends Component
{
    use WithFileUploads;

    public $batchId;
    public $importFile;
    public $importing = false;
    public $importFilePath;
    public $importFinished = false;
    public $importError = false;
    public $success = 0;
    public $failures;
    public $count = 0;
    public $progress = false;

    protected $rules = [
        'importFile' => 'required|file|mimes:xlsx|max:30720', // 30 MB
    ];

    // public function import()
    // {
    //     $this->progress = true;
    //     $this->validate();

    //     $this->importing = true;
    //     $this->importFilePath = $this->importFile->store('imports');

    //     $organization = auser()->organization;
    //     $bank_account_id = session('bank_account_id');
    //     $creator = auser()->id;

    //     $import = new BankTransactionImport($bank_account_id, $organization->id, $creator);
    //     $import->import($this->importFilePath);
    //     $collection = collect();
    //     // $this->count = $import->failures()->count();
    //     foreach ($import->failures() as $failure) {
    //         // $this->count += 1;
    //         $collection->push($failure->row());
    //         $failure->row(); // row that went wrong
    //         $failure->attribute(); // either heading key (if using heading row concern) or column index
    //         $failure->errors(); // Actual error messages from Laravel validator
    //         $failure->values(); // The values of the row that has failed.
    //     }
    //     $this->failures = $import->failures();
    //     $this->count = $collection->unique()->count();
    //     $this->success = $import->getRowCount();

    //     if ($this->count > 0) {
    //         $this->importError = true;
    //     }

    //     if ($this->count == 0) {
    //         $this->importFinished = true;
    //         $this->progress = false;
    //     }
    // }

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

    public function importStatus()
    {
        if ($this->importFinished) {
            $this->importing = false;
        }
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
            // Storage::delete($this->importFilePath);
            $this->importing = false;
        }
    }

    public function render()
    {
        $bankAccount = BankAccount::find(session('bank_account_id'));

        return view('livewire.b-t-import', compact('bankAccount'));
    }
}
