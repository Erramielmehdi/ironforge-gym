@extends('layouts.admin')
@section('title', 'Edit Plan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Update plan details below.</p>
    <a href="{{ route('admin.plans.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px;">
        <i class="bi bi-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-dark">
            <div class="card-header"><i class="bi bi-tag me-2" style="color:var(--red);"></i> Edit: {{ $plan->name }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.plans.update', $plan) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Plan Name *</label>
                            <input type="text" name="name" class="form-control-dark w-100" value="{{ old('name', $plan->name) }}" required>
                            @error('name')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price ($) *</label>
                            <input type="number" name="price" class="form-control-dark w-100" step="0.01" min="0" value="{{ old('price', $plan->price) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Duration (Days) *</label>
                            <input type="number" name="duration_days" class="form-control-dark w-100" min="1" value="{{ old('duration_days', $plan->duration_days) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control-dark w-100" rows="2">{{ old('description', $plan->description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Features (one per line)</label>
                            <textarea name="features" class="form-control-dark w-100" rows="6">{{ old('features', $plan->features ? implode("\n", $plan->features) : '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                                <input type="checkbox" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }} style="width:18px; height:18px; accent-color:var(--red);">
                                <span style="color:#ddd; font-size:.88rem; font-family:Inter;">Plan is active</span>
                            </label>
                        </div>
                        <div class="col-12 d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-red flex-fill" style="font-family:'Bebas Neue',cursive; font-size:1.1rem; letter-spacing:2px; padding:13px;">
                                <i class="bi bi-save me-2"></i> Update Plan
                            </button>
                            <a href="{{ route('admin.plans.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px; padding:13px 24px;">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


