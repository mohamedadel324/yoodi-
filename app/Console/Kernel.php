<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
$schedule->call(function () {
    \App\Models\User::chunk(100, function ($users) {
        foreach ($users as $user) {
            // Ensure 'today' and 'tomorrow' fields are updated
            $user->update([
                'today' => $user->tommorow,
                'tommorow' => null,
            ]);
            
            // Check if the user's status is 'موقوف مؤقتا' and update 'subscription_end_date'
            if ($user->status === 'موقوف مؤقتا' && $user->subscription_end_date) {
                // Ensure 'subscription_end_date' is a Carbon instance and add one day
                $user->subscription_end_date = \Carbon\Carbon::parse($user->subscription_end_date)->addDay();
                $user->total_paused_duration += 1;
                $user->save();
            }else {
                                $user->total_paused_duration = 0;
                                $user->save();
            }
            if($user->total_paused_duration == 14) {
                $user->delete();
            }
        }
    });
})->everyMinute();


    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
