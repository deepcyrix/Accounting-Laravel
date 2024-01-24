<?php

namespace App\Console\Commands\Checks;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CheckLivewireComponents extends Command
{
    protected $signature = 'maxima:check:livewire-components';
    protected $description = 'Check for Livewire components in Blade files';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $bladeFiles = File::allFiles(resource_path('views'));

        foreach ($bladeFiles as $file) {
            $contents = File::lines($file);

            foreach ($contents as $lineNumber => $line) {
                if (preg_match_all('/@livewire\(\'(.*?)\'\)/', $line, $matches)) {
                    foreach ($matches[1] as $component) {
                        // Convert kebab-case to CamelCase for the class name
                        $componentClass = 'App\\Http\\Livewire\\' . str_replace(' ', '', ucwords(str_replace('-', ' ', $component)));

                        if (!class_exists($componentClass)) {
                            $this->error("Component class for '{$component}' does not exist, referenced in file {$file->getRelativePathname()} on line " . ($lineNumber + 1));
                        }
                    }
                }
            }
        }

        $this->info('Livewire component check complete.');
    }
}
