@extends('layouts.admin')
@section('title', $member->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-outline-red"><i class="bi bi-pencil me-2"></i> Edit</a>
        <a href="{{ route('admin.members.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px;"><i class="bi bi-arrow-left me-2"></i> Back</a>
    </div>
</div>

<div class="row g-4">
    <!-- Member Card -->
    <div class="col-lg-4">
        <div class="card-dark mb-4">
            <div class="card-body text-center" style="padding:32px;">
                @if($member->profile_photo)
                    <img src="{{ Storage::url($member->profile_photo) }}" style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid var(--red); margin:0 auto 16px; display:block;">
                @else
                    <div style="width:80px; height:80px; background:rgba(156,163,175,.15); border:2px solid rgba(156,163,175,.3); border-radius:50%; display:flex; align-items:center; justify-content:center; font-family:'Bebas Neue',cursive; font-size:2rem; color:var(--red); margin:0 auto 16px;">
                        {{ strtoupper(substr($member->full_name, 0, 1)) }}
                    </div>
                @endif
                <h3 style="color:#fff; font-size:1.4rem; margin-bottom:4px;">{{ $member->full_name }}</h3>
                <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin-bottom:20px;">Member since {{ $member->created_at->format('M Y') }}</p>

                @php $activeSub = $member->activeSubscription; @endphp
                @if($activeSub)
                    <span class="badge-active"><i class="bi bi-check-circle me-1"></i> Active Member</span>
                @else
                    <span class="badge-expired"><i class="bi bi-x-circle me-1"></i> Inactive</span>
                @endif

                <hr style="border-color:#222; margin:24px 0;">
                <div class="d-flex flex-column gap-3 text-start">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <i class="bi bi-envelope" style="color:var(--red); width:16px;"></i>
                        <span style="font-size:.85rem; color:#ddd; font-family:Inter; word-break:break-all;">{{ $member->email }}</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <i class="bi bi-telephone" style="color:var(--red); width:16px;"></i>
                        <span style="font-size:.85rem; color:#ddd; font-family:Inter;">{{ $member->phone }}</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <i class="bi bi-person" style="color:var(--red); width:16px;"></i>
                        <span style="font-size:.85rem; color:#ddd; font-family:Inter;">{{ ucfirst($member->gender) }}, {{ $member->age }} years</span>
                    </div>
                    @if($member->weight)
                    <div style="display:flex; align-items:center; gap:12px;">
                        <i class="bi bi-speedometer" style="color:var(--red); width:16px;"></i>
                        <span style="font-size:.85rem; color:#ddd; font-family:Inter;">{{ $member->weight }} kg</span>
                    </div>
                    @endif
                </div>
                @if($member->notes)
                <hr style="border-color:#222; margin:20px 0;">
                <p style="font-size:.82rem; color: #ccc; font-family:Inter; margin:0; text-align:left; font-style:italic;">{{ $member->notes }}</p>
                @endif
            </div>
        </div>

        @if($activeSub)
        <div class="card-dark">
            <div class="card-header"><i class="bi bi-tag me-2" style="color:var(--red);"></i> Current Plan</div>
            <div class="card-body">
                <div style="font-family:'Bebas Neue',cursive; font-size:1.6rem; color:#fff; margin-bottom:4px;">{{ $activeSub->membershipPlan->name }}</div>
                <div style="font-size:1.4rem; color:var(--red); font-weight:700; margin-bottom:12px;">{{ number_format($activeSub->membershipPlan->price, 2) }} MAD</div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="color: #ccc; font-size:.8rem;">Start</span>
                    <span style="color:#ccc; font-size:.82rem;">{{ $activeSub->start_date->format('M d, Y') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:16px;">
                    <span style="color: #ccc; font-size:.8rem;">Expires</span>
                    <span style="color:#ccc; font-size:.82rem;">{{ $activeSub->end_date->format('M d, Y') }}</span>
                </div>
                @php $daysLeft = $activeSub->daysRemaining(); @endphp
                <div style="background:var(--dark3); border-radius:4px; padding:10px 14px; text-align:center;">
                    <span style="font-family:'Bebas Neue',cursive; font-size:1.8rem; color:{{ $daysLeft <= 7 ? '#ffc107' : '#4caf50' }};">{{ $daysLeft }}</span>
                    <span style="color: #ccc; font-size:.8rem; display:block; margin-top:-4px;">days remaining</span>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Right column -->
    <div class="col-lg-8">
        <!-- Subscriptions -->
        <div class="card-dark mb-4">
            <div class="card-header"><i class="bi bi-calendar-check me-2" style="color:var(--red);"></i> Subscription History</div>
            <div class="card-body p-0">
                <table class="table table-dark-custom mb-0">
                    <thead><tr><th>Plan</th><th>Start</th><th>End</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($member->subscriptions as $sub)
                        <tr>
                            <td style="color:#ccc; font-size:.88rem;">{{ $sub->membershipPlan->name }}</td>
                            <td style="color:#ccc; font-size:.82rem;">{{ $sub->start_date->format('M d, Y') }}</td>
                            <td style="color:#ccc; font-size:.82rem;">{{ $sub->end_date->format('M d, Y') }}</td>
                            <td>
                                @if($sub->status === 'active') <span class="badge-active">Active</span>
                                @elseif($sub->status === 'expired') <span class="badge-expired">Expired</span>
                                @else <span class="badge-pending">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center; padding:24px; color: #ccc;">No subscriptions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments -->
        <div class="card-dark mb-4">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-credit-card me-2" style="color:var(--red);"></i> Payment History</span>
                <a href="{{ route('admin.payments.create') }}?member_id={{ $member->id }}" class="btn btn-sm btn-red" style="font-size:.75rem; padding:4px 12px;">+ Add Payment</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-dark-custom mb-0">
                    <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($member->payments as $payment)
                        <tr>
                            <td style="color:#ccc; font-size:.82rem;">{{ $payment->payment_date->format('M d, Y') }}</td>
                            <td style="color:#fff; font-weight:600; font-size:.88rem;">{{ number_format($payment->amount, 2) }} MAD</td>
                            <td style="color:#ccc; font-size:.82rem; text-transform:capitalize;">{{ $payment->payment_method }}</td>
                            <td>
                                @if($payment->status === 'paid') <span class="badge-active">Paid</span>
                                @elseif($payment->status === 'pending') <span class="badge-pending">Pending</span>
                                @else <span class="badge-expired">Failed</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center; padding:24px; color: #ccc;">No payments recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection


