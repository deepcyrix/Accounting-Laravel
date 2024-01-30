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
        // $schedule->command('User:Permanent-Delete')->monthly();
        // $schedule->command('bank-balances:create')
        //      ->dailyAt('05:00');

        // $schedule->command('maxima:due-dates 2')->dailyAt('00:00'); // Schedule in 2 days due
        // $schedule->command('maxima:due-dates 1')->dailyAt('00:00'); // Schedule in tommorow due
        // $schedule->command('maxima:due-dates 0')->dailyAt('00:00'); // Schedule in today due
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');
        $this->load(__DIR__ . '/Commands/Banking');
        $this->load(__DIR__ . '/Commands/Checks');
        $this->load(__DIR__ . '/Commands/Media');

        require base_path('routes/console.php');
    }
}
