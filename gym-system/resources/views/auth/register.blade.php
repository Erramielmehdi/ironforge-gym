@extends('layouts.app')
@section('title', 'Join IronForge')

@push('styles')
<style>
    .auth-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 16px;
        background: url('https://images.unsplash.com/photo-1770513649465-2c60c8039806?q=80&w=987&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') center/cover no-repeat fixed;
        position: relative; }
    .auth-wrapper::before { content: ''; position: absolute; inset: 0; background: rgba(0,0,0,.78); }
    .auth-card { width: 100%; max-width: 860px; background: rgba(10,10,10,.92); border: 1px solid #2a2a2a; border-radius: 4px; position: relative; z-index: 1; backdrop-filter: blur(4px); }
    .auth-header { padding: 40px 40px 32px; border-bottom: 1px solid #1a1a1a; text-align: center; }
    .auth-body { padding: 36px 40px 40px; }
    .form-label-auth { font-size: .72rem; letter-spacing: 2px; color: #ccc; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 8px; }
    .form-input-auth { background: #0a0a0a; border: 1px solid #222; color: #fff; padding: 13px 16px; border-radius: 2px; width: 100%; font-family: 'Rajdhani', sans-serif; font-size: 1rem; transition: border-color .2s; outline: none; margin-bottom: 4px; }
    .form-input-auth:focus { border-color: #9ca3af; }
    .form-input-auth.is-invalid { border-color: #ef4444; }
    .form-input-auth.is-invalid:focus { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239,68,68,.1); }
    .form-input-auth::placeholder { color: #ccc; }
    .form-input-auth option { background: #111; }
    .btn-auth { display: block; width: 100%; padding: 14px; background: var(--red); color: #fff; border: none; border-radius: 2px; font-family: 'Bebas Neue', cursive; font-size: 1.2rem; letter-spacing: 3px; cursor: pointer; transition: background .2s; }
    .btn-auth:hover { background: var(--red-dark); }
    .invalid-feedback-custom { color: #ef4444; font-size: .8rem; margin-top: 2px; display:block; }
    .pw-wrap { position: relative; }
    .pw-wrap .form-input-auth { padding-right: 44px; }
    .pw-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #555; cursor: pointer; padding: 0; font-size: 1rem; transition: color .2s; }
    .pw-toggle:hover { color: #ddd; }
    .section-divider { font-size: .68rem; letter-spacing: 3px; color: #ccc; text-transform: uppercase; font-weight: 700; border-top: 1px solid #1a1a1a; padding-top: 24px; margin: 24px 0 20px; }
    .plan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
    .plan-option { background: #0a0a0a; border: 2px solid #1e1e1e; border-radius: 8px; padding: 22px 18px; cursor: pointer; transition: border-color .2s, background .2s, transform .15s; display: flex; flex-direction: column; position: relative; }
    .plan-option:hover { border-color: #3a3a3a; transform: translateY(-2px); }
    .plan-option.selected { border-color: var(--red); background: rgba(156,163,175,.07); }
    .plan-option input[type=radio] { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .plan-check { width: 20px; height: 20px; border-radius: 50%; border: 2px solid #2e2e2e; flex-shrink: 0; display: flex; align-items: center; justify-content: center; transition: all .2s; margin-bottom: 16px; }
    .plan-option.selected .plan-check { border-color: var(--red); background: var(--red); }
    .plan-option.selected .plan-check::after { content: ''; width: 7px; height: 7px; background: #fff; border-radius: 50%; display: block; }
    .plan-name { font-family: 'Bebas Neue', cursive; font-size: 1.5rem; letter-spacing: 2px; color: #fff; margin-bottom: 4px; }
    .plan-desc { font-family: Inter; font-size: .75rem; color: #ccc; margin-bottom: 18px; line-height: 1.5; min-height: 34px; }
    .plan-price-big { font-family: 'Bebas Neue', cursive; font-size: 2.4rem; color: var(--red); line-height: 1; }
    .plan-price-big span { font-size: 1.1rem; color: #8b9199; }
    .plan-duration { font-size: .7rem; color: #ccc; font-family: Inter; letter-spacing: 1px; margin-top: 4px; margin-bottom: 18px; text-transform: uppercase; }
    .plan-features { list-style: none; padding: 0; margin: 0; border-top: 1px solid #1e1e1e; padding-top: 14px; flex: 1; }
    .plan-features li { font-size: .78rem; color: #ccc; font-family: Inter; padding: 4px 0; display: flex; align-items: flex-start; gap: 8px; line-height: 1.4; }
    .plan-features li i { color: var(--red); font-size: .72rem; flex-shrink: 0; margin-top: 3px; }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" style="font-family:'Bebas Neue',cursive; font-size:2rem; color:var(--red); text-decoration:none; letter-spacing:3px;">
                IRON<span style="color:#fff;">FORGE</span>
            </a>
            <h2 style="font-size:1.8rem; margin-top:16px; color:#fff;">JOIN THE FORGE</h2>
            <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Create your account and start your fitness journey</p>
        </div>
        <div class="auth-body">
            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                {{-- Profile Photo --}}
                <div style="display:flex; flex-direction:column; align-items:center; margin-bottom:24px;">
                    <div id="photo-preview" style="width:90px; height:90px; border-radius:50%; background:#111; border:2px dashed #333; display:flex; align-items:center; justify-content:center; overflow:hidden; margin-bottom:12px; cursor:pointer;" onclick="document.getElementById('profile_photo_input').click()">
                        <i class="bi bi-camera" style="font-size:1.6rem; color: #ccc;" id="photo-icon"></i>
                        <img id="photo-img" src="" style="display:none; width:100%; height:100%; object-fit:cover;">
                    </div>
                    <label style="font-size:.75rem; color: #ccc; letter-spacing:1px; cursor:pointer;" onclick="document.getElementById('profile_photo_input').click()">
                        Click to upload photo <span style="color: #ccc;">(optional)</span>
                    </label>
                    <input type="file" id="profile_photo_input" name="profile_photo" accept="image/*" style="display:none;" onchange="previewPhoto(this)">
                    @error('profile_photo')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                </div>

                {{-- Account Info --}}
                <div style="margin-bottom:18px;">
                    <label class="form-label-auth">Full Name</label>
                    <input type="text" name="name" class="form-input-auth @error('name') is-invalid @enderror" placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                    @error('name')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                </div>
                <div style="margin-bottom:18px;">
                    <label class="form-label-auth">Email Address</label>
                    <input type="email" name="email" class="form-input-auth @error('email') is-invalid @enderror" placeholder="you@example.com" value="{{ old('email') }}" required>
                    @error('email')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:18px;">
                    <div>
                        <label class="form-label-auth">Password</label>
                        <div class="pw-wrap">
                            <input type="password" name="password" id="reg_password" class="form-input-auth @error('password') is-invalid @enderror" placeholder="Min. 8 characters" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('reg_password', this)"><i class="bi bi-eye"></i></button>
                        </div>
                        @error('password')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="form-label-auth">Confirm Password</label>
                        <div class="pw-wrap">
                            <input type="password" name="password_confirmation" id="reg_password_confirm" class="form-input-auth" placeholder="Repeat password" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('reg_password_confirm', this)"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                </div>

                {{-- Personal Info --}}
                <div class="section-divider">Personal Info</div>
                <div style="margin-bottom:18px;">
                    <label class="form-label-auth">Phone Number</label>
                    <input type="tel" name="phone" class="form-input-auth @error('phone') is-invalid @enderror" placeholder="+212 6 XX XX XX XX" value="{{ old('phone') }}" required>
                    @error('phone')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:18px;">
                    <div>
                        <label class="form-label-auth">Age</label>
                        <input type="number" name="age" class="form-input-auth @error('age') is-invalid @enderror" placeholder="25" min="12" max="100" value="{{ old('age') }}" required>
                        @error('age')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="form-label-auth">Gender</label>
                        <select name="gender" class="form-input-auth @error('gender') is-invalid @enderror" required>
                            <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select...</option>
                            <option value="male"   {{ old('gender') === 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other"  {{ old('gender') === 'other'  ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:18px;">
                    <div>
                        <label class="form-label-auth">Weight <span style="color: #ccc; font-size:.7rem;">(kg, optional)</span></label>
                        <input type="number" name="weight" class="form-input-auth @error('weight') is-invalid @enderror" placeholder="75" min="20" max="300" step="0.1" value="{{ old('weight') }}">
                        @error('weight')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="form-label-auth">Height <span style="color: #ccc; font-size:.7rem;">(cm, optional)</span></label>
                        <input type="number" name="height" class="form-input-auth @error('height') is-invalid @enderror" placeholder="175" min="50" max="250" step="0.1" value="{{ old('height') }}">
                        @error('height')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                    </div>
                </div>

                {{-- Membership Plan --}}
                <div class="section-divider">Choose Your Plan</div>
                @error('membership_plan_id')<span class="invalid-feedback-custom" style="margin-bottom:10px;display:block;">{{ $message }}</span>@enderror
                <div class="plan-grid">
                @foreach($plans as $plan)
                <label class="plan-option {{ old('membership_plan_id') == $plan->id ? 'selected' : '' }}" id="plan-label-{{ $plan->id }}">
                    <input type="radio" name="membership_plan_id" value="{{ $plan->id }}"
                        {{ old('membership_plan_id') == $plan->id ? 'checked' : '' }}
                        onchange="selectPlan({{ $plan->id }})">
                    <div class="plan-check"></div>
                    <div class="plan-name">{{ $plan->name }}</div>
                    <div class="plan-desc">{{ $plan->description }}</div>
                    <div class="plan-price-big">{{ number_format($plan->price, 2) }} <span>MAD</span></div>
                    <div class="plan-duration">{{ $plan->duration_days }}-day access</div>
                    @if($plan->features)
                    <ul class="plan-features">
                        @foreach($plan->features as $feature)
                        <li><i class="bi bi-check-circle-fill"></i>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    @endif
                </label>
                @endforeach
                </div>

                <button type="submit" class="btn-auth" style="margin-top:28px;">Create Account & Join</button>
            </form>
            <p style="text-align:center; margin-top:24px; color: #ccc; font-size:.85rem; font-family:Inter;">
                Already a member?
                <a href="{{ route('login') }}" style="color:var(--red); text-decoration:none; font-weight:600;">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.innerHTML = isHidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
}
function selectPlan(id) {
    document.querySelectorAll('.plan-option').forEach(el => el.classList.remove('selected'));
    document.getElementById('plan-label-' + id).classList.add('selected');
}
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('photo-img').src = e.target.result;
            document.getElementById('photo-img').style.display = 'block';
            document.getElementById('photo-icon').style.display = 'none';
            document.getElementById('photo-preview').style.border = '2px solid var(--red)';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush


