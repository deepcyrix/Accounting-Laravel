<?php

namespace App\Console\Commands\Checks;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Blade;

class DetectDuplicateAssets extends Command
{
    protected $signature = 'maxima:check:duplicate-assets';
    protected $description = 'Detect duplicate CSS and JS assets across all views, layouts, and partials';

    public function handle()
    {
        $assetReferences = [];
        $viewsDirectory = resource_path('views');
        $viewFiles = $this->scanViewsDirectory($viewsDirectory);

        foreach ($viewFiles as $viewFile) {
            $contents = file_get_contents($viewFile);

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
        return glob("$directory/**/*.blade.php");
    }
}
