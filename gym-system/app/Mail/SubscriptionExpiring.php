<?php

namespace App\Mail;

use App\Models\Member;
use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionExpiring extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Member $member, public Subscription $subscription) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your IronForge Membership Expires Soon');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.subscription-expiring');
    }
}
