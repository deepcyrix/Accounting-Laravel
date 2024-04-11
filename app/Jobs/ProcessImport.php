<?php

namespace App\Jobs;

use App\Exports\ImportFailureExport;
use App\Models\User;
use App\Notifications\FailedImportNotification;
use App\Notifications\ImportProcessedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\UploadedFile;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ProcessImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public object $excelClass;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public object $className,
        public string|UploadedFile $file,
        public User $userId,
        public ?string $disk = null,
        public ?string $readerType = null,
    ) {
        $this->excelClass = $className;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Excel::import($this->excelClass, $this->file, $this->disk, $this->readerType);

    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        $user = $this->userId;
        Notification::send($user, new FailedImportNotification(null,$this->userId->id));
    }
}