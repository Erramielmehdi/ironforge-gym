@extends('layouts.admin')
@section('title', 'Members')

@section('content')
<!-- Header Row -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">{{ $members->total() }} total members</p>
    </div>
    <a href="{{ route('admin.members.create') }}" class="btn btn-red">
        <i class="bi bi-person-plus me-2"></i> Add Member
    </a>
</div>

<!-- Filters -->
<div class="card-dark mb-4">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control-dark w-100" placeholder="Search by name, email, or phone…" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select-dark w-100">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-red w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
            </div>
            @if(request('search') || request('status'))
            <div class="col-md-2">
                <a href="{{ route('admin.members.index') }}" class="btn btn-outline-red w-100">Clear</a>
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
                    <th>Contact</th>
                    <th>Plan</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td style="color: #ccc; font-size:.8rem;">{{ $member->id }}</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:12px;">
                            @if($member->profile_photo)
                                <img src="{{ Storage::url($member->profile_photo) }}" style="width:38px; height:38px; border-radius:50%; object-fit:cover; border:1px solid rgba(156,163,175,.3); flex-shrink:0;">
                            @else
                                <div style="width:38px; height:38px; background:rgba(156,163,175,.12); border:1px solid rgba(156,163,175,.2); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--red); font-size:.9rem; flex-shrink:0;">
                                    {{ strtoupper(substr($member->full_name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div style="font-weight:600; color:#ddd;">{{ $member->full_name }}</div>
                                <div style="font-size:.72rem; color: #ccc;">{{ ucfirst($member->gender) }}, {{ $member->age }} yrs</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:.83rem; color:#ccc;">{{ $member->email }}</div>
                        <div style="font-size:.75rem; color: #ccc;">{{ $member->phone }}</div>
                    </td>
                    <td style="color:#ddd; font-size:.85rem;">
                        {{ $member->activeSubscription?->membershipPlan?->name ?? '—' }}
                    </td>
                    <td style="font-size:.82rem;">
                        @if($member->activeSubscription)
                            <span style="color:#ccc;">{{ $member->activeSubscription->end_date->format('M d, Y') }}</span>
                            @if($member->activeSubscription->daysRemaining() <= 7)
                                <div style="font-size:.7rem; color:#ffc107;"><i class="bi bi-alarm me-1"></i>{{ $member->activeSubscription->daysRemaining() }} days left</div>
                            @endif
                        @else
                            <span style="color: #ccc;">—</span>
                        @endif
                    </td>
                    <td>
                        @if($member->activeSubscription)
                            <span class="badge-active">Active</span>
                        @else
                            <span class="badge-expired">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1 align-items-center">
                            <a href="{{ route('admin.members.show', $member) }}" title="View"
                                style="display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; background:rgba(33,150,243,.12); color:#2196f3; border:1px solid rgba(33,150,243,.2); border-radius:4px; text-decoration:none; flex-shrink:0;">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.members.edit', $member) }}" title="Edit"
                                style="display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; background:rgba(255,193,7,.1); color:#ffc107; border:1px solid rgba(255,193,7,.2); border-radius:4px; text-decoration:none; flex-shrink:0;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.members.destroy', $member) }}" style="margin:0;" onsubmit="return confirm('Delete {{ addslashes($member->full_name) }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" title="Delete"
                                    style="display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; background:rgba(239,68,68,.1); color:#ef4444; border:1px solid rgba(239,68,68,.2); border-radius:4px; cursor:pointer; flex-shrink:0;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:60px; color: #ccc;">
                        <i class="bi bi-people" style="font-size:2rem; display:block; margin-bottom:12px;"></i>
                        No members found.
                        <a href="{{ route('admin.members.create') }}" style="color:var(--red);">Add your first member</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
    <div style="padding:16px 20px; border-top:1px solid var(--border);">
        {{ $members->links() }}
    </div>
    @endif
</div>
@endsection


