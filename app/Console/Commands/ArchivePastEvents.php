<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;

class ArchivePastEvents extends Command
{
    protected $signature = 'events:summary';

    protected $description = 'Display a daily summary of upcoming and past school events';

    public function handle(): int
    {
        $total = Event::count();
        $upcoming = Event::where('event_date', '>=', now())->count();
        $past = Event::where('event_date', '<', now())->count();

        $this->info('=== EventHub Daily Event Summary ===');
        $this->line("Total Events:    {$total}");
        $this->line("Upcoming Events: {$upcoming}");
        $this->line("Past Events:     {$past}");

        return Command::SUCCESS;
    }
}