<?php

namespace App\Console\Commands\Module;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Facades\DB;

class FormatUpdateCode extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:module-update-code 
        {model : Input the name of the Model class Ex. SalesOrder} 
        {prefix : Input the Prefix of the model Ex. SLI} 
        {organization : Organization ID} 
        {--softdelete= : boolean true or false} 
        {--extraField= : column name} 
        {--extraFieldValue= : column value}';
        // {--category= : Category (required if model is App\Models\Inflows\SalesOrder or App\Models\Inflows\Invoice)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates all the modules existing data to the right format of the code column';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         // Retrieve Arguments
        $model = $this->argument('model');
        $prefix = $this->argument('prefix') ?? 'UNK';
        $organization = $this->argument('organization');
        $hasSoftDelete = $this->option('softdelete') ?? false;
        
        // Retrieve options
        $extraField = $this->option('extraField');
        $extraFieldValue = $this->option('extraFieldValue');
        // $category = $this->option('category');

        $this->info($model);

        if (!class_exists($model)) {
            $this->error('Class does not exist!');
        } else {
            $this->info('Class exists: ' . $model);
            
            $entities = $model::whereNotNull('code')
                ->where('organization_id', $organization);

            if ($hasSoftDelete) {
                $entities = $entities->withTrashed();
            }

            if ($extraField && $extraFieldValue) {
                $entities = $entities->where($extraField, $extraFieldValue);
            }

            foreach ($entities->get() as $entity) {
                $this->info("Old Code: {$entity->code}");
                // Generate a new code for each sales_order
                $newCode = $this->generateModelCodeCustom($entity, 
                    $prefix, 
                    $hasSoftDelete, 
                    $extraField,
                    $extraFieldValue,
                    $organization
                );
                
                
                // Update the sales_order with the new code
                $module = $model::where('id', $entity->id);
                if ($hasSoftDelete) {
                    $module = $module->withTrashed();
                }
                $module = $module->first();
                $module->code = $newCode;
                $module->saveQuietly();
                $this->info("New Code: {$module->code}");
            }
        }
    }

    private function generateModelCodeCustom(
        $model, 
        string $prefix, 
        bool $hasSoftDelete = false, 
        $extraField = null, 
        $extraFieldValue = null,
        int  $organization
    )
    {
        $baseCode = $prefix.$model->created_at->format('ymd');
        $query = $model::whereDate('created_at', '=', $model->created_at->format('Y-m-d'))
            ->where('created_at', '<=', $model->created_at)
            ->where('id', '<=', $model->id)
            ->where('organization_id', $organization);

        if ($hasSoftDelete) {
            $query = $query->withTrashed();
        }

        if ($extraField && $extraFieldValue) {
            $query = $query->where($extraField, $extraFieldValue);
        }

        $maxIdEntry = $query->count();

        // Calculate the next number for the code
        // $num = (($maxIdEntry !== null && $maxIdEntry !== 1) ? $maxIdEntry : 0) + 1;
        $num = ($maxIdEntry !== null ? $maxIdEntry : 1);
        $code = $baseCode.generateShortUUID().str_pad($num, 5, '0', STR_PAD_LEFT);
        return $code;
    }
}
