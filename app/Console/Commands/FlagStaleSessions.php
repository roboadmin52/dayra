<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Session;
use Illuminate\Support\Facades\Log;

class FlagStaleSessions extends Command
{
    protected $signature = 'sessions:flag-stale';
    protected $description = 'Find open sessions older than 8 hours and log warnings';

    public function handle()
    {
        $staleSessions = Session::stale(8)->get();

        foreach ($staleSessions as $session) {
            Log::warning("Session #{$session->id} for customer {$session->customer->name} has been open for more than 8 hours.");
            $this->warn("Session #{$session->id} is stale.");
        }
    }
}
