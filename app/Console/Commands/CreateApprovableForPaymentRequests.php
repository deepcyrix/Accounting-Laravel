<?php

namespace App\Console\Commands;

use App\Models\Outflows\PaymentRequest;
use App\Models\Approvable;
use App\Models\Core\Assignee;
use App\Models\Core\Review;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateApprovableForPaymentRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'approvable:create-for-payment-requests 
        {--dry-run : Show what would be created without actually creating}
        {--organization= : Filter by organization ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Approvable records for approved Payment Requests based on their assignees and review dates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $createdCount = 0;
        $skippedCount = 0;
        $organizationId = $this->option('organization');

        $this->info('Finding approved Payment Requests...');

        // Get all PaymentRequests with 'Approved' status
        $paymentRequests = PaymentRequest::where('organization_id', $organizationId)
            ->whereHas('latestStatus', function ($query) {
                $query->where('name', 'Approved');
            })
            ->get();

        $this->info("Found {$paymentRequests->count()} approved Payment Requests.\n");

        foreach ($paymentRequests as $pr) {
            // Get the latest approval review for this PaymentRequest
            $review = Review::where('reviewable_type', PaymentRequest::class)
                ->where('reviewable_id', $pr->id)
                ->where('decision', 'approved')
                ->latest('reviewed_at')
                ->first();

            if (!$review) {
                $this->warn("❌ PR {$pr->code}: No approval review found - SKIPPED");
                $skippedCount++;
                continue;
            }

            // Get all assignees for this PaymentRequest with type 'approver'
            $assignees = Assignee::where('assigneable_type', PaymentRequest::class)
                ->where('assigneable_id', $pr->id)
                ->where('type', 'approver')
                ->get();

            if ($assignees->isEmpty()) {
                $this->warn("❌ PR {$pr->code}: No approver assignees found - SKIPPED");
                $skippedCount++;
                continue;
            }

            // Check if approvables already exist for this PaymentRequest
            $existingApprovables = Approvable::where('approvable_type', PaymentRequest::class)
                ->where('approvable_id', $pr->id)
                ->where('type', 'approver')
                ->count();

            if ($existingApprovables > 0) {
                $this->warn("⚠️  PR {$pr->code}: Approvable records already exist ({$existingApprovables}) - SKIPPED");
                $skippedCount++;
                continue;
            }

            // Create approvable for each approver assignee
            foreach ($assignees as $assignee) {
                if (!$dryRun) {
                    $approvable = new Approvable([
                        'organization_id' => $pr->organization_id,
                        'first_name' => $assignee->assignee->first_name,
                        'last_name' => $assignee->assignee->last_name,
                        'position' => $assignee->assignee->position ?? null,
                        'remarks' => "Auto-generated from approval review: {$review->code}",
                        'creator_id' => $review->reviewer_id,
                        'date_approved' => $review->reviewed_at,
                        'approvable_type' => PaymentRequest::class,
                        'approvable_id' => $pr->id,
                        'type' => 'approver',
                    ]);
                    $approvable->save();

                    // Set created_at and updated_at to match review reviewed_at
                    DB::table('approvables')
                        ->where('id', $approvable->id)
                        ->update([
                            'created_at' => $review->reviewed_at,
                            'updated_at' => $review->reviewed_at,
                        ]);

                    $this->line("✅ PR {$pr->code}: Created approvable for {$assignee->assignee->first_name} {$assignee->assignee->last_name}");
                } else {
                    $this->line("📋 [DRY-RUN] PR {$pr->code}: Would create approvable for {$assignee->assignee->first_name} {$assignee->assignee->last_name}");
                }

                $createdCount++;
            }
        }

        $this->newLine();
        $this->info("═════════════════════════════════════════");
        $this->info("Summary:");
        $this->info("Created: {$createdCount}");
        $this->info("Skipped: {$skippedCount}");
        $this->info("═════════════════════════════════════════");

        if ($dryRun) {
            $this->line("\n🔍 This was a DRY-RUN. Run without --dry-run to actually create records.");
        }
    }
}
