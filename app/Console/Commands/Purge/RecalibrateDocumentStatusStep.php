<?php

namespace App\Console\Commands\Purge;

use App\Models\StatusFlag;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalibrateDocumentStatusStep extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:recalibrate-document-status
                            {model? : The fully qualified namespace of the Model (e.g., App\\Models\\Outflows\\PaymentRequest)}
                            {--organization= : Filter by organization ID}';

    /**
     * The console command description.
     */
    protected $description = 'Recalibrate document statuses: revert "For Approval" to "For Review" if approval policy is enabled and not all reviewers have reviewed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $modelClass = $this->argument('model');
        // If not provided, ask interactively
        if (!$modelClass) {
            $modelClass = $this->ask('Enter the fully qualified model class name (e.g., App\\Models\\Outflows\\PaymentRequest)');
        }
        $organizationId = $this->option('organization');

        // Validate that the model class exists
        if (!class_exists($modelClass)) {
            $this->error("Model class '{$modelClass}' does not exist.");
            return Command::FAILURE;
        }

        // Verify the model uses required traits
        $model = new $modelClass();
        if (!method_exists($model, 'statusFlags') || !method_exists($model, 'isApprovalPolicyEnabled')) {
            $this->error("Model '{$modelClass}' must use StatusFlagTrait and AssigneeAndReviewTrait.");
            return Command::FAILURE;
        }

        $this->info("Starting recalibration for model: {$modelClass}");

        try {
            DB::beginTransaction();

            // Query documents with "For Approval" status
            $documentsToUpdate = $modelClass::with(['statusFlags', 'assignees', 'reviews'])
                ->whereHas('latestStatus', function ($query) use ($modelClass) {
                    $query->where('name', 'For Approval');
                })
                ->when($organizationId, function ($query) use ($organizationId) {
                    return $query->where('organization_id', $organizationId);
                })
                ->get();

            $updatedCount = 0;
            $skippedCount = 0;

            foreach ($documentsToUpdate as $document) {
                // Check if approval policy is enabled for this document type
                if (!$document->isApprovalPolicyEnabled()) {
                    $this->line("⊘ Skipped {$document->code}: Approval policy is disabled.");
                    $skippedCount++;
                    continue;
                }

                // Check if all assigned reviewers have reviewed
                if ($document->allApprovedReviewer()) {
                    $this->line("⊘ Skipped {$document->code}: All reviewers have approved.");
                    $skippedCount++;
                    continue;
                }

                // Revert status from "For Approval" to "For Review"
                // Delete the old "For Approval" status
                $oldStatus = $document->statusFlags()
                    ->where('name', 'For Approval')
                    ->latest('id')
                    ->first();

                if ($oldStatus) {
                    $oldStatus->delete();
                    $this->line("✓ Deleted old 'For Approval' status for {$document->code}");
                }

                // Create new "For Review" status
                $newStatus = new StatusFlag([
                    'name' => 'For Review',
                    'remarks' => 'Status recalibrated: Reverted from For Approval to For Review due to pending reviews.',
                    'date' => now(),
                    'creator_id' => auser()->id ?? 1, // Use authenticated user or default to ID 1
                ]);

                $document->statusFlags()->save($newStatus);
                $this->line("✓ Created new 'For Review' status for {$document->code}");

                $updatedCount++;
            }

            DB::commit();

            $this->newLine();
            $this->info("Recalibration completed!");
            $this->info("Updated: {$updatedCount} document(s)");
            $this->info("Skipped: {$skippedCount} document(s)");

            return Command::SUCCESS;
        } catch (\Throwable $e) {
                DB::rollback();
            $this->error("An error occurred: {$e->getMessage()}");
            $this->error("Stack trace: {$e->getTraceAsString()}");
            return Command::FAILURE;
        }

    }
}
