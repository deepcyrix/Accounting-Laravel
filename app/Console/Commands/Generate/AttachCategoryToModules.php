<?php

namespace App\Console\Commands\Generate;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use App\Models\Core\Category;
use Illuminate\Support\Str;

class AttachCategoryToModules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example:
     * php artisan category:attach Project 1
     */
    protected $signature = 'category:attach 
                            {model : The model namespace (e.g. App\Models\Project, App\Models\Task)}
                            {organization_id : The organization ID}';

    /**
     * The console command description.
     */
    protected $description = 'Attach categories to all model entries under a given organization.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $modelName = $this->argument('model');
        $organizationId = $this->argument('organization_id');

        // Resolve the fully qualified class
        // $class = $this->resolveModelClass($modelName);
        $class = $modelName;

        if (!class_exists($class)) {
            $this->error("Model class [$class] does not exist.");
            return Command::FAILURE;
        }

        /** @var Model $model */
        $model = new $class;

        if (!method_exists($model, 'categories')) {
            $this->error("Model [$class] must have a categories() relationship.");
            return Command::FAILURE;
        }

        $this->info("Attaching categories for [$class] in organization [$organizationId]...");

        // Get all modules for this org
        $modules = $class::where('organization_id', $organizationId)
            ->whereDoesntHave('categories')
            ->get()
            ->take(50);

        if ($modules->isEmpty()) {
            $this->warn("No [$class] records found for organization [$organizationId].");
            return Command::SUCCESS;
        }

        // Get all categories under this org
        $categories = Category::where('organization_id', $organizationId)->pluck('id');

        if ($categories->isEmpty()) {
            $this->warn("No categories found for organization [$organizationId].");
            return Command::SUCCESS;
        }

        $bar = $this->output->createProgressBar($modules->count());
        $bar->start();

        foreach ($modules as $module) {
            $alreadyAttached = $module->categories()->pluck('categories.id')->toArray();
            $toAttach = $categories->diff($alreadyAttached);

            if ($toAttach->isEmpty()) {
                $bar->advance();
                continue;
            }

            // Keep attaching until no more valid categories left
            while ($toAttach->isNotEmpty()) {
                // Pick one random category from remaining pool
                $categoryId = $toAttach->random();

                // Get restricted category IDs relative to all already attached
                $disabledCategoryIds = $this->getDisabledCategoryIds($alreadyAttached);

                // Check if this category is allowed
                if (!in_array($categoryId, $disabledCategoryIds)) {
                    $module->categories()->attach($categoryId);
                    $alreadyAttached[] = $categoryId;
                }

                // Remove from pool so we don’t retry endlessly
                $toAttach = $toAttach->diff([$categoryId]);
            }

            $bar->advance();
        }



        // $bar->finish();
        $this->newLine();
        $this->info("✅ Finished attaching categories to [$class] for organization [$organizationId].");

        return Command::SUCCESS;
    }

    /**
     * Resolve a model name into its full namespace.
     */
    protected function resolveModelClass(string $modelName): string
    {
        // If already fully qualified, just return
        if (Str::startsWith($modelName, 'App\\Models')) {
            return $modelName;
        }

        // Default assumption: models live in App\Models
        return "App\\Models\\" . Str::studly($modelName);
    }

    public function getDisabledCategoryIds($attachedIds)
    {
        $disabled = collect();
        $attached = collect($attachedIds);

        // Get all ancestors of attached categories
        $allAncestors = Category::whereIn('id', $attached)
            ->with('ancestors')
            ->get()
            ->flatMap(fn($c) => $c->ancestors->pluck('id')->push($c->id))
            ->unique();

        foreach ($allAncestors as $ancestorId) {
            $category = Category::find($ancestorId);
            if (!$category || !$category->parent_id) continue;

            $siblings = $category->siblings()->pluck('id');
            $siblingDescendants = $category->siblings()->get()
                ->flatMap(fn($s) => $s->descendants->pluck('id'));

            $disabled = $disabled
                ->merge($siblings)
                ->merge($siblingDescendants);
        }

        return $disabled->diff($attached)->unique()->toArray();
    }

}
