<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

class DetectDuplicateAssets extends Command
{
    protected $signature = 'assets:detect-duplicates';
    protected $description = 'Detect duplicate CSS and JS assets across all views, layouts, and partials';

    public function handle()
    {
        $assetReferences = [];

        // Directory where your views are located
        $viewsDirectory = resource_path('views');

        // Find all Blade view files recursively
        $viewFiles = $this->scanViewsDirectory($viewsDirectory);

        foreach ($viewFiles as $viewFile) {
            $contents = file_get_contents($viewFile);

            // Find asset references in the content
            $matches = [];
            preg_match_all('/(?<!\w)asset\([\'"]([^\'"]+\.(css|js))[\'"]\)/', $contents, $matches);

            foreach ($matches[1] as $asset) {
                if (isset($assetReferences[$asset])) {
                    $this->error("Duplicate asset found in $viewFile: $asset");
                } else {
                    $assetReferences[$asset] = true;
                }
            }
        }

        $this->info('Duplicate asset check completed across all views, layouts, and partials.');
    }

    private function scanViewsDirectory($directory)
    {
        // Use glob to find Blade view files recursively
        return glob("$directory/**/*.blade.php");
    }
}
