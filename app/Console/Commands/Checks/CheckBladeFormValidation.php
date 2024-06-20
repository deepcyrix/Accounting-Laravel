<?php

namespace App\Console\Commands\Checks;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CheckBladeFormValidation extends Command
{
    protected $signature = 'maxima:check:valid-form';

    protected $description = 'Check Blade view files for form tag validation attributes and include validation JavaScript';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $viewsPath = resource_path('views');

        $viewFiles = File::allFiles($viewsPath);

        foreach ($viewFiles as $viewFile) {
            $content = file_get_contents($viewFile);
            $lines = explode(PHP_EOL, $content);

            // Check if the view file is not a partial (doesn't contain @section('page-scripts'))
            if (! str_contains($content, '@section(\'page-scripts\')')) {
                continue; // Skip checking non-partial views
            }

            $formLineNumber = null;

            foreach ($lines as $lineNumber => $line) {
                if (strpos($line, '<form') !== false && strpos($line, 'class="needs-validation" novalidate') === false) {
                    $formLineNumber = $lineNumber + 1; // Line numbers are 1-based
                    break;
                }
            }

            $relativePath = Str::after($viewFile->getPathname(), base_path());

            if ($formLineNumber !== null) {
                $this->error("Form tag in $relativePath (line $formLineNumber) is missing the 'class' and 'novalidate' attributes.");
            } else {
                // Check for validation JavaScript inclusion only if there is a form
                if (strpos($content, '<form') !== false && ! str_contains($content, '@include(\'_partials.validation-js\')')) {
                    $this->error("File $relativePath contains a form but is missing the required '@include('_partials.validation-js')'.");
                }
            }
        }

        $this->info('Blade view files have been checked for validation attributes and included validation JavaScript.');
    }
}
