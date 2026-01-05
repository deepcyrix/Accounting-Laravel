<?php

namespace App\Console\Commands\Generate\Starters;

use App\Helpers\chartAccountStarterHelper;
use App\Models\Core\ChartAccount;
use App\Models\Organization;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateChartAccountMain extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Usage example:
     *   php artisan maxima:generate-chart-account-main 1
     *
     * or if you want to use a prompt:
     *   php artisan maxima:generate-chart-account-main
     *
     * @var string
     */
    // protected $signature = 'maxima:generate:chart-account-main {organization_id? : The ID of the organization}';
    protected $signature = 'maxima:generate:chart-account-main 
        {organization_id? : The ID of the organization}
        {starter_pack? : The starter pack to use (minimal|medium|ifrs_deep|ifrs_three|ifrs_four)}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate main Chart of Account categories (Asset, Liability, Equity, Sales, Expenses) for an organization.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $organizationId = $this->argument('organization_id');

        // If not provided, ask interactively
        if (!$organizationId) {
            $organizationId = $this->ask('Enter the organization ID');
        }

        // Validate organization existence if you have an Organization model
        if (class_exists(Organization::class)) {
            $organization = Organization::find($organizationId);
            if (!$organization) {
                $this->error("❌ Organization with ID {$organizationId} not found.");
                return Command::FAILURE;
            }
        }

        // Ask for starter pack if not provided
        $starterPackKey = $this->argument('starter_pack') 
            ?? $this->choice('Choose COA Starter Pack', ['minimal', 'medium', 'ifrs_deep', 'ifrs_three', 'ifrs_four'], 0);

        $starterPack = chartAccountStarterHelper::get($starterPackKey);

        $rootOrder = ['Asset', 'Liability', 'Equity', 'Sales', 'Expenses'];

        $this->info("Generating main Chart of Accounts for organization ID {$organizationId}...");

        $i = 1;

        foreach ($rootOrder as $rootLabel) {

            if (!isset($starterPack[$rootLabel])) {
                $this->warn("⚠️ Starter pack missing root: {$rootLabel}. Skipping...");
                continue;
            }

            $rootData = $starterPack[$rootLabel];
            $description = $rootData['description'] ?? null;
            $children    = $rootData['children'] ?? [];

            // Check if root already exists
            $root = ChartAccount::where('organization_id', $organizationId)
                ->where('label_name', $rootLabel)
                ->whereNull('parent_id')
                ->first();

            if (!$root) {
                $root = new ChartAccount();
                $root->code = generateChartAccountCode($root, $rootLabel, $organizationId);
                $root->organization_id = $organizationId;
                $root->slug_name = Str::slug($rootLabel);
                $root->label_name = $rootLabel;
                $root->description = $description;
                $root->parent_id = null;

                // correct enforced order
                $root->_lft = $i * 10;
                $root->_rgt = ($i * 10) + 1;

                $root->makeRoot()->saveQuietly();
                ChartAccount::fixTree();

                $this->info("✅ Root created: {$rootLabel}");
            } else {
                $this->warn("⚠️ Root '{$rootLabel}' already exists. Skipping...");
            }
            $i++;
        }

        // Enforce the exact sibling order for root nodes.
        // Some nested-set implementations may reorder roots depending on insert behavior,
        // so we explicitly set _lft/_rgt for each root in the desired sequence and
        // then rebuild the tree to guarantee the final ordering.
        $orderIndex = 1;
        foreach ($rootOrder as $rootLabel) {
            $rootNode = ChartAccount::where('organization_id', $organizationId)
                ->where('label_name', $rootLabel)
                ->whereNull('parent_id')
                ->first();

            if ($rootNode) {
                // use spaced values so there's room between nodes for future insertions
                $rootNode->_lft = $orderIndex * 10;
                $rootNode->_rgt = ($orderIndex * 10) + 1;
                $rootNode->saveQuietly();
            }

            $orderIndex++;
        }

        // Rebuild nested set indexes to make the ordering take effect.
        ChartAccount::fixTree();

        foreach ($rootOrder as $rootLabel) {
            $rootData = $starterPack[$rootLabel];
            $children = $rootData['children'] ?? [];

             // Check if root already exists
            $root = ChartAccount::where('organization_id', $organizationId)
                ->where('label_name', $rootLabel)
                ->whereNull('parent_id')
                ->first();

            if ($root && empty($children)) {
                $this->warn("⚠️ Root '{$rootLabel}' don't have childrens. Skipping...");
                continue;
            }

            if (!empty($children)) {
                $this->createChildren($root, $children, $organizationId);
            }
        }

        $this->info('🎉 Chart of Account main categories generated successfully!');
        return Command::SUCCESS;
    }

    private function createChildren($parent, array $children, int $organizationId)
    {
        foreach ($children as $label => $data) {

            $root_parent = $parent->rootParent() ?? $parent;

            // Case 1: simple "label => description" format
            if (is_string($data)) {
                $description = $data;
                $subChildren = [];
            }

            // Case 2: "label => ['description' => ..., 'children' => [...]]"
            elseif (is_array($data)) {
                $description = $data['description'] ?? null;
                $subChildren = $data['children'] ?? [];
            }

            // Skip invalid structures
            else {
                continue;
            }

            // Prevent duplicates
            $exists = ChartAccount::where('organization_id', $organizationId)
                ->where('label_name', $label)
                ->where('parent_id', $parent->id)
                ->exists();

            if ($exists) {
                $this->warn("  ↳ ⚠️ '{$label}' already exists under '{$parent->label_name}'. Skipping...");
                continue;
            }

            $child = new ChartAccount();
            $child->code = generateChartAccountCode($child, $root_parent->label_name, $organizationId);
            $child->organization_id = $organizationId;
            $child->slug_name = Str::slug($label);
            $child->label_name = $label;
            $child->description = $description;
            // $child->parent_id = $parent->id;
            $child->saveQuietly();

            $parent->children()->save($child);

            $this->line("  ↳ Added: {$label}");
            ChartAccount::fixTree();

            // Recursively create deeper levels
            if (!empty($subChildren)) {
                $this->createChildren($child, $subChildren, $organizationId);
            }
        }
    }


}
