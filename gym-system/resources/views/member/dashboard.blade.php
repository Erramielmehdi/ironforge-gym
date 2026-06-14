@extends('layouts.app')
@section('title', 'My Dashboard')

@push('styles')
<style>
    .member-hero {
        background: linear-gradient(135deg, #111 0%, rgba(107,114,128,.12) 100%);
        border-bottom: 1px solid #1a1a1a;
        padding: 48px 0 36px;
    }
    .stat-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 4px;
        padding: 24px;
        height: 100%;
        transition: border-color .2s;
    }
    .stat-card:hover { border-color: #bbb; }
    .stat-label { font-size: .68rem; letter-spacing: 2.5px; color: #ccc; text-transform: uppercase; font-weight: 700; margin-bottom: 8px; }
    .stat-value { font-family: 'Bebas Neue', cursive; font-size: 2.2rem; color: #fff; line-height: 1; }
    .stat-sub { font-size: .8rem; color: #ddd; margin-top: 6px; font-family: Inter; }
    .section-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 4px;
        overflow: hidden;
    }
    .section-header {
        padding: 18px 24px;
        border-bottom: 1px solid #1a1a1a;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .section-title { font-family: 'Bebas Neue', cursive; font-size: 1.1rem; letter-spacing: 2px; color: #fff; margin: 0; }
    .badge-active   { background: rgba(40,167,69,.15); color: #66bb6a; border: 1px solid rgba(40,167,69,.3); padding: 3px 12px; border-radius: 20px; font-size: .75rem; font-weight: 700; letter-spacing: 1px; }
    .badge-expired  { background: rgba(156,163,175,.12); color: var(--red); border: 1px solid rgba(156,163,175,.3); padding: 3px 12px; border-radius: 20px; font-size: .75rem; font-weight: 700; letter-spacing: 1px; }
    .badge-pending  { background: rgba(255,214,10,.1); color: var(--gold); border: 1px solid rgba(255,214,10,.3); padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; }
    .badge-paid     { background: rgba(40,167,69,.12); color: #66bb6a; border: 1px solid rgba(40,167,69,.3); padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; }
    .badge-failed   { background: rgba(156,163,175,.12); color: var(--red); border: 1px solid rgba(156,163,175,.3); padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; }
    .progress-bar-track { background: #1a1a1a; border-radius: 4px; height: 6px; overflow: hidden; }
    .progress-bar-fill  { background: var(--red); height: 100%; border-radius: 4px; transition: width .6s ease; }
    .payment-row { padding: 14px 24px; border-bottom: 1px solid #0f0f0f; display: flex; align-items: center; justify-content: space-between; }
    .payment-row:last-child { border-bottom: none; }
    .plan-feature { display: flex; align-items: center; gap: 8px; padding: 6px 0; font-size: .9rem; color: #ddd; font-family: Inter; }
    .plan-feature i { color: var(--red); font-size: .85rem; }
    .empty-state { padding: 40px 24px; text-align: center; color: #ccc; }
    .empty-state i { font-size: 2.5rem; margin-bottom: 12px; display: block; }
    @media (max-width: 767px) {
        .member-hero { padding: 28px 0 24px; }
        .member-hero h1 { font-size: 1.6rem !important; }
        .payment-row { flex-direction: column; align-items: flex-start; gap: 6px; padding: 14px 16px; }
        .stat-value { font-size: 1.8rem; }
    }
</style>
@endpush

@section('content')

{{-- Hero --}}
<div class="member-hero">
    <div class="container">
        <div class="d-flex align-items-center gap-4">
            @if($member->profile_photo)
                <img src="{{ Storage::url($member->profile_photo) }}" style="width:64px; height:64px; border-radius:50%; object-fit:cover; border:2px solid var(--red); flex-shrink:0;">
            @else
                <div style="width:64px; height:64px; background:rgba(156,163,175,.15); border:2px solid rgba(156,163,175,.3); border-radius:50%; display:flex; align-items:center; justify-content:center; font-family:'Bebas Neue',cursive; font-size:1.6rem; color:var(--red); flex-shrink:0;">
                    {{ strtoupper(substr($member->full_name, 0, 1)) }}
                </div>
            @endif
            <div style="flex:1;">
                <h1 style="font-size:2.2rem; margin:0; color:#fff;">{{ strtoupper($member->full_name) }}</h1>
                <p style="color: #ccc; margin:4px 0 0; font-family:Inter; font-size:.9rem;">
                    <i class="bi bi-envelope me-1"></i>{{ $member->email }}
                    @if($member->phone)
                        &nbsp;·&nbsp;<i class="bi bi-telephone me-1"></i>{{ $member->phone }}
                    @endif
                </p>
            </div>
            <a href="{{ route('member.profile.edit') }}" style="border:1px solid #333; color:#ccc; border-radius:6px; padding:8px 18px; text-decoration:none; font-size:.82rem; font-family:Inter; transition:all .2s;" onmouseover="this.style.borderColor='var(--red)';this.style.color='var(--red)'" onmouseout="this.style.borderColor='#333';this.style.color='#888'">
                <i class="bi bi-pencil me-1"></i> Edit Profile
            </a>
        </div>
    </div>
</div>

<div class="container" style="padding: 36px 12px;">

    {{-- Stat cards --}}
    @php
        $sub = $member->activeSubscription;
        $plan = $sub?->membershipPlan;
        $daysLeft = $sub ? $sub->daysRemaining() : 0;
        $totalDays = $plan ? $plan->duration_days : 1;
        $progress = $sub ? max(0, min(100, round(($daysLeft / $totalDays) * 100))) : 0;
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Membership</div>
                <div class="stat-value" style="font-size:1.4rem; color:{{ $plan ? 'var(--red)' : '#444' }}">
                    {{ $plan ? strtoupper($plan->name) : 'NONE' }}
                </div>
                <div class="stat-sub">Current plan</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Days Left</div>
                <div class="stat-value" style="color:{{ $daysLeft > 7 ? '#fff' : 'var(--red)' }}">{{ $daysLeft }}</div>
                <div class="stat-sub">Until expiry</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Payments</div>
                <div class="stat-value">{{ $paymentCount }}</div>
                <div class="stat-sub">Total records</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Subscription card --}}
        <div class="col-lg-5">
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title"><i class="bi bi-award me-2" style="color:var(--red);"></i>Membership</h2>
                    @if($sub)
                        <span class="badge-{{ $sub->status }}">{{ strtoupper($sub->status) }}</span>
                    @endif
                </div>
                <div style="padding:24px;">
                    @if($sub && $plan)
                        <div style="margin-bottom:20px;">
                            <div style="font-family:'Bebas Neue',cursive; font-size:1.8rem; color:var(--red);">{{ $plan->name }}</div>
                            <div style="font-family:'Bebas Neue',cursive; font-size:2.5rem; color:#fff; line-height:1;">{{ number_format($plan->price, 2) }} MAD</div>
                            <div style="font-size:.85rem; color: #ddd; font-family:Inter;">per {{ $plan->duration_days }} days</div>
                        </div>

                        <div style="margin-bottom:16px;">
                            <div class="d-flex justify-content-between mb-1">
                                <span style="font-size:.8rem; color: #ddd; font-family:Inter;">{{ $daysLeft }} days remaining</span>
                                <span style="font-size:.8rem; color: #ddd; font-family:Inter;">{{ $progress }}%</span>
                            </div>
                            <div class="progress-bar-track">
                                <div class="progress-bar-fill" style="width:{{ $progress }}%"></div>
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:20px;">
                            <div style="background:#0a0a0a; border:1px solid #1a1a1a; border-radius:2px; padding:12px;">
                                <div style="font-size:.68rem; letter-spacing:2px; color: #ccc; text-transform:uppercase; font-weight:700;">Start</div>
                                <div style="font-family:'Rajdhani',sans-serif; font-weight:600; color:#ccc; margin-top:4px;">{{ $sub->start_date->format('M d, Y') }}</div>
                            </div>
                            <div style="background:#0a0a0a; border:1px solid #1a1a1a; border-radius:2px; padding:12px;">
                                <div style="font-size:.68rem; letter-spacing:2px; color: #ccc; text-transform:uppercase; font-weight:700;">Expires</div>
                                <div style="font-family:'Rajdhani',sans-serif; font-weight:600; color:{{ $daysLeft < 7 ? 'var(--red)' : '#ccc' }}; margin-top:4px;">{{ $sub->end_date->format('M d, Y') }}</div>
                            </div>
                        </div>

                        @if($plan->features)
                            <div style="border-top:1px solid #1a1a1a; padding-top:16px;">
                                @foreach($plan->features as $feature)
                                <div class="plan-feature">
                                    <i class="bi bi-check-circle-fill"></i>
                                    {{ $feature }}
                                </div>
                                @endforeach
                            </div>
                        @endif
                        <div style="margin-top:16px;">
                            <a href="{{ route('member.subscription.renew') }}" style="display:block; text-align:center; background:rgba(156,163,175,.1); border:1px solid rgba(156,163,175,.25); color:var(--red); border-radius:4px; padding:10px; font-family:'Bebas Neue',cursive; font-size:1rem; letter-spacing:2px; text-decoration:none; transition:background .2s;" onmouseover="this.style.background='rgba(156,163,175,.2)'" onmouseout="this.style.background='rgba(156,163,175,.1)'">
                                <i class="bi bi-arrow-repeat me-1"></i> Renew Membership
                            </a>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="bi bi-credit-card"></i>
                            <p style="color: #ccc; font-family:Inter; font-size:.9rem;">No active membership.<br>
                                <a href="{{ route('member.subscription.renew') }}" style="color:var(--red);">Click here to subscribe</a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right column --}}
        <div class="col-lg-7">

            {{-- Payment history --}}
            <div class="section-card mb-4">
                <div class="section-header">
                    <h2 class="section-title"><i class="bi bi-receipt me-2" style="color:var(--red);"></i>Payment History</h2>
                </div>
                @forelse($member->payments as $payment)
                <div class="payment-row">
                    <div>
                        <div style="font-weight:600; color:#ddd;">
                            {{ number_format($payment->amount, 2) }} MAD
                        </div>
                        <div style="font-size:.8rem; color: #ccc; font-family:Inter;">
                            {{ $payment->payment_date?->format('M d, Y') }}
                            &middot; {{ ucfirst($payment->payment_method) }}
                            @if($payment->reference_number)
                                &middot; #{{ $payment->reference_number }}
                            @endif
                        </div>
                    </div>
                    <span class="badge-{{ $payment->status }}">{{ strtoupper($payment->status) }}</span>
                </div>
                @empty
                <div class="empty-state">
                    <i class="bi bi-receipt"></i>
                    <p style="color: #ccc; font-family:Inter; font-size:.9rem;">No payment records yet.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

</div>
@endsection


