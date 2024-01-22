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

    protected $xyear;

    public function __construct($bank_account_id = null, $organization_id = null, $fileName = null, $xyear = null)
    {
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->fileName = $fileName;
        $this->xyear = $xyear;
    }

    public function handle()
    {
        (new BankTransactionExport($this->bank_account_id, $this->organization_id, $this->xyear))
            ->store('public/' . $this->fileName . '.xlsx');
    }
}
