<?php

namespace App\Jobs;

use App\Exports\BankTransactionExport;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class BTExportJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels,IsMonitored;

    protected $bank_account_id;

    protected $organization_id;

    protected $fileName;

    public function __construct($bank_account_id = null, $organization_id = null, $fileName = null)
    {
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->fileName = $fileName;
    }

    public function handle()
    {
        (new BankTransactionExport($this->bank_account_id, $this->organization_id))->store('public/' . $this->fileName . '.xlsx');
    }
}
