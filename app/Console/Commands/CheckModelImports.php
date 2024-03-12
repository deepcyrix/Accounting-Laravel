<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CheckModelImports extends Command
{
    protected $signature = 'maxima:check:models';

    protected $description = 'Check if models are imported at the top of PHP files';

    protected $directories = [
        'app',
    ];

    public function handle()
    {
        foreach ($this->directories as $directory) {
            $files = File::allFiles(base_path($directory));

            foreach ($files as $file) {
                $content = file_get_contents($file);
                $tokens = token_get_all($content);
                $importedModels = $this->getImportedModels($tokens);

                foreach ($tokens as $token) {
                    if (is_array($token) && $token[0] == T_STRING && in_array($token[1], $importedModels)) {
                        $model = $token[1];
                        $modelName = class_basename($model);

                        // Check if the model name is used without being imported
                        if (!$this->isModelImported($model, $content)) {
                            $this->warn("Model $modelName in file $file is not imported.");
                        }
                    }
                }
            }
        }

        $this->info('Model import check completed.');
    }

    protected function getImportedModels($tokens)
    {
        $imports = [];
        $namespace = null;

        foreach ($tokens as $token) {
            if ($token[0] == T_NAMESPACE) {
                $namespace = '';
            } elseif ($namespace !== null && is_array($token) && in_array($token[0], [T_STRING, T_NS_SEPARATOR])) {
                $namespace .= $token[1];
            } elseif ($namespace !== null && $token === ';') {
                break;
            }
        }

        foreach ($tokens as $token) {
            if ($token[0] == T_USE) {
                $imports[] = $namespace . '\\' . $token[1][0];
            }
        }

        return $imports;
    }

    protected function isModelImported($model, $content)
    {
        // Check if the model is imported anywhere in the content
        return preg_match("/use\s+$model;/", $content);
    }
}
