<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateNotificationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:notifications:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the notifications table to remove the maxima.deepofficehub.com domain from the link field.';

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
        $notifications = DB::table('notifications')
            ->get();

        foreach ($notifications as $notification) {
            $data = json_decode($notification->data, true);
            if (isset($data['link'])) {
                $data['link'] = str_replace('https://maxima.deepofficehub.com', '', $data['link']);
            }
            $updatedData = json_encode($data);

            DB::table('notifications')
                ->where('id', $notification->id)
                ->update(['data' => $updatedData]);
        }

        return 0;
    }
}
