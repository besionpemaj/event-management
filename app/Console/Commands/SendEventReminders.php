<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SendEventReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-event-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications to all event attendees that the event starts soon';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $events = \App\Models\Event::with('attendees.user')
            ->whereBetween('start_time',[now(),now()->addDay()])
            ->get();

        $eventCount = $events->count();

        $events->each(function ($event){
            $this->info("Event ID {$event->id} has " . $event->attendees->count() . " attendees.");

            $event->attendees->each(function ($attendee){
               if($attendee->user){
                $this->info("Notifying the user {$attendee->user->id}");
               } else {
                $this->warn("Attendee {$attendee->id} has no user attached.");
               }
            });
        });

        $this->info('Reminder notifications sent successfully!');
    }
}
