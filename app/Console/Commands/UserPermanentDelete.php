<?php

namespace App\Console\Commands;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UserPermanentDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:permanent-delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'deletes the archived users permanently in 1 month';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $carbon = Carbon::now()->subMonth()->toDateTimeString();
        $users = User::onlyTrashed()->where('deleted_at', '<=', $carbon)->get();
        foreach ($users as $user) {
            $user->forceDelete();
        }
    }
}
