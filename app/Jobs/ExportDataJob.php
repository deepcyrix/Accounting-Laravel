<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Rap2hpoutre\FastExcel\FastExcel;

class ExportDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Record the start time
        $startTime = now();

        // Fetch the data to export (modify as needed)
        $data = []; // Fetch your data here

        // Create a unique file name for the export
        $zipFileName = 'export_' . uniqid() . '.zip';
        $zipFilePath = storage_path('exports/' . $zipFileName);

        // Loop through the data and export each item to an Excel file
        foreach ($data as $item) {
            $excelFileName = 'export_' . uniqid() . '.xlsx';
            $excelFilePath = storage_path('exports/' . $excelFileName);

            // Export the item to an Excel file using "fast-excel"
            (new FastExcel([$item]))->export($excelFilePath);

            // Add the Excel file to the zip archive
            $zip = new \ZipArchive();
            if ($zip->open($zipFilePath, \ZipArchive::CREATE) === true) {
                $zip->addFile($excelFilePath, $excelFileName);
                $zip->close();
            }

            // Delete the individual Excel file to save space
            unlink($excelFilePath);
        }

        // Record the end time
        $endTime = now();

        // Calculate the file size
        $fileSize = filesize($zipFilePath);

        // Perform any other actions you need, such as storing this export record in the database

        // Dispatch an event or notify the user that the export is complete

        // You can return any relevant information or use it as needed
        return [
            'start_time' => $startTime,
            'end_time' => $endTime,
            'file_size' => $fileSize,
            'file_path' => $zipFilePath,
        ];
    }
}
