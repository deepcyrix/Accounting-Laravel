<?php

namespace App\Console\Commands\Checks;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Route;

class ValidRoutes extends Command
{
    protected $signature = 'maxima:check:valid-routes';
    protected $description = 'Check route functions in controller and view files for valid routes';

    public function handle()
    {
        $filesystem = new Filesystem;

        // Scan controller and view files in app and resources/views directories
        $appFiles = $filesystem->allFiles(app_path());
        $viewsFiles = $filesystem->allFiles(resource_path('views'));

        $allFiles = array_merge($appFiles, $viewsFiles);

        foreach ($allFiles as $file) {
            if (in_array($file->getExtension(), ['php', 'blade.php'])) {
                $contents = $filesystem->get($file->getPathname());
                $lines = explode(PHP_EOL, $contents);

                foreach ($lines as $lineNumber => $line) {
                    if (preg_match('/route\(\'([^\']+)\'/', $line, $matches)) {
                        $routeName = $matches[1];
                        if (!Route::has($routeName)) {
                            $this->error("Invalid route found in {$file->getPathname()} (Line " . ($lineNumber + 1) . "): {$routeName}");
                        }
                    }
                }
            }
        }

        $this->info('Route check completed.');
    }
}
