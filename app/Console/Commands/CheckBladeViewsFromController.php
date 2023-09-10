<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class CheckBladeViewsFromController extends Command
{
    protected $signature = 'controller:check-blades {--eo : Set to 1 if errors only}';

    protected $description = 'Check if referenced blade views in controllers exist';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $optionValue = $this->option('eo') ?? 0;
        // Get the path to the app/Http/Controllers directory
        $controllersDirectory = app_path('Http/Controllers');

        // Get all PHP files in the controllers directory
        $controllerFiles = File::allFiles($controllersDirectory);

        foreach ($controllerFiles as $file) {
            // Get the content of the controller file
            $fileContent = file_get_contents($file->getPathname());

            // Use regular expressions to find method calls that return views
            preg_match_all('/return\s+view\s*\(\s*[\'"]([^\'"]+)[\'"]/', $fileContent, $matches);

            if (!empty($matches[1])) {
                foreach ($matches[1] as $view) {
                    // Replace dot notation with directory separator '/'
                    $viewPath = str_replace('.', '/', $view);

                    if (File::exists(resource_path("views/{$viewPath}.blade.php"))) {
                        if($optionValue != 1) {
                            $this->info("View referenced in {$file->getRelativePathname()}: {$viewPath}.blade.php");
                        }

                    } else {
                        $this->error("View referenced in {$file->getRelativePathname()}: {$viewPath}.blade.php not found");
                    }
                }
            }
        }
    }

}
