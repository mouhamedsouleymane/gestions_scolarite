<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\VerifierRetardsPaiements::class,
        Commands\SauvegardeAutomatique::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // Vérifier les retards de paiements tous les jours à 9h
        $schedule->command('alertes:retards-paiements')
                 ->dailyAt('09:00')
                 ->withoutOverlapping();

        // Sauvegarde automatique tous les dimanches à 2h du matin
        $schedule->command('backup:database', ['--keep' => 7])
                 ->weeklyOn(0, '02:00')
                 ->withoutOverlapping();

        // Nettoyer le cache tous les jours à minuit
        $schedule->command('cache:clear')
                 ->daily()
                 ->withoutOverlapping();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}