<?php

namespace App\Console;

use Carbon\Carbon;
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

        $schedule->command('maxima:due-dates 7')->dailyAt('00:00'); // Schedule in 7 days due
        $schedule->command('maxima:due-dates 3')->dailyAt('00:00'); // Schedule in 2 days due
        $schedule->command('maxima:due-dates 1')->dailyAt('00:00'); // Schedule in tommorow due
        $schedule->command('maxima:due-dates 0')->dailyAt('00:00'); // Schedule in today due

        $schedule->command('maxima:friendly-reminder 0')->monthly()->at('00:00');
        $schedule->command('maxima:friendly-reminder 1')->dailyAt('00:00')->when(function () {
            return Carbon::now()->isSameDay(Carbon::now()->endOfMonth()->subDays(1));
        });
        $schedule->command('maxima:friendly-reminder 3')->dailyAt('00:00')->when(function () {
            return Carbon::now()->isSameDay(Carbon::now()->endOfMonth()->subDays(3));
        });
        $schedule->command('maxima:friendly-reminder 7')->dailyAt('00:00')->when(function () {
            return Carbon::now()->isSameDay(Carbon::now()->endOfMonth()->subDays(7));
        });

        // $schedule->command('maxima:flush-temporary-files 15')->dailyAt('00:00');

        //Daily optimize
        $schedule->command('optimize:clear')->dailyAt('00:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');
        $this->load(__DIR__ . '/Commands/Notification');
        $this->load(__DIR__ . '/Commands/Banking');
        $this->load(__DIR__ . '/Commands/Checks');
        $this->load(__DIR__ . '/Commands/Media');

        require base_path('routes/console.php');
    }
}
