<?php

namespace App\Console\Commands\Purge;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;


// Delete Alpha Corp Orders Command

// Description:
//  Deletes ALL Sales Orders and Job Orders (both stored in sales_orders table with
//  category 'sales' or 'service') and their related data for Alpha Corp
//  (organization_id = 9). This includes:
//  - sales_orders (the main orders)
//  - sales_order_items (line items)
//  - order_item_breakdowns (line item breakdowns)
//  - status_flags (status history)
//  - signatories (approval signatories)
//  - media_files (attachments/documents)
//  - categorizables (category links)

// Usage:
//  # Dry run - show what would be deleted (safe, no changes)
//  php artisan maxima:delete-alpha-corp-orders --dry-run

//  # Execute with interactive confirmation prompt
//  php artisan maxima:delete-alpha-corp-orders

//  # Execute without prompt (for scripts/CI)
//  php artisan maxima:delete-alpha-corp-orders --no-interaction

class DeleteAlphaCorpOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:delete-alpha-corp-orders
                            {--dry-run : Show what would be deleted without actually deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete all Sales Orders / Job Orders and related data for Alpha Corp (organization_id = 9)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $organizationId = 9;
        $isDryRun = $this->option('dry-run');

        // Get all sales order IDs for organization_id = 9
        $orderIds = DB::table('sales_orders')
            ->where('organization_id', $organizationId)
            ->pluck('id')
            ->toArray();

        if (empty($orderIds)) {
            $this->info("No sales/job orders found for organization_id = {$organizationId}");
            return Command::SUCCESS;
        }

        $orgName = 'Alpha Corp (org_id=' . $organizationId . ')';

        // Gather counts for all related tables
        $counts = $this->gatherCounts($orderIds);

        // Display summary
        $this->newLine();
        $this->info("=== Deletion Plan for {$orgName} ===");
        $this->table(
            ['Table', 'Records to Delete'],
            [
                ['sales_orders', $counts['orders']],
                ['sales_order_items', $counts['items']],
                ['order_item_breakdowns', $counts['breakdowns']],
                ['status_flags', $counts['statusFlags']],
                ['signatories', $counts['signatories']],
                ['media_files (attachments)', $counts['media']],
                ['categorizables', $counts['categories']],
            ]
        );
        $this->newLine();

        if ($isDryRun) {
            $this->warn('DRY RUN: No data was deleted. Run without --dry-run to execute.');
            return Command::SUCCESS;
        }

        $this->warn("About to delete " . count($orderIds) . " sales/job orders and ALL related data for organization_id = {$organizationId} ({$orgName})");
        $this->warn('This action cannot be undone.');
        $this->newLine();

        if (!$this->confirm('Are you sure you want to proceed?')) {
            $this->info('Operation cancelled.');
            return Command::SUCCESS;
        }

        try {
            DB::beginTransaction();

            $this->info("Deleting related data...");

            // 1. Order item breakdowns (child of sales_order_items) - cascades via FK but do explicitly
            $breakdownsDeleted = DB::table('order_item_breakdowns')
                ->whereIn('sales_order_item_id', function ($query) use ($orderIds) {
                    $query->select('id')->from('sales_order_items')->whereIn('sales_order_id', $orderIds);
                })
                ->delete();
            $this->line("✓ Deleted {$breakdownsDeleted} order item breakdowns");

            // 2. Sales order items
            $itemsDeleted = DB::table('sales_order_items')
                ->whereIn('sales_order_id', $orderIds)
                ->delete();
            $this->line("✓ Deleted {$itemsDeleted} order items");

            // 3. Status flags (polymorphic)
            $statusFlagsDeleted = DB::table('status_flags')
                ->where('flaggable_type', 'App\Models\Inflows\SalesOrder')
                ->whereIn('flaggable_id', $orderIds)
                ->delete();
            $this->line("✓ Deleted {$statusFlagsDeleted} status flags");

            // 4. Signatories (polymorphic via signatoryable)
            $signatoriesDeleted = DB::table('signatories')
                ->where('signatoryable_type', 'App\Models\Inflows\SalesOrder')
                ->whereIn('signatoryable_id', $orderIds)
                ->delete();
            $this->line("✓ Deleted {$signatoriesDeleted} signatories");

            // 5. Media files / attachments (polymorphic via mediable)
            $mediaDeleted = DB::table('media_files')
                ->where('mediable_type', 'App\Models\Inflows\SalesOrder')
                ->whereIn('mediable_id', $orderIds)
                ->delete();
            $this->line("✓ Deleted {$mediaDeleted} media files/attachments");

            // 6. Categories (polymorphic through categorizables)
            $categoryableIds = DB::table('categorizables')
                ->where('categorizable_type', 'App\Models\Inflows\SalesOrder')
                ->whereIn('categorizable_id', $orderIds)
                ->pluck('id')
                ->toArray();
            if (!empty($categoryableIds)) {
                $categoriesDeleted = DB::table('categorizables')->whereIn('id', $categoryableIds)->delete();
                $this->line("✓ Deleted {$categoriesDeleted} category links");
            }

            // 7. Finally, delete the sales orders themselves
            $ordersDeleted = DB::table('sales_orders')->whereIn('id', $orderIds)->delete();
            $this->line("✓ Deleted {$ordersDeleted} sales/job orders");

            DB::commit();

            $this->newLine();
            $this->info("Deletion completed successfully!");
            $this->info("Organization: {$orgName} (ID: {$organizationId})");
            $this->info("Sales/Job Orders deleted: {$ordersDeleted}");

            return Command::SUCCESS;

        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error("An error occurred: {$e->getMessage()}");
            $this->error("Stack trace: {$e->getTraceAsString()}");
            return Command::FAILURE;
        }
    }

    /**
     * Gather counts for all tables that would be affected.
     */
    private function gatherCounts(array $orderIds): array
    {
        // Sales order items
        $itemIds = DB::table('sales_order_items')
            ->whereIn('sales_order_id', $orderIds)
            ->pluck('id')
            ->toArray();

        // Order item breakdowns
        $breakdowns = 0;
        if (!empty($itemIds)) {
            $breakdowns = DB::table('order_item_breakdowns')
                ->whereIn('sales_order_item_id', $itemIds)
                ->count();
        }

        // Status flags
        $statusFlags = DB::table('status_flags')
            ->where('flaggable_type', 'App\Models\Inflows\SalesOrder')
            ->whereIn('flaggable_id', $orderIds)
            ->count();

        // Signatories
        $signatories = DB::table('signatories')
            ->where('signatoryable_type', 'App\Models\Inflows\SalesOrder')
            ->whereIn('signatoryable_id', $orderIds)
            ->count();

        // Media files
        $media = DB::table('media_files')
            ->where('mediable_type', 'App\Models\Inflows\SalesOrder')
            ->whereIn('mediable_id', $orderIds)
            ->count();

        // Categories
        $categories = DB::table('categorizables')
            ->where('categorizable_type', 'App\Models\Inflows\SalesOrder')
            ->whereIn('categorizable_id', $orderIds)
            ->count();

        // Items
        $items = count($itemIds);

        return [
            'orders' => count($orderIds),
            'items' => $items,
            'breakdowns' => $breakdowns,
            'statusFlags' => $statusFlags,
            'signatories' => $signatories,
            'media' => $media,
            'categories' => $categories,
        ];
    }
}
