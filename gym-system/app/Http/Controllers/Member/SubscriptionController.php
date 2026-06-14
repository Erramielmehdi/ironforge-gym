<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Mail\PaymentConfirmation;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    public function showRenew()
    {
        $member = auth()->user()->member;
        $plans  = MembershipPlan::where('is_active', true)->orderBy('price')->get();

        return view('member.subscription.renew', compact('member', 'plans'));
    }

    public function showCard(Request $request)
    {
        $request->validate(['membership_plan_id' => 'required|exists:membership_plans,id']);

        $member = auth()->user()->member;
        $plan   = MembershipPlan::findOrFail($request->membership_plan_id);

        $currentSub = $member->activeSubscription;
        $startDate  = ($currentSub && !$currentSub->isExpired())
            ? $currentSub->end_date->addDay()->toDateString()
            : now()->toDateString();
        $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $plan->duration_days . ' days'));

        $member->subscriptions()->where('status', 'active')->update(['status' => 'expired']);

        $subscription = Subscription::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date'         => $startDate,
            'end_date'           => $endDate,
            'status'             => 'pending',
        ]);

        $payment = Payment::create([
            'member_id'       => $member->id,
            'subscription_id' => $subscription->id,
            'amount'          => $plan->price,
            'status'          => 'pending',
            'payment_method'  => 'card',
            'payment_date'    => now()->toDateString(),
        ]);

        return view('member.subscription.card_payment', compact('plan', 'subscription', 'payment'));
    }

    public function processCard(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'payment_id'      => 'required|exists:payments,id',
        ]);

        $member       = auth()->user()->member;
        $subscription = Subscription::where('id', $request->subscription_id)
                            ->where('member_id', $member->id)->firstOrFail();
        $payment      = Payment::where('id', $request->payment_id)
                            ->where('member_id', $member->id)->firstOrFail();

        $subscription->update(['status' => 'active']);
        $payment->update(['status' => 'paid']);

        $plan = $subscription->membershipPlan;

        try {
            Mail::to($member->email)->send(new PaymentConfirmation($member, $payment));
        } catch (\Exception) {}

        return redirect()->route('member.dashboard')
            ->with('success', "Payment successful! Your {$plan->name} membership is active until " . $subscription->end_date->format('M d, Y') . '.');
    }

    public function renew(Request $request)
    {
        $member = auth()->user()->member;

        $validated = $request->validate([
            'membership_plan_id' => ['required', 'exists:membership_plans,id'],
        ]);

        $plan = MembershipPlan::findOrFail($validated['membership_plan_id']);

        // Start from today, or from the end of the current active sub if it hasn't expired yet
        $currentSub = $member->activeSubscription;
        $startDate  = ($currentSub && ! $currentSub->isExpired())
            ? $currentSub->end_date->addDay()->toDateString()
            : now()->toDateString();

        $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $plan->duration_days . ' days'));

        // Mark old active subscriptions as expired
        $member->subscriptions()->where('status', 'active')->update(['status' => 'expired']);

        $subscription = Subscription::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date'         => $startDate,
            'end_date'           => $endDate,
            'status'             => 'active',
        ]);

        Payment::create([
            'member_id'       => $member->id,
            'subscription_id' => $subscription->id,
            'amount'          => $plan->price,
            'status'          => 'pending',
            'payment_method'  => 'cash',
            'payment_date'    => now()->toDateString(),
        ]);

        try {
            Mail::to($member->email)->send(new PaymentConfirmation($member, Payment::where('subscription_id', $subscription->id)->first()));
        } catch (\Exception) {}

        return redirect()->route('member.dashboard')
            ->with('success', "Your {$plan->name} membership has been renewed until " . date('M d, Y', strtotime($endDate)) . '. Please pay at the front desk.');
    }
}
