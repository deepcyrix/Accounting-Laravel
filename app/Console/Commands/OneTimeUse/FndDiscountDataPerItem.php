<?php

namespace App\Console\Commands\OneTimeUse;

use App\Models\Inflows\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FndDiscountDataPerItem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:fnd-discount-data-per-item {--organization=22 : Organization ID to process}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill invoice item discount data from legacy invoice discounts for a specific organization';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $organizationId = (int) $this->option('organization');

        if ($organizationId <= 0) {
            $this->error('A valid organization id is required.');

            return self::FAILURE;
        }

        $processedInvoices = 0;
        $createdDiscountItems = 0;
        $updatedInvoiceItems = 0;
        $updatedSubtotals = 0;

        DB::transaction(function () use ($organizationId, &$processedInvoices, &$createdDiscountItems, &$updatedInvoiceItems, &$updatedSubtotals) {
            Invoice::query()
                ->where('organization_id', $organizationId)
                ->whereHas('discounts')
                ->with(['invoiceItems', 'discounts'])
                ->chunkById(200, function ($invoices) use (&$processedInvoices, &$createdDiscountItems, &$updatedInvoiceItems, &$updatedSubtotals) {
                    foreach ($invoices as $invoice) {
                        $invoiceItems = $invoice->invoiceItems;

                        if ($invoiceItems->isEmpty()) {
                            continue;
                        }

                        foreach ($invoice->discounts as $discount) {
                            $discountAmount = (float) $discount->amount;

                            if ($discountAmount <= 0) {
                                continue;
                            }

                            foreach ($invoiceItems as $invoiceItem) {
                                $discountItem = $invoiceItem->discountItems()->firstOrCreate(
                                    [
                                        'type' => 'amount',
                                        'document_type' => 'regular_discount',
                                        'amount' => $discountAmount,
                                    ],
                                    [
                                        'value' => $discountAmount,
                                    ]
                                );

                                if ($discountItem->wasRecentlyCreated) {
                                    $createdDiscountItems++;
                                }
                            }
                        }

                        foreach ($invoiceItems as $invoiceItem) {
                            $itemDiscountTotal = round((float) $invoiceItem->discountItems()->sum('amount'), 2);
                            $adjustedSubtotal = round((float) $invoiceItem->subtotal - $itemDiscountTotal, 2);

                            $needsUpdate = false;

                            if ((float) $invoiceItem->discount !== $itemDiscountTotal) {
                                $invoiceItem->discount = $itemDiscountTotal;
                                $needsUpdate = true;
                            }

                            if ((float) $invoiceItem->subtotal !== $adjustedSubtotal) {
                                $invoiceItem->subtotal = $adjustedSubtotal;
                                $needsUpdate = true;
                            }

                            if ($needsUpdate) {
                                $invoiceItem->save();
                                $updatedInvoiceItems++;
                                $updatedSubtotals++;
                            }
                        }

                        $processedInvoices++;
                    }
                });
        });

        $this->info("Processed {$processedInvoices} invoices for organization {$organizationId}.");
        $this->info("Created {$createdDiscountItems} discount items and updated {$updatedInvoiceItems} invoice item discounts.");
        $this->info("Adjusted {$updatedSubtotals} invoice item subtotals.");

        return self::SUCCESS;
    }
}
