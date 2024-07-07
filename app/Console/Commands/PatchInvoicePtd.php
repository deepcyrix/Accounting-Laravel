<?php

namespace App\Console\Commands;

use App\Models\Inflows\Invoice;
use Illuminate\Console\Command;

class PatchInvoicePtd extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:patch:ptd';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $invoices = Invoice::categoryWide('progress-billing')
            ->get();
        foreach($invoices as $invoice){
            $collectionAmt = $invoice->histories?->sum('amount');
            if($invoice->tax_code_id){
                if($invoice->ptd > $invoice->total_lewt){
                    $invoice->ptd = $collectionAmt;
                    $invoice->save();
                    $this->info("Invoice $invoice->code ptd updated!");
                }
            }
        }
        $this->info('Invoice Items patch completed!');
    }
}
