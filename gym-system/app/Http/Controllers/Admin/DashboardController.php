<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Subscription;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers        = Member::count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();
        $expiredSubscriptions = Subscription::where('status', 'expired')->count();

        $monthlyRevenue = Payment::where('status', 'paid')
            ->whereYear('payment_date', now()->year)
            ->whereMonth('payment_date', now()->month)
            ->sum('amount');

        $recentMembers = Member::with('activeSubscription.membershipPlan')
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = Payment::with('member')
            ->latest()
            ->take(5)
            ->get();

        // Monthly revenue chart data (last 6 months)
        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenueChart[] = [
                'month'  => $month->format('M Y'),
                'amount' => Payment::where('status', 'paid')
                    ->whereYear('payment_date', $month->year)
                    ->whereMonth('payment_date', $month->month)
                    ->sum('amount'),
            ];
        }

        $pendingPayments = Payment::where('status', 'pending')->count();

        $expiringThisWeek = Subscription::where('status', 'active')
            ->whereBetween('end_date', [now(), now()->addDays(7)])
            ->with('member')
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers', 'activeSubscriptions', 'expiredSubscriptions',
            'monthlyRevenue', 'recentMembers', 'recentPayments',
            'revenueChart', 'pendingPayments', 'expiringThisWeek'
        ));
    }
}
