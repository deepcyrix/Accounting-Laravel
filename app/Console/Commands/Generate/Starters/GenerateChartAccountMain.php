<?php

namespace App\Console\Commands\Generate\Starters;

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
    protected $signature = 'maxima:generate:chart-account-main {organization_id? : The ID of the organization}';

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

        $categories = [
            'Asset'     => 'Resources owned by the organization.',
            'Liability' => 'Obligations or debts owed to outsiders.',
            'Equity'    => 'Owner’s residual interest in the organization.',
            'Sales'     => 'Revenue earned from business operations.',
            'Expenses'  => 'Costs incurred in earning revenue.',
        ];

        $this->info("Generating main Chart of Accounts for organization ID {$organizationId}...");

        foreach ($categories as $label => $description) {
            // Check if it already exists
            $exists = ChartAccount::where('organization_id', $organizationId)
                ->where('label_name', $label)
                ->whereNull('parent_id')
                ->exists();

            if ($exists) {
                $this->warn("⚠️  '{$label}' already exists. Skipping...");
                continue;
            }

            $coa = new ChartAccount();

            $code = generateModelCode(
                model: $coa, 
                prefix: 'COA', 
                hasSoftDelete: false,
                organization_id: $organizationId
            );

            $coa->code = $code;
            $coa->organization_id = $organizationId;
            $coa->slug_name = Str::slug($label);
            $coa->label_name = $label;
            $coa->description = $description;
            $coa->parent_id = null;

            $coa->saveQuietly();

            // ChartAccount::create([
            //     'organization_id' => $organizationId,
            //     'slug_name'       => Str::slug($label),
            //     'label_name'      => $label,
            //     'description'     => $description,
            //     'parent_id'       => null,
            // ]);
            ChartAccount::fixTree();

            $this->line("✅ Created main category: {$label}");
        }

        $this->info('🎉 Chart of Account main categories generated successfully!');
        return Command::SUCCESS;
    }
}
