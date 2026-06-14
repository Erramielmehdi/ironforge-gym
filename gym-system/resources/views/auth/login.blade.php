@extends('layouts.app')
@section('title', 'Login')

@push('styles')
<style>
    .auth-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 16px;
        background: url('https://images.unsplash.com/photo-1770513649465-2c60c8039806?q=80&w=987&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') center/cover no-repeat fixed;
        position: relative; }
    .auth-wrapper::before { content: ''; position: absolute; inset: 0; background: rgba(0,0,0,.78); }
    .auth-card { width: 100%; max-width: 440px; background: rgba(10,10,10,.92); border: 1px solid #2a2a2a; border-radius: 4px; overflow: hidden; position: relative; z-index: 1; backdrop-filter: blur(4px); }
    .auth-header { padding: 40px 40px 32px; border-bottom: 1px solid #1a1a1a; text-align: center; }
    .auth-body { padding: 36px 40px 40px; }
    .form-group { margin-bottom: 20px; }
    .form-label-auth { font-size: .72rem; letter-spacing: 2px; color: #ccc; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 8px; }
    .form-input-auth { background: #0a0a0a; border: 1px solid #222; color: #fff; padding: 13px 16px; border-radius: 2px; width: 100%; font-family: 'Rajdhani', sans-serif; font-size: 1rem; transition: border-color .2s; outline: none; }
    .form-input-auth:focus { border-color: #9ca3af; }
    .form-input-auth.is-invalid { border-color: #ef4444; }
    .form-input-auth.is-invalid:focus { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239,68,68,.1); }
    .form-input-auth::placeholder { color: #ccc; }
    .pw-wrap { position: relative; }
    .pw-wrap .form-input-auth { padding-right: 44px; }
    .pw-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #555; cursor: pointer; padding: 0; font-size: 1rem; transition: color .2s; }
    .pw-toggle:hover { color: #ddd; }
    .btn-auth { display: block; width: 100%; padding: 14px; background: var(--red); color: #fff; border: none; border-radius: 2px; font-family: 'Bebas Neue', cursive; font-size: 1.2rem; letter-spacing: 3px; cursor: pointer; transition: background .2s; }
    .btn-auth:hover { background: var(--red-dark); }
    .invalid-feedback-custom { color: #ef4444; font-size: .8rem; margin-top: 5px; }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" style="font-family:'Bebas Neue',cursive; font-size:2rem; color:var(--red); text-decoration:none; letter-spacing:3px;">
                IRON<span style="color:#fff;">FORGE</span>
            </a>
            <h2 style="font-size:1.8rem; margin-top:16px; color:#fff;">WELCOME BACK</h2>
            <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Sign in to your account</p>
        </div>
        <div class="auth-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label-auth">Email Address</label>
                    <input type="email" name="email" class="form-input-auth @error('email') is-invalid @enderror" placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="invalid-feedback-custom">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label-auth">Password</label>
                    <div class="pw-wrap">
                        <input type="password" name="password" id="login_password" class="form-input-auth @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('login_password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')<div class="invalid-feedback-custom">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex justify-content-between align-items-center mb-28" style="margin-bottom:24px;">
                    <label style="display:flex; align-items:center; gap:8px; color: #ddd; font-size:.85rem; cursor:pointer;">
                        <input type="checkbox" name="remember" style="accent-color:var(--red);"> Remember me
                    </label>
                </div>
                <button type="submit" class="btn-auth">Sign In</button>
            </form>
            <p style="text-align:center; margin-top:24px; color: #ccc; font-size:.85rem; font-family:Inter;">
                Don't have an account?
                <a href="{{ route('register') }}" style="color:var(--red); text-decoration:none; font-weight:600;">Join IronForge</a>
            </p>
            <div style="background: rgba(156,163,175,.05); border: 1px solid rgba(156,163,175,.15); border-radius:4px; padding:14px; margin-top:20px;">
                <p style="color:#ccc; font-size:.78rem; font-family:Inter; margin:0; text-align:center;">
                    <strong style="color:var(--red);">Admin Demo:</strong> admin@ironforge.com / admin123
                </p>
            </div>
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
</script>
@endpush


