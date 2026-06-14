@extends('layouts.admin')
@section('title', 'Edit Member')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Editing: <strong style="color:#ddd;">{{ $member->full_name }}</strong></p>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.members.show', $member) }}" class="btn btn-outline-red"><i class="bi bi-eye me-2"></i> View</a>
        <a href="{{ route('admin.members.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px;"><i class="bi bi-arrow-left me-2"></i> Back</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.members.update', $member) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-dark">
            <div class="card-header"><i class="bi bi-person-gear me-2" style="color:var(--red);"></i> Personal Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 d-flex align-items-center gap-4 mb-2">
                        <div id="edit-photo-preview" style="width:80px; height:80px; border-radius:50%; background:var(--dark3); border:2px solid {{ $member->profile_photo ? 'var(--red)' : 'var(--border)' }}; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0; cursor:pointer;" onclick="document.getElementById('edit_photo_input').click()">
                            @if($member->profile_photo)
                                <img id="edit-photo-img" src="{{ Storage::url($member->profile_photo) }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <img id="edit-photo-img" src="" style="display:none; width:100%; height:100%; object-fit:cover;">
                                <i class="bi bi-camera" style="font-size:1.4rem; color: #ccc;" id="edit-photo-icon"></i>
                            @endif
                        </div>
                        <div>
                            <label class="form-label mb-1">Profile Photo</label>
                            <div class="d-flex gap-2">
                                <input type="file" id="edit_photo_input" name="profile_photo" accept="image/*" style="display:none;" onchange="editPreviewPhoto(this)">
                                <button type="button" onclick="document.getElementById('edit_photo_input').click()" class="btn btn-sm" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px; font-size:.8rem;">
                                    <i class="bi bi-upload me-1"></i> {{ $member->profile_photo ? 'Change Photo' : 'Upload Photo' }}
                                </button>
                            </div>
                            @error('profile_photo')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control-dark w-100" value="{{ old('full_name', $member->full_name) }}" required>
                        @error('full_name')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control-dark w-100" value="{{ old('email', $member->email) }}" required>
                        @error('email')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number *</label>
                        <input type="text" name="phone" class="form-control-dark w-100" value="{{ old('phone', $member->phone) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Age *</label>
                        <input type="number" name="age" class="form-control-dark w-100" value="{{ old('age', $member->age) }}" min="12" max="100" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender *</label>
                        <select name="gender" class="form-select-dark w-100" required>
                            <option value="male"   {{ old('gender', $member->gender) === 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $member->gender) === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other"  {{ old('gender', $member->gender) === 'other'  ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Weight (kg)</label>
                        <input type="number" name="weight" class="form-control-dark w-100" step="0.1" min="20" max="300" value="{{ old('weight', $member->weight) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Height (cm)</label>
                        <input type="number" name="height" class="form-control-dark w-100" step="0.1" min="50" max="250" value="{{ old('height', $member->height) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control-dark w-100" rows="3">{{ old('notes', $member->notes) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-dark mb-4">
            <div class="card-body" style="padding:20px;">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                    <div style="width:50px; height:50px; background:rgba(156,163,175,.12); border-radius:50%; display:flex; align-items:center; justify-content:center; font-family:'Bebas Neue',cursive; font-size:1.4rem; color:var(--red);">
                        {{ strtoupper(substr($member->full_name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight:600; color:#ddd;">{{ $member->full_name }}</div>
                        <div style="font-size:.72rem; color: #ccc; font-family:Inter;">Member since {{ $member->created_at->format('M Y') }}</div>
                    </div>
                </div>
                <p style="font-size:.8rem; color: #ccc; font-family:Inter; margin:0;">Note: Membership plan changes should be done through new subscriptions to maintain accurate records.</p>
            </div>
        </div>
        <button type="submit" class="btn btn-red w-100" style="font-family:'Bebas Neue',cursive; font-size:1.2rem; letter-spacing:2px; padding:14px;">
            <i class="bi bi-save me-2"></i> Save Changes
        </button>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
function editPreviewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('edit-photo-img');
            const icon = document.getElementById('edit-photo-icon');
            img.src = e.target.result;
            img.style.display = 'block';
            if (icon) icon.style.display = 'none';
            document.getElementById('edit-photo-preview').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush


