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
        // $schedule->command('remarketing:rcs')->everyFifteenMinutes();
        // $schedule->command('remarketing:interakt')->everyFifteenMinutes();
        // $schedule->command('remarketing:sms')->everyFifteenMinutes();
        $schedule->command('appointmentReminder:interakt')->everyFifteenMinutes();
        $schedule->command('detailsVerificationReminder:interakt')->everyFifteenMinutes();
        $schedule->command('verification-ohk:interakt')->everyFifteenMinutes();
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
