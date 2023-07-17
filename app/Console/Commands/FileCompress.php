<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Facades\Compressor;
use Illuminate\Support\Facades\Storage;
use Str;

class FileCompress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'file:compress {--directory= : The directory to compress files in (optional)}';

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
         // Get the files in the storage/app directory
        $folders = $directory ? Storage::directories($directory) : Storage::allDirectories();
        if($folders){
            foreach ($folders as $folder) {
                $files = Storage::files($folder);
                foreach ($files as $file) {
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
        }
        else{
            $this->info('No Files Found..');
            return Command::SUCCESS;
        }

        $this->info('Compression completed.');

        return Command::SUCCESS;
    }
}
