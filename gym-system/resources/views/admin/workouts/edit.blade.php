@extends('layouts.admin')
@section('title', 'Edit Workout Plan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Editing: <strong style="color:#ddd;">{{ $workout->name }}</strong></p>
    <a href="{{ route('admin.workouts.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px;">
        <i class="bi bi-arrow-left me-2"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('admin.workouts.update', $workout) }}">
@csrf @method('PUT')

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-dark mb-4">
            <div class="card-header"><i class="bi bi-info-circle me-2" style="color:var(--red);"></i> Plan Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Plan Name *</label>
                        <input type="text" name="name" class="form-control-dark w-100" value="{{ old('name', $workout->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Level *</label>
                        <select name="level" class="form-select-dark w-100" required>
                            <option value="beginner"     {{ old('level', $workout->level) === 'beginner'     ? 'selected' : '' }}>🟢 Beginner</option>
                            <option value="intermediate" {{ old('level', $workout->level) === 'intermediate' ? 'selected' : '' }}>🟡 Intermediate</option>
                            <option value="advanced"     {{ old('level', $workout->level) === 'advanced'     ? 'selected' : '' }}>🔴 Advanced</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Duration (Weeks) *</label>
                        <input type="number" name="duration_weeks" class="form-control-dark w-100" min="1" max="52" value="{{ old('duration_weeks', $workout->duration_weeks) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control-dark w-100" rows="4">{{ old('description', $workout->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" {{ $workout->is_active ? 'checked' : '' }} style="width:18px; height:18px; accent-color:var(--red);">
                            <span style="color:#ddd; font-size:.88rem; font-family:Inter;">Plan is active</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-dark mb-4">
            <div class="card-header"><i class="bi bi-calendar3 me-2" style="color:var(--red);"></i> Weekly Schedule</div>
            <div class="card-body">
                @php
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    $existingSchedule = $workout->schedule ?? [];
                @endphp
                <div class="d-flex flex-column gap-3">
                    @foreach($days as $day)
                    <div>
                        <label style="font-size:.72rem; letter-spacing:1.5px; color:var(--red); font-weight:700; text-transform:uppercase; display:block; margin-bottom:5px;">{{ $day }}</label>
                        <input type="text" name="schedule_{{ $day }}" class="form-control-dark w-100"
                            placeholder="Exercises or leave empty for rest"
                            value="{{ old("schedule_{$day}", isset($existingSchedule[$day]) ? (is_array($existingSchedule[$day]) ? implode(', ', $existingSchedule[$day]) : $existingSchedule[$day]) : '') }}">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-red w-100" style="font-family:'Bebas Neue',cursive; font-size:1.2rem; letter-spacing:2px; padding:14px;">
            <i class="bi bi-save me-2"></i> Update Workout Plan
        </button>
    </div>
</div>
</form>
@endsection


