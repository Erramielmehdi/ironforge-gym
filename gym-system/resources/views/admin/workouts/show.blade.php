@extends('layouts.admin')
@section('title', $workout->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <span class="text-capitalize" style="font-size:.75rem; font-weight:700; padding:5px 14px; border-radius:20px; border:1px solid;
            {{ $workout->level === 'beginner' ? 'background:rgba(76,175,80,.1); color:#4caf50; border-color:rgba(76,175,80,.3);' : ($workout->level === 'intermediate' ? 'background:rgba(255,193,7,.1); color:#ffc107; border-color:rgba(255,193,7,.3);' : 'background:rgba(156,163,175,.1); color:var(--red); border-color:rgba(156,163,175,.25);') }}">
            {{ $workout->level }}
        </span>
        <span style="color: #ccc; font-size:.85rem; font-family:Inter;">{{ $workout->duration_weeks }} weeks</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.workouts.edit', $workout) }}" class="btn btn-outline-red"><i class="bi bi-pencil me-2"></i> Edit</a>
        <a href="{{ route('admin.workouts.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px;"><i class="bi bi-arrow-left me-2"></i> Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <!-- Plan Info -->
        <div class="card-dark mb-4">
            <div class="card-header"><i class="bi bi-lightning-charge me-2" style="color:var(--red);"></i> Program Overview</div>
            <div class="card-body">
                <p style="color:#ccc; font-family:Inter; font-size:.88rem; line-height:1.6; margin-bottom:20px;">{{ $workout->description }}</p>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div style="background:var(--dark3); border-radius:6px; padding:14px; text-align:center;">
                        <div style="font-family:'Bebas Neue',cursive; font-size:1.8rem; color:var(--red);">{{ $workout->duration_weeks }}</div>
                        <div style="font-size:.7rem; color: #ccc; text-transform:uppercase; letter-spacing:1px;">Weeks</div>
                    </div>
                    <div style="background:var(--dark3); border-radius:6px; padding:14px; text-align:center;">
                        <div style="font-family:'Bebas Neue',cursive; font-size:1.8rem; color:var(--red);">{{ $workout->members->count() }}</div>
                        <div style="font-size:.7rem; color: #ccc; text-transform:uppercase; letter-spacing:1px;">Members</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule -->
        @if($workout->schedule)
        <div class="card-dark mb-4">
            <div class="card-header"><i class="bi bi-calendar3 me-2" style="color:var(--red);"></i> Weekly Schedule</div>
            <div class="card-body d-flex flex-column gap-3">
                @foreach($workout->schedule as $day => $exercises)
                <div style="border-bottom:1px solid var(--border); padding-bottom:12px;">
                    <div style="font-size:.7rem; color:var(--red); font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:6px;">{{ $day }}</div>
                    <div style="font-size:.82rem; color:#ccc; font-family:Inter;">
                        {{ is_array($exercises) ? implode(' · ', $exercises) : $exercises }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Assign Member -->
        <div class="card-dark">
            <div class="card-header"><i class="bi bi-person-plus me-2" style="color:var(--red);"></i> Assign Member</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.workouts.assign', $workout) }}">
                    @csrf
                    <div class="d-flex gap-2">
                        <select name="member_id" class="form-select-dark flex-fill" required>
                            <option value="">Select member…</option>
                            @foreach($availableMembers as $member)
                            <option value="{{ $member->id }}">{{ $member->full_name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-red" style="white-space:nowrap; padding:10px 16px;">
                            <i class="bi bi-plus-lg"></i> Assign
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Assigned Members -->
    <div class="col-lg-7">
        <div class="card-dark">
            <div class="card-header"><i class="bi bi-people me-2" style="color:var(--red);"></i> Assigned Members ({{ $workout->members->count() }})</div>
            <div class="card-body p-0">
                <table class="table table-dark-custom mb-0">
                    <thead><tr><th>Member</th><th>Assigned</th><th>Until</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($workout->members as $member)
                        <tr>
                            <td>
                                <a href="{{ route('admin.members.show', $member) }}" style="text-decoration:none; display:flex; align-items:center; gap:10px;">
                                    <div style="width:30px; height:30px; background:rgba(156,163,175,.12); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--red); font-weight:700; font-size:.78rem; flex-shrink:0;">
                                        {{ strtoupper(substr($member->full_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="color:#ccc; font-size:.88rem; font-weight:600;">{{ $member->full_name }}</div>
                                        <div style="font-size:.72rem; color: #ccc;">{{ $member->email }}</div>
                                    </div>
                                </a>
                            </td>
                            <td style="font-size:.8rem; color:#ccc;">{{ \Carbon\Carbon::parse($member->pivot->assigned_date)->format('M d, Y') }}</td>
                            <td style="font-size:.8rem; color:#ccc;">
                                {{ $member->pivot->end_date ? \Carbon\Carbon::parse($member->pivot->end_date)->format('M d, Y') : '—' }}
                            </td>
                            <td>
                                @if($member->activeSubscription)
                                    <span class="badge-active">Active</span>
                                @else
                                    <span class="badge-expired">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center; padding:40px; color: #ccc;">
                            <i class="bi bi-people" style="font-size:1.5rem; display:block; margin-bottom:8px;"></i>
                            No members assigned yet.
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


