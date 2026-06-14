@extends('layouts.admin')
@section('title', 'Dashboard')

@push('styles')
<style>
    .revenue-bar { height: 6px; background: rgba(156,163,175,.15); border-radius: 3px; margin-top: 6px; overflow: hidden; }
    .revenue-bar-fill { height: 100%; background: var(--red); border-radius: 3px; transition: width 1s ease; }
    .expiring-row { background: rgba(255,193,7,.04); border-left: 2px solid #ffc107; }
</style>
@endpush

@section('content')

<!-- STAT CARDS -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card blue">
            <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value">{{ $totalMembers }}</div>
            <div class="stat-label">Total Members</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card green">
            <div class="stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
            <div class="stat-value">{{ $activeSubscriptions }}</div>
            <div class="stat-label">Active Subscriptions</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-x-circle-fill"></i></div>
            <div class="stat-value">{{ $expiredSubscriptions }}</div>
            <div class="stat-label">Expired Subscriptions</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card gold">
            <div class="stat-icon gold"><i class="bi bi-currency-dollar"></i></div>
            <div class="stat-value">{{ number_format($monthlyRevenue, 0) }} MAD</div>
            <div class="stat-label">This Month's Revenue</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Revenue Chart -->
    <div class="col-xl-8">
        <div class="card-dark">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-bar-chart-fill me-2" style="color:var(--red);"></i> Revenue — Last 6 Months</span>
                <span style="font-size:.75rem; color: #ccc; font-family:Inter; font-weight:400;">{{ number_format(collect($revenueChart)->sum('amount'), 2) }} MAD total</span>
            </div>
            <div class="card-body">
                @php $maxRev = collect($revenueChart)->max('amount') ?: 1; @endphp
                <div class="d-flex align-items-end gap-3" style="height:160px;">
                    @foreach($revenueChart as $r)
                    @php $pct = ($r['amount'] / $maxRev) * 100; @endphp
                    <div class="flex-fill text-center d-flex flex-column justify-content-end" style="height:100%;">
                        <div style="font-size:.7rem; color: #ccc; margin-bottom:4px; font-family:Inter;">{{ number_format($r['amount'], 0) }} MAD</div>
                        <div style="background: linear-gradient(to top, var(--red), rgba(156,163,175,.4)); border-radius:3px 3px 0 0; height:{{ max(4, $pct) }}%; min-height:4px; transition:height 1s ease;"></div>
                        <div style="font-size:.68rem; color: #ccc; margin-top:8px; font-family:Inter;">{{ $r['month'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="col-xl-4">
        <div class="card-dark h-100">
            <div class="card-header"><i class="bi bi-activity me-2" style="color:var(--red);"></i> Quick Stats</div>
            <div class="card-body d-flex flex-column gap-3">
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.82rem; color:#ccc;">Active Rate</span>
                        <span style="font-size:.82rem; color:#fff; font-weight:600;">
                            @php $rate = $totalMembers > 0 ? round(($activeSubscriptions / $totalMembers) * 100) : 0; @endphp
                            {{ $rate }}%
                        </span>
                    </div>
                    <div class="revenue-bar"><div class="revenue-bar-fill" style="width:{{ $rate }}%;"></div></div>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border);">
                    <span style="color:#ccc; font-size:.85rem;"><i class="bi bi-clock-history me-2" style="color:#ffc107;"></i>Pending Payments</span>
                    <span class="badge-pending">{{ $pendingPayments }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border);">
                    <span style="color:#ccc; font-size:.85rem;"><i class="bi bi-alarm me-2" style="color:var(--red);"></i>Expiring This Week</span>
                    <span class="badge-expired">{{ $expiringThisWeek->count() }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <span style="color:#ccc; font-size:.85rem;"><i class="bi bi-check-circle me-2" style="color:#4caf50;"></i>Active Members</span>
                    <span class="badge-active">{{ $activeSubscriptions }}</span>
                </div>
                <a href="{{ route('admin.members.create') }}" class="btn btn-red mt-auto" style="font-family:'Bebas Neue',cursive; letter-spacing:1px;">
                    <i class="bi bi-person-plus me-2"></i> Add New Member
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Members -->
    <div class="col-xl-7">
        <div class="card-dark">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people me-2" style="color:var(--red);"></i> Recent Members</span>
                <a href="{{ route('admin.members.index') }}" style="font-size:.75rem; color:var(--red); text-decoration:none; font-family:Inter;">View All →</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-dark-custom mb-0">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMembers as $member)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:32px; height:32px; background:rgba(156,163,175,.15); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--red); font-size:.8rem; flex-shrink:0;">
                                        {{ strtoupper(substr($member->full_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:600; color:#ddd; font-size:.88rem;">{{ $member->full_name }}</div>
                                        <div style="font-size:.72rem; color: #ccc;">{{ $member->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="color:#ccc; font-size:.82rem;">{{ $member->activeSubscription?->membershipPlan?->name ?? '—' }}</td>
                            <td>
                                @if($member->activeSubscription)
                                    <span class="badge-active">Active</span>
                                @else
                                    <span class="badge-expired">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.members.show', $member) }}" style="color: #ccc; font-size:.8rem; text-decoration:none;" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center; color: #ccc; padding:30px;">No members yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Payments -->
    <div class="col-xl-5">
        <div class="card-dark">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-credit-card me-2" style="color:var(--red);"></i> Recent Payments</span>
                <a href="{{ route('admin.payments.index') }}" style="font-size:.75rem; color:var(--red); text-decoration:none; font-family:Inter;">View All →</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-dark-custom mb-0">
                    <thead>
                        <tr><th>Member</th><th>Amount</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                        <tr>
                            <td style="font-size:.85rem; color:#ccc;">{{ $payment->member?->full_name ?? '—' }}</td>
                            <td style="font-size:.85rem; color:#fff; font-weight:600;">{{ number_format($payment->amount, 2) }} MAD</td>
                            <td>
                                @if($payment->status === 'paid')
                                    <span class="badge-active">Paid</span>
                                @elseif($payment->status === 'pending')
                                    <span class="badge-pending">Pending</span>
                                @else
                                    <span class="badge-expired">Failed</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" style="text-align:center; color: #ccc; padding:24px;">No payments.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if($expiringThisWeek->count())
<div class="card-dark mt-4">
    <div class="card-header"><i class="bi bi-alarm me-2" style="color:#ffc107;"></i> Expiring This Week</div>
    <div class="card-body p-0">
        <table class="table table-dark-custom mb-0">
            <thead><tr><th>Member</th><th>Plan</th><th>Expires</th><th>Days Left</th><th></th></tr></thead>
            <tbody>
                @foreach($expiringThisWeek as $sub)
                <tr class="expiring-row">
                    <td style="color:#ddd; font-size:.88rem;">{{ $sub->member->full_name }}</td>
                    <td style="color:#ccc; font-size:.82rem;">{{ $sub->membershipPlan->name }}</td>
                    <td style="color:#ffc107; font-size:.82rem;">{{ $sub->end_date->format('M d, Y') }}</td>
                    <td><span class="badge-pending">{{ $sub->daysRemaining() }} days</span></td>
                    <td><a href="{{ route('admin.members.show', $sub->member) }}" class="btn btn-sm btn-outline-red" style="font-size:.72rem; padding:3px 10px;">Renew</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection


