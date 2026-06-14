@extends('layouts.admin')
@section('title', 'Add Member')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Fill in the details below to register a new member.</p>
    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-red"><i class="bi bi-arrow-left me-2"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.members.store') }}" enctype="multipart/form-data">
@csrf
<div class="row g-4">
    <!-- Personal Info -->
    <div class="col-lg-8">
        <div class="card-dark mb-4">
            <div class="card-header"><i class="bi bi-person me-2" style="color:var(--red);"></i> Personal Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 d-flex align-items-center gap-4 mb-2">
                        <div id="admin-photo-preview" style="width:80px; height:80px; border-radius:50%; background:var(--dark3); border:2px dashed var(--border); display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0; cursor:pointer;" onclick="document.getElementById('admin_photo_input').click()">
                            <i class="bi bi-camera" style="font-size:1.4rem; color: #ccc;" id="admin-photo-icon"></i>
                            <img id="admin-photo-img" src="" style="display:none; width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div>
                            <label class="form-label mb-1">Profile Photo <span style="color: #ccc; font-weight:400;">(optional)</span></label>
                            <div>
                                <input type="file" id="admin_photo_input" name="profile_photo" accept="image/*" style="display:none;" onchange="adminPreviewPhoto(this)">
                                <button type="button" onclick="document.getElementById('admin_photo_input').click()" class="btn btn-sm" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px; font-size:.8rem;">
                                    <i class="bi bi-upload me-1"></i> Upload Photo
                                </button>
                            </div>
                            @error('profile_photo')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control-dark w-100" placeholder="John Doe" value="{{ old('full_name') }}" required>
                        @error('full_name')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control-dark w-100" placeholder="john@example.com" value="{{ old('email') }}" required>
                        @error('email')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number *</label>
                        <input type="text" name="phone" class="form-control-dark w-100" placeholder="+1 555 000 1234" value="{{ old('phone') }}" required>
                        @error('phone')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Age *</label>
                        <input type="number" name="age" class="form-control-dark w-100" placeholder="25" min="12" max="100" value="{{ old('age') }}" required>
                        @error('age')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender *</label>
                        <select name="gender" class="form-select-dark w-100" required>
                            <option value="">Select…</option>
                            <option value="male"   {{ old('gender') === 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other"  {{ old('gender') === 'other'  ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Weight (kg)</label>
                        <input type="number" name="weight" class="form-control-dark w-100" placeholder="75" step="0.1" min="20" max="300" value="{{ old('weight') }}">
                        @error('weight')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Height (cm)</label>
                        <input type="number" name="height" class="form-control-dark w-100" placeholder="175" step="0.1" min="50" max="250" value="{{ old('height') }}">
                        @error('height')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control-dark w-100" rows="3" placeholder="Any additional notes about this member…">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Membership & Workout -->
    <div class="col-lg-4">
        <div class="card-dark mb-4">
            <div class="card-header"><i class="bi bi-tag me-2" style="color:var(--red);"></i> Membership</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Membership Plan *</label>
                    <select name="membership_plan_id" class="form-select-dark w-100" required>
                        <option value="">Select plan…</option>
                        @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ old('membership_plan_id') == $plan->id ? 'selected' : '' }}>
                            {{ $plan->name }} — {{ number_format($plan->price, 2) }} MAD
                        </option>
                        @endforeach
                    </select>
                    @error('membership_plan_id')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Start Date *</label>
                    <input type="date" name="start_date" class="form-control-dark w-100" value="{{ old('start_date', date('Y-m-d')) }}" required>
                    @error('start_date')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-red w-100" style="font-family:'Bebas Neue',cursive; font-size:1.2rem; letter-spacing:2px; padding:14px;">
            <i class="bi bi-person-check me-2"></i> Register Member
        </button>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
function adminPreviewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('admin-photo-img').src = e.target.result;
            document.getElementById('admin-photo-img').style.display = 'block';
            document.getElementById('admin-photo-icon').style.display = 'none';
            document.getElementById('admin-photo-preview').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush


