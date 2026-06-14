<?php

namespace App\Console\Commands;

use App\Mail\SubscriptionExpiring;
use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendExpiryReminders extends Command
{
    protected $signature   = 'subscriptions:remind';
    protected $description = 'Email members whose membership expires in 7 days';

    public function handle(): void
    {
        $subscriptions = Subscription::with(['member', 'membershipPlan'])
            ->where('status', 'active')
            ->whereDate('end_date', now()->addDays(7)->toDateString())
            ->get();

        foreach ($subscriptions as $sub) {
            if (! $sub->member?->email) {
                continue;
            }

            try {
                Mail::to($sub->member->email)->send(new SubscriptionExpiring($sub->member, $sub));
                $this->info("Reminder sent to {$sub->member->email}");
            } catch (\Exception $e) {
                $this->warn("Failed for {$sub->member->email}: {$e->getMessage()}");
            }
        }

        $this->info("Done. {$subscriptions->count()} reminder(s) processed.");
    }
}
