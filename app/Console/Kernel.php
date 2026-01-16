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
        $schedule->command('email:bondelivraison')->dailyAt('22:55');
        // month 
        $schedule->command('email:facture')->monthlyOn(1, '13:00');
        // $schedule->command('email:facture')->dailyAt('12:55');
        // month 

        $schedule->command('email:send-friday')->saturdays()->at('22:50');
        //
        ///////// $schedule->command('email:send-friday')->wednesdays()->at('12:25');

        // Tâche planifiée pour chaque dimanche à 9h00
        $schedule->command('email:send-sunday')->sundays()->at('22:50');
        //
        ///// $schedule->command('email:send-sunday')->wednesdays()->at('13:16');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
