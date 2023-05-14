<?php

namespace App\Console\Commands;

use App\Models\Organization;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SyncLogosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:logos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync logos and icons from overflow';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $organizations = Organization::all();
        foreach ($organizations as $organization) {
            $logoPath = public_path(ltrim($organization->logo, '/'));

            if (!File::exists($logoPath)) {
                $overflowUrl = config('solarflow.primecc_url') . '/' . $organization->logo;

                $fileContents = file_get_contents($overflowUrl);

                if ($fileContents !== false) {
                    Storage::disk('public')->put($organization->logo, $fileContents);
                }
            }

            $iconPath = public_path(ltrim($organization->icon_logo, '/'));

            if (!File::exists($logoPath)) {
                $overflowUrl = config('solarflow.primecc_url') . '/' . $organization->icon_logo;

                $fileContents = file_get_contents($overflowUrl);

                if ($fileContents !== false) {
                    Storage::disk('public')->put($organization->icon_logo, $fileContents);
                }
            }
        }

        $this->info('Logos sync completed successfully.');
    }
}
