<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\ExportDoneNotification;
use App\Notifications\FailedExportNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use romanzipp\QueueMonitor\Traits\IsMonitored;
use ZipArchive;

class ProcessExportZip implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, IsMonitored, Queueable, SerializesModels;

    public function __construct(
        public object $exportClass,
        public string $file_name,
        public User $userId,
        public ?string $disk = null,
    ) {
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            // Generate the ZIP file using the export class
            $zipPath = $this->exportClass->generateZip($this->file_name);

            $fileName = "{$this->file_name}.zip";
            $this->actions = [
                [
                    'type' => 'url',
                    'display' => 'Download in .zip File.',
                    'link' => Storage::url("exports/temp/{$fileName}"),
                ]
            ];

            Notification::send(
                $this->userId,
                new ExportDoneNotification(
                    $this->userId,
                    $this->exportClass,
                    $this->actions
                )
            );
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('ZIP Export Error: ' . $e->getMessage(), [
                'stack' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function failed(?\Throwable $exception)
    {
        $user = $this->userId;
        Notification::send(
            $user,
            new FailedExportNotification(
                null,
                $this->userId->id,
            )
        );
    }
}
