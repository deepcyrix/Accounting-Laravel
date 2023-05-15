<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SyncAvatarsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:avatars';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync avatars from overflow';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users = User::all();
        foreach ($users as $user) {
            $avatarPath = public_path(ltrim($user->avatar, '/'));

            if (!File::exists($avatarPath)) {
                $overflowUrl = config('solarflow.primecc_url') . '/' . $user->avatar;
                $fileContents = file_get_contents($overflowUrl);

                if ($fileContents !== false) {
                    Storage::disk('public')->put($user->avatar, $fileContents);
                }
            }
        }

        $this->info('avatars sync completed successfully.');
    }
}
