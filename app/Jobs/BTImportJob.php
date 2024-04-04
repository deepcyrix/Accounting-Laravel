<?php

namespace App\Jobs;

use App\Imports\BankTransactionImport;
use App\Models\User;
use App\Notifications\FailedImportNotification;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class BTImportJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $uploadFile;

    protected $bank_account_id;

    protected $organization_id;

    protected $creator_id;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($uploadFile, $bank_account_id, $organization_id, $creator_id)
    {
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->uploadFile = $uploadFile;
        $this->creator_id = $creator_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Excel::import(new BankTransactionImport($this->bank_account_id, $this->organization_id, $this->creator_id), $this->uploadFile);
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        $user = User::findOrFail($this->creator_id);
        Notification::send($user, new FailedImportNotification('Bank Transaction',$this->creator_id));
    }
}
