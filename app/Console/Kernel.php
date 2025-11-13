<?php

namespace App\Console;

use App\Console\Commands\BreakPromiseCommand;
use App\Console\Commands\DisableBrokenPromisesCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\SendMessages;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\QuotaPromiseCommand::class,
        Commands\BreakPromiseCommand::class,
        Commands\DisableBrokenPromisesCommand::class,
        Commands\SendMessages::class,
        Commands\CreateDoctorProcedureRelationCommand::class,
        Commands\SendEmailsConfirmations::class,
        Commands\SyncSchedulesCommand::class,
        Commands\RetryPendingCancellations::class

    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('interest:arrears')->dailyAt('06:00');
        // $schedule->command('promises:break')->monthlyOn(1, '00:00');
        // $schedule->command('promises:disable')->monthlyOn(1, '00:00');
        $schedule->command('send:message')->daily();
        $schedule->command('sendEmails:confirmations')->twiceDaily(0, 12);
        //$schedule->command('sync:schedules')->dailyAt('00:00');
        $schedule->command('pending:cancellations')->everyMinute();
        $schedule->command('schedules:release-temporal')->everyMinute();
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
