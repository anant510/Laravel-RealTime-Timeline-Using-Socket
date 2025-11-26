<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Event;
use App\Events\TimelineReached;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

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
         // Run this closure every minute
        $schedule->call(function () {
            $now = Carbon::now();
            $day = strtolower($now->format('l')); // sunday, monday...
            $time = $now->format('H:i'); // e.g., 06:30

            // Fetch events for this user and current time
            $events = Event::where('day_of_week', $day)
                        ->where('time', $time)
                        ->with('user')
                        ->get();

            foreach ($events as $event) {
                // Broadcast the TimelineReached event
                broadcast(new TimelineReached(
                    "Your event '{$event->title}' is happening now!",
                    $event->id,
                    $event->user_id
                ));

                // Optional: send a stored notification
                // $event->user->notify(new \App\Notifications\TimelineEventReached(
                //     "Your event '{$event->title}' is happening now!"
                // ));
            }

            // Optional: log for debugging
            Log::info('Scheduler ran at ' . $now->toDateTimeString() . ', events: ' . $events->count());
        })->everyMinute();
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
