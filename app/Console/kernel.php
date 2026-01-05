<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\LaporanDonasi;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // Scheduler laporan donasi
        $schedule->command('report:donasi --type=monthly')
            ->monthlyOn(date('t'), '23:59');

        $schedule->command('report:donasi --type=yearly')
            ->yearlyOn(12, 31, '23:59');
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
