<?php

namespace App\Console\Commands\Checks;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class ValidRoutes extends Command
{
    protected $signature = 'maxima:checks:valid-routes';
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
                    // Check for 'userside()' and remove the next open and close parenthesis
                    if (preg_match('/userside\s*\(\s*\)/', $line)) {
                        // Remove the next open and close parenthesis after 'userside'
                        $modifiedLine = preg_replace('/userside\s*\(\s*\)/', 'userside', $line);

                        // Extract the content inside the route function
                        if (preg_match('/route\s*\(\s*([^)]+)\)/', $modifiedLine, $matches)) {
                            $routeContent = $matches[1];

                            // Handle cases where userside is inside curly braces
                            $routeContent = preg_replace('/{{\s*userside\s*}}/', 'userside', $routeContent);

                            // Handle concatenation with '+'
                            if (strpos($routeContent, '+') !== false) {
                                list($prefix, $suffix) = explode('+', $routeContent);
                                $routesToCheck = [
                                    'deep' . $prefix . $suffix,
                                    'portal' . $prefix . $suffix,
                                ];
                            } else {
                                // Remove anything after a comma (',')
                                $routeContent = preg_replace('/,.*$/', '', $routeContent);

                                // Remove 'userside.' and single quotes
                                $routeContent = preg_replace('/userside\s*\.\s*/', '', $routeContent);
                                $routeContent = trim($routeContent, '\'');

                                // Create an array with routes to check
                                $routesToCheck = [
                                    'deep' . $routeContent,
                                    'portal' . $routeContent,
                                ];
                            }

                            // Check the route validity for each route
                            foreach ($routesToCheck as $routeToCheck) {
                                if (!empty($routeToCheck) && Route::has($routeToCheck)) {
                                    $relativePath = Str::after($file->getPathname(), base_path());
                                    $this->info("Valid route found in {$relativePath} (Line " . ($lineNumber + 1) . "): {$routeToCheck}");
                                } else {
                                    $relativePath = Str::after($file->getPathname(), base_path());
                                    $this->error("Invalid route found in {$relativePath} (Line " . ($lineNumber + 1) . "): {$routeToCheck}");
                                }
                            }
                        }
                    }
                }
            }
        }

        $this->info('Route check completed.');
    }
}
