<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('sync:logos')->dailyAt('8:00');
        $schedule->command('Query:Follow-Up-Email')->dailyAt('8:00');
        $schedule->command('User:Permanent-Delete')->monthly();
        $schedule->command('bank-balances:create')
             ->dailyAt('05:00');
        // $schedule->command('Query:followup-confirmation --force')->dailyAt('17:23')->timezone('Asia/Singapore');
        // $schedule->command('Query:followup-confirmation')->hourly();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
