@extends('layouts.admin')
@section('title', 'Payments')

@section('content')
<!-- Summary -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card gold">
            <div class="stat-icon gold"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-value">{{ number_format($totalRevenue, 0) }} MAD</div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value">{{ $pending }}</div>
            <div class="stat-label">Pending Payments</div>
        </div>
    </div>
    <div class="col-md-4 d-flex align-items-center">
        <a href="{{ route('admin.payments.create') }}" class="btn btn-red w-100" style="font-family:'Bebas Neue',cursive; font-size:1.1rem; letter-spacing:2px; padding:18px;">
            <i class="bi bi-plus-lg me-2"></i> Record Payment
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card-dark mb-4">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control-dark w-100" placeholder="Search by member name…" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select-dark w-100">
                    <option value="">All Status</option>
                    <option value="paid"    {{ request('status') === 'paid'    ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed"  {{ request('status') === 'failed'  ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-red w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
            </div>
            @if(request('search') || request('status'))
            <div class="col-md-2">
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-red w-100">Clear</a>
            </div>
            @endif
        </form>
    </div>
</div>

<!-- Table -->
<div class="card-dark">
    <div class="card-body p-0">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td style="color: #ccc; font-size:.78rem;">{{ $payment->id }}</td>
                    <td>
                        <a href="{{ route('admin.members.show', $payment->member_id) }}" style="color:#ccc; text-decoration:none; font-size:.88rem; font-weight:600;">
                            {{ $payment->member?->full_name ?? '—' }}
                        </a>
                    </td>
                    <td style="color: #ddd; font-size:.8rem;">{{ $payment->subscription?->membershipPlan?->name ?? '—' }}</td>
                    <td style="color:#fff; font-weight:700;">{{ number_format($payment->amount, 2) }} MAD</td>
                    <td style="color:#ccc; font-size:.82rem; text-transform:capitalize;">{{ $payment->payment_method }}</td>
                    <td style="color:#ccc; font-size:.82rem;">{{ $payment->payment_date->format('M d, Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select-dark" style="padding:4px 8px; font-size:.75rem;" onchange="this.form.submit()">
                                <option value="paid"    {{ $payment->status === 'paid'    ? 'selected' : '' }}>Paid</option>
                                <option value="pending" {{ $payment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="failed"  {{ $payment->status === 'failed'  ? 'selected' : '' }}>Failed</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:rgba(156,163,175,.1); color:var(--red); border:1px solid rgba(156,163,175,.2); border-radius:4px; padding:5px 10px;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center; padding:60px; color: #ccc;">
                    <i class="bi bi-credit-card" style="font-size:2rem; display:block; margin-bottom:12px;"></i>
                    No payments found.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div style="padding:16px 20px; border-top:1px solid var(--border);">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection


