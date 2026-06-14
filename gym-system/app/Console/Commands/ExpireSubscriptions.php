<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class ExpireSubscriptions extends Command
{
    protected $signature   = 'subscriptions:expire';
    protected $description = 'Mark past-due subscriptions as expired';

    public function handle(): void
    {
        $count = Subscription::where('status', 'active')
            ->whereDate('end_date', '<', now()->toDateString())
            ->update(['status' => 'expired']);

        $this->info("Marked {$count} subscription(s) as expired.");
    }
}
