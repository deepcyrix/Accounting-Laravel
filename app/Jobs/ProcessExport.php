<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\ExportDoneNotification;
use App\Notifications\FailedExportNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class ProcessExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public object $excelClass;

    public array $actions;

    public function __construct(
        public object $className,
        public string $file_name,
        public User $userId,
        public ?string $disk = null,
        public ?string $readerType = null,
    ) {
        $this->excelClass = $className;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Excel::store($this->excelClass, "exports/temp/{$this->file_name}.xlsx", $this->disk, $this->readerType);
        $fileName = "{$this->file_name}.xlsx";
        $this->actions[] = [
            'type' => 'url',
            'display' => "Download in .xlsx File.",
            'link' => Storage::url("exports/temp/{$fileName}"),
        ];
        Notification::send(
            $this->userId,
            new ExportDoneNotification(
                $this->userId,
                $this->excelClass,
                $this->actions
            )
        );
    }


    public function failed(?\Throwable $exception)
    {
        Notification::send(
            $this->userId,
            new FailedExportNotification(
                null,
                $this->userId,
            )
        );
        return;
    }
}
