<?php

namespace App\Console\Commands\OneTimeUse;

use App\Models\Inflows\Invoice;
use Illuminate\Console\Command;

class MigrateInvoicePublicNoteToCodeOptional extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:migrate-code-optional';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move Invoice public_note HTML into code_optional';

    public function handle()
    {
        $count = 0;

        Invoice::whereNotNull('public_notes')
            ->where('organization_id', 22)
            ->where('public_notes', '!=', '')
            ->chunkById(200, function ($invoices) use (&$count) {

                foreach ($invoices as $invoice) {

                    // Remove HTML tags and decode HTML entities
                    $code = trim(html_entity_decode(strip_tags($invoice->public_notes)));

                    if ($code === '') {
                        continue;
                    }

                    $invoice->update([
                        'code_optional' => $code,
                        'public_notes' => null,
                    ]);

                    $count++;
                }
            });

        $this->info("Updated {$count} invoices.");

        return self::SUCCESS;
    }
}