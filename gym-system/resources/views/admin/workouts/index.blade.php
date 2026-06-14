@extends('layouts.admin')
@section('title', 'Workout Plans')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Create and manage training programs for your members.</p>
    <a href="{{ route('admin.workouts.create') }}" class="btn btn-red"><i class="bi bi-plus-lg me-2"></i> Create Workout Plan</a>
</div>

<div class="row g-4">
    @forelse($workouts as $workout)
    <div class="col-lg-4 col-md-6">
        <div class="card-dark h-100">
            <div style="height:3px; background:{{ $workout->level === 'beginner' ? '#4caf50' : ($workout->level === 'intermediate' ? '#ffc107' : 'var(--red)') }};"></div>
            <div class="card-body" style="padding:24px;">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div style="font-family:'Bebas Neue',cursive; font-size:1.4rem; color:#fff;">{{ $workout->name }}</div>
                        <div style="font-size:.7rem; color: #ccc;">{{ $workout->duration_weeks }} weeks program</div>
                    </div>
                    <span class="text-capitalize" style="font-size:.7rem; font-weight:700; padding:4px 10px; border-radius:20px; border:1px solid;
                        {{ $workout->level === 'beginner' ? 'background:rgba(76,175,80,.1); color:#4caf50; border-color:rgba(76,175,80,.3);' : ($workout->level === 'intermediate' ? 'background:rgba(255,193,7,.1); color:#ffc107; border-color:rgba(255,193,7,.3);' : 'background:rgba(156,163,175,.1); color:var(--red); border-color:rgba(156,163,175,.25);') }}">
                        {{ $workout->level }}
                    </span>
                </div>

                <p style="color: #ddd; font-size:.82rem; font-family:Inter; line-height:1.5; margin-bottom:16px;">{{ $workout->description }}</p>

                @if($workout->schedule)
                <div style="background:var(--dark3); border-radius:4px; padding:10px 12px; margin-bottom:16px;">
                    <div style="font-size:.68rem; color: #ccc; letter-spacing:1.5px; text-transform:uppercase; margin-bottom:8px;">Weekly Schedule</div>
                    @foreach(array_slice($workout->schedule, 0, 3, true) as $day => $exercises)
                    <div style="display:flex; gap:8px; margin-bottom:4px; font-size:.78rem;">
                        <span style="color:var(--red); min-width:80px; font-weight:600;">{{ $day }}</span>
                        <span style="color: #ddd; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ is_array($exercises) ? implode(', ', array_slice($exercises, 0, 2)) : Str::limit($exercises, 40) }}
                        </span>
                    </div>
                    @endforeach
                    @if(count($workout->schedule) > 3)
                    <div style="font-size:.72rem; color: #ccc; margin-top:4px;">+ {{ count($workout->schedule) - 3 }} more days</div>
                    @endif
                </div>
                @endif

                <div style="display:flex; align-items:center; justify-content:space-between; border-top:1px solid var(--border); padding-top:14px;">
                    <div style="display:flex; align-items:center; gap:6px; font-size:.8rem; color: #ddd;">
                        <i class="bi bi-people"></i> {{ $workout->members_count }} members assigned
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.workouts.show', $workout) }}" class="btn btn-sm" style="background:rgba(33,150,243,.1); color:#2196f3; border:1px solid rgba(33,150,243,.2); border-radius:4px; padding:5px 10px; font-size:.8rem;">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.workouts.edit', $workout) }}" class="btn btn-sm btn-outline-red" style="font-size:.8rem; padding:5px 10px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.workouts.destroy', $workout) }}" onsubmit="return confirm('Delete this workout plan?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:rgba(156,163,175,.1); color:var(--red); border:1px solid rgba(156,163,175,.2); border-radius:4px; padding:5px 10px; font-size:.8rem;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card-dark">
            <div class="card-body" style="text-align:center; padding:60px; color: #ccc;">
                <i class="bi bi-lightning-charge" style="font-size:2.5rem; display:block; margin-bottom:16px;"></i>
                No workout plans yet. <a href="{{ route('admin.workouts.create') }}" style="color:var(--red);">Create your first plan</a>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection


