<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class BTExport extends Component
{
    public $file_name;
    public $batchId;
    public $exporting = false;
    public $exportFinished = false;

    protected $rules = [
        'file_name' => 'required', // Define the validation rule
    ];

    public function export()
    {
        $this->validate();

        // $organization = auser()->organization;
        // $bank_account_id = session('bank_account_id');
        // $xyear = session('xyear');

        // $this->exporting = true;
        // $this->exportFinished = false;
        // $batch = Bus::batch([
        //     new BTExportJob($bank_account_id, $organization->id, $this->file_name, $xyear),
        // ])->onConnection('redis')->onQueue('export')->dispatch();

        // $this->batchId = $batch->id;
    }

    public function getExportBatchProperty()
    {
        if (!$this->batchId) {
            return null;
        }

        return Bus::findBatch($this->batchId);
    }

    public function downloadExport()
    {
        return Storage::download('public/' . $this->file_name . '.xlsx');
    }

    public function updateExportProgress()
    {
        $this->exportFinished = $this->exportBatch->finished();

        if ($this->exportFinished) {
            $this->exporting = false;
        }
    }

    public function render()
    {
        return view('livewire.b-t-export');
    }
}
