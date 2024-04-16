<?php

namespace App\Console\Commands;

use App\Models\Organization;
use App\Models\Inflows\SalesOrder;
use Illuminate\Console\Command;


class DuplicateOrganization extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:organization:duplicate {originalCode}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Duplicate an organization with its related entities';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $originalCode = $this->argument('originalCode');
        $originalOrganization = Organization::whereCode($originalCode)->first();

        $duplicatedOrganization = $originalOrganization->replicate();
        $duplicatedOrganization->save();

        $this->info("Organization {$originalOrganization->name} duplicated successfully.");

        SalesOrder::

        // Step 3: Duplicate related entities (Sales Orders, Sales Order Items, Media Files)
        foreach ($originalOrganization->orders as $originalSalesOrder) {
            $duplicatedSalesOrder = $originalSalesOrder->replicate();
            $duplicatedSalesOrder->organization_id = $duplicatedOrganization->id;
            $duplicatedSalesOrder->save();

            foreach ($originalSalesOrder->salesOrderItems as $originalSalesOrderItem) {
                $duplicatedSalesOrderItem = $originalSalesOrderItem->replicate();
                $duplicatedSalesOrderItem->sales_order_id = $duplicatedSalesOrder->id;
                $duplicatedSalesOrderItem->save();
            }

            foreach ($originalSalesOrder->mediaFiles as $originalMediaFile) {
                $duplicatedMediaFile = $originalMediaFile->replicate();
                $duplicatedMediaFile->sales_order_id = $duplicatedSalesOrder->id;
                $duplicatedMediaFile->save();
            }
        }

        $this->info("Organization {$originalOrganization->name} duplicated successfully.");
    }
}
