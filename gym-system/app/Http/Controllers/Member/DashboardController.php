<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user   = auth()->user();
        $member = $user->member;

        if (! $member) {
            return redirect()->route('home')
                ->with('error', 'No member profile found. Please contact the gym.');
        }

        $paymentCount = $member->payments()->count();

        $member->load([
            'activeSubscription.membershipPlan',
            'subscriptions.membershipPlan',
            'payments' => fn ($q) => $q->latest()->take(5),
        ]);

        return view('member.dashboard', compact('member', 'paymentCount'));
    }
}
