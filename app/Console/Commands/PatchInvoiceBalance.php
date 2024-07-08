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
            $invoice->balance = $invoice->total - $invoice->ptd;
            $invoice->save();
            $this->info("Invoice $invoice->code ptd updated!");
        }
        $this->info('Invoice Items patch completed!');
    }
}
