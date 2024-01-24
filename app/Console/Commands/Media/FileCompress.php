<?php

namespace App\Console\Commands\Media;

use App\Facades\Compressor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileCompress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:media:compress-file {--directory= : The directory to compress files in (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Compress all the files located in the storage folder';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $directory = $this->option('directory');

        if ($directory) {
            $directoryPath = storage_path('app/' . $directory);

            // Check if the provided path points to a directory
            if (is_dir($directoryPath)) {
                $directories = Storage::allDirectories($directory);
                if (!empty($directories)) {
                    foreach ($directories as $subDirectory) {
                        $this->compressFilesInDirectory($subDirectory);
                    }
                } else {
                    $this->compressFilesInDirectory($directory);
                }
            } elseif (is_file($directoryPath)) {
                // If the provided path points to a specific file
                $this->compressFile($directory);
            } else {
                $this->error('Invalid directory or file: ' . $directory);

                return Command::SUCCESS;
            }
        } else {
            // Compress files in all directories within storage/app
            $directories = Storage::allDirectories();
            foreach ($directories as $directory) {
                $this->compressFilesInDirectory($directory);
            }
        }

        $this->info('Compression completed.');

        return Command::SUCCESS;
    }

    private function compressFilesInDirectory($directory)
    {
        $files = Storage::files($directory);
        // if (empty($files)) {
        //     $this->info('No Files Found in directory: ' . $directory);
        //     return;
        // }

        foreach ($files as $file) {
            $this->compressFile($file);
        }
    }

    private function compressFile($file)
    {
        $extension = pathinfo($file, PATHINFO_EXTENSION);

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'pdf'])) {
            $pathToFile = storage_path('app/' . $file);
            try {
                if ($extension === 'pdf') {
                    $fileName = pathinfo($file, PATHINFO_BASENAME);
                    $tempFileName = 'temp_' . Str::random(8) . '_' . $origFileName;
                    $tempFile = dirname($pathToFile) . DIRECTORY_SEPARATOR . $tempFileName;
                    $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook \
                            -dNOPAUSE -dQUIET -dBATCH -dNODOWNSAMPLE -sOutputFile={$tempFile} {$pathToFile}";

                    exec($command);

                    Storage::delete($file); // Delete the original file
                    rename($tempFile, $pathToFile); // Rename the temporary output file to the original file name
                } else {
                    $compressedFile = Compressor::compress($pathToFile);
                }
                $this->info('File compressed: ' . $file);
            } catch (\Exception $e) {
                $this->error('Error compressing file: ' . $file);
                $this->error($e->getMessage());
            }
        }
    }
}
