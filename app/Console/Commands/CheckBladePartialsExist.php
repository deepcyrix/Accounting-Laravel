<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CheckBladePartialsExist extends Command
{
    protected $signature = 'blade:check-partials {--eo : Set to 1 if errors only}';

    protected $description = 'Check if Blade partials exist';

    protected $partialDirectories = [
        'views/_partials',
        'views/_layouts',
        'views/_particles',
    ];

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->checkPartials();
    }

    private function checkPartials()
    {
        $bladeFiles = File::allFiles(base_path('resources/views'));

        foreach ($bladeFiles as $file) {
            $contents = file_get_contents($file->getPathname());
            preg_match_all('/@include\(\'([^\']+)\'+/', $contents, $matches);

            foreach ($matches[1] as $partialPath) {
                $this->validatePartial($partialPath, $file->getPathname());
            }
        }
    }

    private function validatePartial($partialPath, $bladeFile)
    {
        $optionValue = $this->option('eo') ?? 0;
        foreach ($this->partialDirectories as $directory) {
            // Construct the full path to the Blade partial
            $fullPartialPath = resource_path('views/'. str_replace('.', '/', $partialPath));

            // Check if the partial exists in the correct directory
            if (File::exists($fullPartialPath . '.blade.php')) {
                if($optionValue != 1) {
                    $this->info("Blade partial '$partialPath' in '$bladeFile' exists in '$directory'.");
                }
                return;
            }
        }

        $this->error("Blade partial '$partialPath' in '$bladeFile' does not exist in the correct directory.");
    }
}
