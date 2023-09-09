<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

class CheckBladePartialsExist extends Command
{
    protected $signature = 'blade:check-partials';

    protected $description = 'Check if Blade partials exist';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $partialDirectories = [
            resource_path('views/_partials'),
            resource_path('views/_layouts'),
        ];

        foreach ($partialDirectories as $directory) {
            if (!File::isDirectory($directory)) {
                $this->error("Directory '$directory' does not exist.");
                continue;
            }

            $files = File::allFiles($directory);

            foreach ($files as $file) {
                $relativePath = str_replace(resource_path('views'), '', $file->getPathname());
                $bladePartial = str_replace(['/', '\\'], '.', $relativePath);
                $bladePartial = ltrim($bladePartial, '.');

                // Remove the .blade.php extension before checking existence
                $bladePartial = preg_replace('/\.blade\.php$/i', '', $bladePartial);

                if (View::exists($bladePartial)) {
                    $this->info("Blade partial '$bladePartial' exists.");
                } else {
                    $this->error("Blade partial '$bladePartial' does not exist.");
                }
            }
        }
    }
}
