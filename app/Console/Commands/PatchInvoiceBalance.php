<?php

namespace App\Console\Commands;

use App\Models\Inflows\Invoice;
use Illuminate\Console\Command;

class PatchInvoiceBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:patch:balance';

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
        $invoices = Invoice::all();
        foreach($invoices as $invoice){
            if($invoice->collection_status == 'paid'){
                $invoice->balance = 0;
                $invoice->save();
                $this->info("Invoice $invoice->code balance updated to zero!");
            } else {
                $oldValue = $invoice->balance;
                if($invoice->tax_code_id){
                    $invoice->balance = $invoice->total_lewt - $invoice->ptd;
                    $invoice->save();
                } else {
                    $invoice->balance = $invoice->total - $invoice->ptd;
                    $invoice->save();
                }
                $this->info("Invoice $invoice->code balance updated from $oldValue to $invoice->balance!");
            }
        }
        $this->info('Invoice balances patch completed!');
    }
}
