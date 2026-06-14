@extends('layouts.app')
@section('title', 'Card Payment')

@push('styles')
<style>
    .pay-wrapper {
        min-height: calc(100vh - 70px);
        padding: 48px 0 80px;
        background: #07070a;
        display: flex; align-items: flex-start; justify-content: center;
    }
    .pay-box {
        width: 100%; max-width: 480px;
        padding: 0 16px;
    }

    /* ── Card visual ── */
    .card-visual {
        width: 100%; height: 200px;
        border-radius: 16px;
        background: linear-gradient(135deg, #1c1c24 0%, #2a2a36 60%, #1a1a22 100%);
        border: 1px solid rgba(255,255,255,.08);
        padding: 28px 28px 24px;
        position: relative; overflow: hidden;
        margin-bottom: 32px;
        box-shadow: 0 20px 60px rgba(0,0,0,.5);
    }
    .card-visual::before {
        content: '';
        position: absolute; top: -40px; right: -40px;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(156,163,175,.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .card-chip {
        width: 40px; height: 30px;
        background: linear-gradient(135deg, #b8a060, #d4b870);
        border-radius: 5px;
        margin-bottom: 22px;
        position: relative; z-index: 1;
    }
    .card-chip::after {
        content: '';
        position: absolute; inset: 4px;
        border: 1px solid rgba(0,0,0,.2);
        border-radius: 3px;
    }
    .card-number-display {
        font-family: 'Courier New', monospace;
        font-size: 1.3rem; letter-spacing: 4px;
        color: #e0e0e8; margin-bottom: 18px;
        position: relative; z-index: 1;
    }
    .card-bottom { display: flex; justify-content: space-between; align-items: flex-end; position: relative; z-index: 1; }
    .card-label { font-family: 'Inter', sans-serif; font-size: .55rem; letter-spacing: 2px; color: #ccc; text-transform: uppercase; margin-bottom: 3px; }
    .card-value { font-family: 'Rajdhani', sans-serif; font-size: .92rem; font-weight: 600; color: #ccc; letter-spacing: 1px; }
    .card-brand { font-family: 'Bebas Neue', cursive; font-size: 1.5rem; letter-spacing: 2px; color: rgba(255,255,255,.15); }

    /* ── Form ── */
    .f-group { margin-bottom: 20px; }
    .f-label { font-size: .68rem; letter-spacing: 2px; color: #ccc; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 8px; font-family: 'Inter', sans-serif; }
    .f-input {
        background: #0d0d10; border: 1px solid #1e1e26;
        color: #e0e0e0; padding: 13px 16px; border-radius: 6px;
        width: 100%; font-family: 'Rajdhani', sans-serif; font-size: 1rem;
        transition: border-color .2s, box-shadow .2s; outline: none;
        letter-spacing: 1px;
    }
    .f-input:focus { border-color: var(--red); box-shadow: 0 0 0 3px rgba(156,163,175,.07); }
    .f-input::placeholder { color: #444; letter-spacing: 1px; }

    .btn-pay {
        display: block; width: 100%; padding: 15px;
        background: var(--red); color: #fff; border: none; border-radius: 6px;
        font-family: 'Bebas Neue', cursive; font-size: 1.2rem; letter-spacing: 3px;
        cursor: pointer; transition: background .2s, transform .15s;
        margin-top: 8px;
    }
    .btn-pay:hover { background: var(--red-dark); transform: translateY(-1px); }
    .btn-pay:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    .secure-badge {
        display: flex; align-items: center; justify-content: center;
        gap: 8px; margin-top: 16px;
        color: #555; font-family: 'Inter', sans-serif; font-size: .75rem;
    }
    .secure-badge i { color: #4caf50; font-size: .8rem; }

    .plan-summary {
        background: #0d0d10; border: 1px solid #1e1e26;
        border-radius: 6px; padding: 14px 18px;
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 28px;
    }
    .plan-summary-name { font-family: 'Rajdhani', sans-serif; font-weight: 700; color: #ccc; font-size: .95rem; }
    .plan-summary-price { font-family: 'Bebas Neue', cursive; font-size: 1.4rem; color: var(--red); }

    /* Processing overlay */
    .processing-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,.9); z-index: 9999;
        flex-direction: column; align-items: center; justify-content: center; gap: 20px;
    }
    .processing-overlay.show { display: flex; }
    .proc-spinner {
        width: 52px; height: 52px;
        border: 3px solid #1a1a1a; border-top-color: var(--red);
        border-radius: 50%; animation: spin .8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .proc-text { font-family: 'Bebas Neue', cursive; font-size: 1.4rem; letter-spacing: 3px; color: #ccc; }
    .proc-sub { font-family: 'Inter', sans-serif; font-size: .8rem; color: #ddd; }
</style>
@endpush

@section('content')
<div class="pay-wrapper">
    <div class="pay-box">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('member.subscription.renew') }}" style="color:#ccc; text-decoration:none; font-size:.85rem;">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>

        <h2 style="font-family:'Bebas Neue',cursive; font-size:1.8rem; letter-spacing:3px; color:#fff; margin-bottom:6px;">Card Payment</h2>
        <p style="color:#ddd; font-family:Inter; font-size:.82rem; margin-bottom:24px;">Enter your card details to complete the payment.</p>

        {{-- Plan summary --}}
        <div class="plan-summary">
            <div>
                <div class="plan-summary-name">{{ $plan->name }}</div>
                <div style="font-family:Inter; font-size:.75rem; color:#ddd;">{{ $plan->duration_days }}-day membership</div>
            </div>
            <div class="plan-summary-price">{{ number_format($plan->price, 2) }} MAD</div>
        </div>

        {{-- Card visual --}}
        <div class="card-visual">
            <div class="card-chip"></div>
            <div class="card-number-display" id="cardDisplay">•••• •••• •••• ••••</div>
            <div class="card-bottom">
                <div>
                    <div class="card-label">Card Holder</div>
                    <div class="card-value" id="holderDisplay">FULL NAME</div>
                </div>
                <div>
                    <div class="card-label">Expires</div>
                    <div class="card-value" id="expiryDisplay">MM/YY</div>
                </div>
                <div class="card-brand" id="brandDisplay">VISA</div>
            </div>
        </div>

        {{-- Payment form --}}
        <form method="POST" action="{{ route('payment.virtual.process') }}" id="cardForm" onsubmit="handleSubmit(event)">
            @csrf
            <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
            <input type="hidden" name="payment_id" value="{{ $payment->id }}">

            <div class="f-group">
                <label class="f-label">Card Number</label>
                <input type="text" class="f-input" id="cardNumber" name="card_number"
                    placeholder="1234 5678 9012 3456" maxlength="19"
                    oninput="formatCard(this)" autocomplete="cc-number" required>
            </div>

            <div class="f-group">
                <label class="f-label">Card Holder Name</label>
                <input type="text" class="f-input" id="holderName" name="holder_name"
                    placeholder="JOHN DOE"
                    oninput="document.getElementById('holderDisplay').textContent = this.value.toUpperCase() || 'FULL NAME'"
                    autocomplete="cc-name" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="f-group">
                    <label class="f-label">Expiry Date</label>
                    <input type="text" class="f-input" id="expiry" name="expiry"
                        placeholder="MM/YY" maxlength="5"
                        oninput="formatExpiry(this)" autocomplete="cc-exp" required>
                </div>
                <div class="f-group">
                    <label class="f-label">CVV</label>
                    <input type="password" class="f-input" name="cvv"
                        placeholder="•••" maxlength="4"
                        autocomplete="cc-csc" required>
                </div>
            </div>

            <button type="submit" class="btn-pay" id="payBtn">
                <i class="bi bi-lock-fill me-2"></i>
                Pay {{ number_format($plan->price, 2) }} MAD
            </button>
        </form>

        <div class="secure-badge">
            <i class="bi bi-shield-fill-check"></i>
            256-bit SSL encrypted · Your card data is never stored
        </div>
    </div>
</div>

{{-- Processing overlay --}}
<div class="processing-overlay" id="processingOverlay">
    <div class="proc-spinner"></div>
    <div class="proc-text">Processing Payment</div>
    <div class="proc-sub">Please do not close this window...</div>
</div>
@endsection

@push('scripts')
<script>
function formatCard(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = v.replace(/(.{4})/g, '$1 ').trim();

    const display = v.padEnd(16, '•');
    const formatted = display.replace(/(.{4})/g, '$1 ').trim();
    document.getElementById('cardDisplay').textContent = formatted;

    const brand = v.startsWith('4') ? 'VISA' :
                  v.startsWith('5') ? 'MASTERCARD' :
                  v.startsWith('3') ? 'AMEX' : 'CARD';
    document.getElementById('brandDisplay').textContent = brand;
}

function formatExpiry(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 4);
    if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2);
    input.value = v;
    document.getElementById('expiryDisplay').textContent = v || 'MM/YY';
}

function handleSubmit(e) {
    e.preventDefault();
    const btn = document.getElementById('payBtn');
    btn.disabled = true;
    document.getElementById('processingOverlay').classList.add('show');
    // Simulate 2s processing delay then submit
    setTimeout(() => document.getElementById('cardForm').submit(), 2000);
}
</script>
@endpush
