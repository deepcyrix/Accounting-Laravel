<?php

namespace App\Http\Livewire;

use App\Imports\BankTransactionImport;
use App\Jobs\BTImportJob;
use App\Models\Banking\BankAccount;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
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
    public $count = 0;
    public $progress = false;



    protected $rules = [
        'importFile' => 'required|file|mimes:xlsx', // Define the validation rule
    ];

    public function import()
    {
        $this->progress = true;
        $this->validate();
        
        $this->importing = true;
        $this->importFilePath = $this->importFile->store('imports');

        $organization = auser()->organization;
        $bank_account_id = session('bank_account_id');
        $creator = auser()->id;

        // $batch = Bus::batch([
        //     new BTImportJob($this->importFilePath, $bank_account_id, $organization->id, $creator),
        // ])->dispatch();

        // $this->batchId = $batch->id;

        $import = new BankTransactionImport($bank_account_id, $organization->id, $creator);
        $import->import($this->importFilePath);
        $collection = collect();
        // $this->count = $import->failures()->count();
        foreach ($import->failures() as $failure) {
            // $this->count += 1;
            $collection->push($failure->row());
            $failure->row(); // row that went wrong
            $failure->attribute(); // either heading key (if using heading row concern) or column index
            $failure->errors(); // Actual error messages from Laravel validator
            $failure->values(); // The values of the row that has failed.
        }
        $this->count = $collection->unique()->count();

        if ($this->count > 0) {
            $this->importError = true;
        }

        if ($this->count == 0) {
            $this->importFinished = true;
            $this->progress = false;
        }
    }

    public function importStatus()
    {
        if ($this->importFinished) {
            $this->importing = false;
        }
    }


    public function render()
    {
        $bankAccount = BankAccount::find(session('bank_account_id'));
        return view('livewire.b-t-import',compact('bankAccount'));
    }
}
