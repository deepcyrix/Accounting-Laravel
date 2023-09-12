<?php

namespace App\Jobs;

use App\Models\ExportRequest;
use App\Notifications\ExportCompletedNotification;
use App\Notifications\JobExceptionNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;

class ZipExportedFiles implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $excelFilePaths;
    protected $exportRequest;

    public function __construct(array $excelFilePaths, ExportRequest $exportRequest)
    {
        $this->excelFilePaths = $excelFilePaths;
        $this->exportRequest = $exportRequest;
    }

    public function handle()
    {
        try {
            $zipFileName = 'exported_files_' . now()->format('YmdHis') . '.zip';
            $zipDirectory = storage_path('exports');
            $zipFilePath = $zipDirectory . '/' . $zipFileName;

            // Create the directory if it doesn't exist
            if (!File::exists($zipDirectory)) {
                File::makeDirectory($zipDirectory, 0755, true);
            }

            $zip = new \ZipArchive();
            $zip->open($zipFilePath, \ZipArchive::CREATE);

            // Add all exported Excel files to the zip
            foreach ($this->excelFilePaths as $excelFilePath) {
                $module = pathinfo($excelFilePath, PATHINFO_FILENAME);
                $zip->addFile($excelFilePath, $module . '.xlsx');
            }
            $zip->close();

            // Update the ExportRequest with the zip file path
            $this->exportRequest->file_path = $zipFilePath;
            $this->exportRequest->end_time = now();
            $this->exportRequest->filesize = filesize($zipFilePath);
            $this->exportRequest->status = 'completed';
            $this->exportRequest->save();

            // Clean up temporary Excel files
            foreach ($this->excelFilePaths as $file) {
                unlink($file);
            }

            $this->exportRequest->user->notify(new ExportCompletedNotification($this->exportRequest));
        } catch (\Exception $e) {
            \Log::error('Error during zip export: ' . $e->getMessage());
            $this->exportRequest->end_time = now();
            $this->exportRequest->status = 'failed';
            $this->exportRequest->save();
            $this->exportRequest->user->notify(new JobExceptionNotification($e, auser()));
        }
    }
}
