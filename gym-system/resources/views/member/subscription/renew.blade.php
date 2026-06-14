@extends('layouts.app')
@section('title', 'Renew Membership')

@push('styles')
<style>
    .renew-wrapper { min-height: calc(100vh - 70px); padding: 48px 0; background: #0a0a0a; }
    .plan-option { background: #111; border: 1px solid #222; border-radius: 4px; padding: 20px; cursor: pointer; transition: border-color .2s, background .2s; margin-bottom: 12px; }
    .plan-option:hover { border-color: #ccc; }
    .plan-option.selected { border-color: var(--red); background: rgba(156,163,175,.05); }
    .plan-option input[type=radio] { accent-color: var(--red); margin-right: 12px; }
    .btn-renew { background: var(--red); color: #fff; border: none; border-radius: 4px; font-family: 'Bebas Neue', cursive; font-size: 1.2rem; letter-spacing: 3px; padding: 14px 40px; cursor: pointer; transition: background .2s; width: 100%; margin-top: 24px; }
    .btn-renew:hover { background: var(--red-dark); }
    .info-box { background: rgba(255,193,7,.06); border: 1px solid rgba(255,193,7,.2); border-radius: 4px; padding: 14px 18px; margin-bottom: 24px; color: #ffc107; font-size: .85rem; font-family: Inter; }
</style>
@endpush

@section('content')
<div class="renew-wrapper">
    <div class="container" style="max-width:600px;">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('member.dashboard') }}" style="color: #ccc; text-decoration:none; font-size:.85rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>

        <h2 style="font-family:'Bebas Neue',cursive; font-size:2rem; letter-spacing:3px; color:#fff; margin-bottom:8px;">Renew Membership</h2>
        <p style="color: #ccc; font-family:Inter; font-size:.9rem; margin-bottom:28px;">Choose a plan to extend your membership.</p>

        @php $currentSub = $member->activeSubscription; @endphp
        @if($currentSub && !$currentSub->isExpired())
        <div class="info-box">
            <i class="bi bi-info-circle me-2"></i>
            Your current <strong>{{ $currentSub->membershipPlan->name }}</strong> plan expires on
            <strong>{{ $currentSub->end_date->format('M d, Y') }}</strong>.
            Renewal will start the day after expiry.
        </div>
        @endif

        <form method="POST" action="{{ route('member.subscription.renew') }}" id="renewForm">
            @csrf
            @error('membership_plan_id')
                <div style="color:var(--red); font-size:.85rem; margin-bottom:12px;">{{ $message }}</div>
            @enderror

            @foreach($plans as $plan)
            <label class="plan-option {{ old('membership_plan_id') == $plan->id ? 'selected' : '' }}" id="plan-opt-{{ $plan->id }}">
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <div style="display:flex; align-items:center;">
                        <input type="radio" name="membership_plan_id" value="{{ $plan->id }}"
                            {{ old('membership_plan_id') == $plan->id ? 'checked' : '' }}
                            onchange="selectPlan({{ $plan->id }})">
                        <div>
                            <div style="font-weight:700; color:#fff; font-size:1rem;">{{ $plan->name }}</div>
                            <div style="color: #ddd; font-size:.82rem; font-family:Inter;">{{ $plan->duration_days }} days</div>
                        </div>
                    </div>
                    <div style="font-family:'Bebas Neue',cursive; font-size:1.6rem; color:var(--red);">{{ number_format($plan->price, 0) }} MAD</div>
                </div>
                @if($plan->features)
                <ul class="list-unstyled mb-0" style="margin-top:12px; padding-left:28px;">
                    @foreach($plan->features as $feature)
                    <li style="color: #ddd; font-size:.8rem; font-family:Inter; padding:2px 0;">
                        <i class="bi bi-check-circle-fill" style="color:var(--red); font-size:.65rem; margin-right:6px;"></i>{{ $feature }}
                    </li>
                    @endforeach
                </ul>
                @endif
            </label>
            @endforeach

            <button type="submit" class="btn-renew">Confirm Renewal</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectPlan(id) {
    document.querySelectorAll('.plan-option').forEach(el => el.classList.remove('selected'));
    document.getElementById('plan-opt-' + id).classList.add('selected');
}
</script>
@endpush


