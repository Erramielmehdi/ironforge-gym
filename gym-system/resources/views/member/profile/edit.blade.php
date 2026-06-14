@extends('layouts.app')
@section('title', 'Edit Profile')

@push('styles')
<style>
    .profile-wrapper { min-height: calc(100vh - 70px); padding: 48px 0; background: #0a0a0a; }
    .form-label-p { font-size: .72rem; letter-spacing: 2px; color: #ccc; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 8px; }
    .form-input-p { background: #0d0d0d; border: 1px solid #222; color: #fff; padding: 12px 16px; border-radius: 4px; width: 100%; font-family: 'Rajdhani', sans-serif; font-size: 1rem; transition: border-color .2s; outline: none; }
    .form-input-p:focus { border-color: var(--red); }
    .form-input-p::placeholder { color: #ccc; }
    .section-card { background: #111; border: 1px solid #1a1a1a; border-radius: 4px; overflow: hidden; margin-bottom: 24px; }
    .section-header { padding: 18px 24px; border-bottom: 1px solid #1a1a1a; font-family: 'Bebas Neue', cursive; font-size: 1.1rem; letter-spacing: 2px; color: #fff; }
    .section-body { padding: 24px; }
    .btn-save { background: var(--red); color: #fff; border: none; border-radius: 4px; font-family: 'Bebas Neue', cursive; font-size: 1.1rem; letter-spacing: 2px; padding: 12px 32px; cursor: pointer; transition: background .2s; }
    .btn-save:hover { background: var(--red-dark); }
    .error-msg { color: var(--red); font-size: .8rem; margin-top: 4px; display: block; }
    .alert-ok  { background: rgba(76,175,80,.12); border-left: 3px solid #66bb6a; color: #66bb6a; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-size: .9rem; }
    .alert-err { background: rgba(156,163,175,.12); border-left: 3px solid var(--red); color: var(--red); padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-size: .9rem; }
</style>
@endpush

@section('content')
<div class="profile-wrapper">
    <div class="container" style="max-width:700px;">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('member.dashboard') }}" style="color: #ccc; text-decoration:none; font-size:.85rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>

        <h2 style="font-family:'Bebas Neue',cursive; font-size:2rem; letter-spacing:3px; color:#fff; margin-bottom:28px;">
            Edit Profile
        </h2>

        @if(session('success'))
        <div class="alert-ok"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
        @endif

        {{-- Personal Info --}}
        <div class="section-card">
            <div class="section-header"><i class="bi bi-person me-2" style="color:var(--red);"></i> Personal Information</div>
            <div class="section-body">
                <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PATCH')

                    {{-- Photo --}}
                    <div style="display:flex; align-items:center; gap:20px; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid #1a1a1a;">
                        <div id="profile-preview" style="width:80px; height:80px; border-radius:50%; background:#0d0d0d; border:2px solid {{ $member->profile_photo ? 'var(--red)' : '#333' }}; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0; cursor:pointer;" onclick="document.getElementById('profile_photo_input').click()">
                            @if($member->profile_photo)
                                <img id="profile-img" src="{{ Storage::url($member->profile_photo) }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <img id="profile-img" src="" style="display:none; width:100%; height:100%; object-fit:cover;">
                                <i class="bi bi-camera" style="font-size:1.4rem; color: #ccc;" id="profile-icon"></i>
                            @endif
                        </div>
                        <div>
                            <div style="font-size:.82rem; color:#ccc; margin-bottom:8px;">Profile Photo <span style="color: #ccc;">(optional)</span></div>
                            <input type="file" id="profile_photo_input" name="profile_photo" accept="image/*" style="display:none;" onchange="previewProfilePhoto(this)">
                            <button type="button" onclick="document.getElementById('profile_photo_input').click()" style="background:#1a1a1a; border:1px solid #333; color:#ccc; border-radius:4px; padding:7px 16px; font-size:.82rem; cursor:pointer;">
                                <i class="bi bi-upload me-1"></i> {{ $member->profile_photo ? 'Change Photo' : 'Upload Photo' }}
                            </button>
                            @error('profile_photo')<span class="error-msg">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div style="margin-bottom:18px;">
                        <label class="form-label-p">Full Name</label>
                        <input type="text" name="full_name" class="form-input-p" value="{{ old('full_name', $member->full_name) }}" required>
                        @error('full_name')<span class="error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div style="margin-bottom:18px;">
                        <label class="form-label-p">Phone Number</label>
                        <input type="tel" name="phone" class="form-input-p" value="{{ old('phone', $member->phone) }}" required>
                        @error('phone')<span class="error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; margin-bottom:18px;">
                        <div>
                            <label class="form-label-p">Age</label>
                            <input type="number" name="age" class="form-input-p" min="12" max="100" value="{{ old('age', $member->age) }}" required>
                            @error('age')<span class="error-msg">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label-p">Weight (kg)</label>
                            <input type="number" name="weight" class="form-input-p" step="0.1" min="20" max="300" value="{{ old('weight', $member->weight) }}">
                            @error('weight')<span class="error-msg">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label-p">Height (cm)</label>
                            <input type="number" name="height" class="form-input-p" step="0.1" min="50" max="250" value="{{ old('height', $member->height) }}">
                            @error('height')<span class="error-msg">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-save">Save Changes</button>
                </form>
            </div>
        </div>

        {{-- Change Password --}}
        <div class="section-card">
            <div class="section-header"><i class="bi bi-shield-lock me-2" style="color:var(--red);"></i> Change Password</div>
            <div class="section-body">
                <form method="POST" action="{{ route('member.profile.password') }}">
                    @csrf @method('PATCH')

                    <div style="margin-bottom:18px;">
                        <label class="form-label-p">Current Password</label>
                        <input type="password" name="current_password" class="form-input-p" required>
                        @error('current_password')<span class="error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:18px;">
                        <div>
                            <label class="form-label-p">New Password</label>
                            <input type="password" name="password" class="form-input-p" placeholder="Min. 8 characters" required>
                            @error('password')<span class="error-msg">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label-p">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-input-p" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">Update Password</button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function previewProfilePhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('profile-img');
            const icon = document.getElementById('profile-icon');
            img.src = e.target.result;
            img.style.display = 'block';
            if (icon) icon.style.display = 'none';
            document.getElementById('profile-preview').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush


