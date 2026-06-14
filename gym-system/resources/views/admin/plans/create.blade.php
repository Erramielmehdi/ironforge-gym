@extends('layouts.admin')
@section('title', isset($plan) ? 'Edit Plan' : 'Create Plan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">
        {{ isset($plan) ? 'Update plan details below.' : 'Define a new membership tier.' }}
    </p>
    <a href="{{ route('admin.plans.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px;">
        <i class="bi bi-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-dark">
            <div class="card-header">
                <i class="bi bi-tag me-2" style="color:var(--red);"></i>
                {{ isset($plan) ? 'Edit: ' . $plan->name : 'New Membership Plan' }}
            </div>
            <div class="card-body">
                <form method="POST" action="{{ isset($plan) ? route('admin.plans.update', $plan) : route('admin.plans.store') }}">
                    @csrf
                    @if(isset($plan)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Plan Name *</label>
                            <input type="text" name="name" class="form-control-dark w-100" placeholder="e.g. Monthly, Premium" value="{{ old('name', $plan->name ?? '') }}" required>
                            @error('name')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price ($) *</label>
                            <input type="number" name="price" class="form-control-dark w-100" placeholder="49.99" step="0.01" min="0" value="{{ old('price', $plan->price ?? '') }}" required>
                            @error('price')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Duration (Days) *</label>
                            <input type="number" name="duration_days" class="form-control-dark w-100" placeholder="30" min="1" value="{{ old('duration_days', $plan->duration_days ?? '') }}" required>
                            <div style="font-size:.72rem; color: #ccc; margin-top:4px; font-family:Inter;">Monthly = 30 · Quarterly = 90 · Yearly = 365</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control-dark w-100" rows="2" placeholder="Brief description of this plan…">{{ old('description', $plan->description ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Features <span style="color: #ccc; font-weight:400; text-transform:none; letter-spacing:0;">(one per line)</span></label>
                            <textarea name="features" class="form-control-dark w-100" rows="6" placeholder="Full gym access&#10;Locker room&#10;Group classes&#10;Personal trainer (1x)">{{ old('features', isset($plan) && $plan->features ? implode("\n", $plan->features) : '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', ($plan->is_active ?? true) ? '1' : '0') == '1' ? 'checked' : '' }} style="width:18px; height:18px; accent-color:var(--red);">
                                <span style="color:#ddd; font-size:.88rem; font-family:Inter;">Plan is active and visible to members</span>
                            </label>
                        </div>
                        <div class="col-12 d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-red flex-fill" style="font-family:'Bebas Neue',cursive; font-size:1.1rem; letter-spacing:2px; padding:13px;">
                                <i class="bi bi-save me-2"></i> {{ isset($plan) ? 'Update Plan' : 'Create Plan' }}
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


