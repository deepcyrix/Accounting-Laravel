<?php

namespace App\Console\Commands;

use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ServiceItem;
use Illuminate\Console\Command;

class PatchInvoiceItems extends Command
{
    protected $signature = 'maxima:patch:invoice-items';

    protected $description = 'Patch invoice items to set service items id';

    public function handle()
    {
        $invoiceItems = InvoiceItem::all();

        foreach ($invoiceItems as $item) {
            if ($this->isNumericInteger($item->item)) {
                $item->service_item_id = $item->item;
                $serviceItem = ServiceItem::find($item->service_item_id);

                if ($serviceItem) {
                    $item->item = $serviceItem->name;
                }

                $item->save();
            }
        }

        $this->info('Invoice Items patch completed!');
    }

    /**
     * Determine if a value is a numeric integer.
     *
     * @param mixed $value
     * @return bool
     */
    private function isNumericInteger($value)
    {
        return is_numeric($value) && (is_int($value) || (is_string($value) && ctype_digit($value)));
    }
}
