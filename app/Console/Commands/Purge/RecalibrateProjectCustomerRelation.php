<?php

namespace App\Console\Commands\Purge;

use App\Models\Customer;
use App\Models\Project;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalibrateProjectCustomerRelation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:recalibrate-project-customer-relation
                            {--organization= : Filter by organization ID}';

    /**
     * The console command description.
     */
    protected $description = 'Recalibrate Project-Customer relationship from hasMany to belongsToMany, creating pivot entries with progress billing flag';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $organizationId = $this->option('organization');

        $this->info('Starting recalibration of Project-Customer relationships...');

        try {
            DB::beginTransaction();

            // Get all projects with a customer_id (from old hasMany relationship)
            $projectsQuery = Project::whereNotNull('customer_id');

            if ($organizationId) {
                $projectsQuery->where('organization_id', $organizationId);
            }

            $projects = $projectsQuery->get();

            $attachedCount = 0;
            $skippedCount = 0;
            $errorCount = 0;

            foreach ($projects as $project) {
                try {
                    // Check if project has progress billing enabled
                    if (!$project->has_progress_billing) {
                        $this->line("⊘ Skipped {$project->code}: Progress billing is not enabled.");
                        $skippedCount++;
                        continue;
                    }

                    // Check if the relation already exists
                    if ($project->customers()->where('customer_id', $project->customer_id)->exists()) {
                        $this->line("⊘ Skipped {$project->code}: Relation already exists.");
                        $skippedCount++;
                        continue;
                    }

                    // Attach the customer to the project with progress billing flag
                    $project->customers()->attach($project->customer_id, [
                        'is_progress_billing' => true,
                    ]);

                    $this->line("✓ Attached customer to project {$project->code}");
                    $attachedCount++;
                } catch (\Throwable $e) {
                    $this->error("✗ Error processing project {$project->code}: {$e->getMessage()}");
                    $errorCount++;
                }
            }

            DB::commit();

            $this->newLine();
            $this->info('Recalibration completed!');
            $this->info("Attached: {$attachedCount} relation(s)");
            $this->info("Skipped: {$skippedCount} project(s)");
            if ($errorCount > 0) {
                $this->warn("Errors: {$errorCount} relation(s)");
            }

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollback();
            $this->error("An error occurred: {$e->getMessage()}");
            $this->error("Stack trace: {$e->getTraceAsString()}");
            return Command::FAILURE;
        }
    }
}
