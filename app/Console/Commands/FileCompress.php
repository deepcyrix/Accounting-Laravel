<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Facades\Compressor;
use Illuminate\Support\Facades\Storage;

class FileCompress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'file:compress';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
         // Get the files in the storage/app directory
        $folders = Storage::allDirectories();
        foreach ($folders as $folder) {
            $folderx = Storage::allDirectories($folder);
            foreach($folderx as $folder){
                $files = Storage::files($folder);
                foreach($files as $file){
                    $extension = pathinfo($file, PATHINFO_EXTENSION);

                    if (in_array($extension, ['jpg', 'jpeg', 'png','pdf'])) {
                        $pathToFile = storage_path('app/' . $file);

                        try {
                            if(in_array($extension, ['pdf'])){
                                $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook -dNOPAUSE -dQUIET -dBATCH -sOutputFile={$pathToFile} {$pathToFile}";
                                
                                exec($command);
                            }
                            else{
                                // Attempt to compress the PDF file using Ghostscript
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

        return Command::SUCCESS;
    }
}
