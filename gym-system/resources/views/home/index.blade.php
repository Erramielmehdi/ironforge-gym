@extends('layouts.app')
@section('title', 'IronForge Gym — Forge Your Best Self')

@push('styles')
<style>
    /* ═══════════════════ HERO ═══════════════════ */
    .hero {
        min-height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 65% 40%, rgba(156,163,175,.06) 0%, transparent 55%),
            linear-gradient(160deg, rgba(0,0,0,.92) 0%, rgba(0,0,0,.55) 55%, rgba(0,0,0,.88) 100%),
            url('https://images.unsplash.com/photo-1689877020200-403d8542d95d?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat fixed;
    }
    .hero::after {
        content: '';
        position: absolute; bottom: 0; left: 0; right: 0;
        height: 220px;
        background: linear-gradient(to top, var(--dark), transparent);
        pointer-events: none;
    }
    .hero-vline {
        position: absolute; left: 48px; top: 0; bottom: 0;
        width: 1px;
        background: linear-gradient(to bottom, transparent 0%, rgba(156,163,175,.2) 30%, rgba(156,163,175,.2) 70%, transparent 100%);
    }
    @media (max-width: 767px) { .hero-vline { display: none; } }

    .hero-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: .68rem; letter-spacing: 5px;
        color: var(--red); font-weight: 600;
        text-transform: uppercase; margin-bottom: 22px;
        display: flex; align-items: center; gap: 14px;
    }
    .hero-eyebrow::before { content: ''; display: block; width: 36px; height: 1px; background: var(--red); }

    .hero-title {
        font-family: 'Bebas Neue', cursive;
        font-size: clamp(5rem, 13vw, 10.5rem);
        line-height: .86; color: #fff; margin-bottom: 32px;
    }
    .hero-title .outline {
        -webkit-text-stroke: 1.5px rgba(156,163,175,.5);
        color: transparent;
    }
    .hero-sub {
        font-family: 'Inter', sans-serif; font-size: .96rem;
        color: #ddd; max-width: 400px; margin-bottom: 48px;
        line-height: 1.85;
        padding-left: 16px;
        border-left: 2px solid rgba(255,255,255,.06);
    }

    .btn-cta-primary {
        background: var(--red); color: #fff;
        padding: 15px 44px; border-radius: 3px;
        font-family: 'Bebas Neue', cursive; font-size: 1.1rem;
        letter-spacing: 3px; text-decoration: none; border: none;
        display: inline-block; transition: all .3s;
        position: relative; overflow: hidden;
    }
    .btn-cta-primary::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,.1), transparent);
        transform: translateX(-100%); transition: transform .5s;
    }
    .btn-cta-primary:hover::before { transform: translateX(100%); }
    .btn-cta-primary:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 40px rgba(156,163,175,.15); }

    .btn-cta-ghost {
        background: transparent; color: #ddd;
        padding: 15px 44px; border-radius: 3px;
        font-family: 'Bebas Neue', cursive; font-size: 1.1rem;
        letter-spacing: 3px; text-decoration: none;
        border: 1px solid rgba(255,255,255,.1);
        display: inline-block; transition: all .3s;
    }
    .btn-cta-ghost:hover { border-color: rgba(255,255,255,.25); color: #ddd; }

    .hero-stats { display: flex; margin-top: 60px; padding-top: 40px; border-top: 1px solid rgba(255,255,255,.05); flex-wrap: wrap; gap: 0; }
    .hero-stat { padding: 0 36px; border-right: 1px solid rgba(255,255,255,.06); }
    .hero-stat:first-child { padding-left: 0; }
    .hero-stat:last-child { border-right: none; }
    .hero-stat-num { font-family: 'Bebas Neue', cursive; font-size: 2.6rem; color: #e0e0e8; line-height: 1; }
    .hero-stat-lbl { font-family: 'Inter', sans-serif; font-size: .62rem; letter-spacing: 3px; color: #ddd; text-transform: uppercase; margin-top: 5px; }

    .scroll-cue {
        position: absolute; bottom: 48px; left: 50%;
        transform: translateX(-50%); z-index: 2;
        display: flex; flex-direction: column; align-items: center;
        gap: 10px; color: #bbb;
        font-family: 'Inter', sans-serif; font-size: .58rem; letter-spacing: 3px; text-transform: uppercase;
    }
    .scroll-cue-bar { width: 1px; height: 52px; background: linear-gradient(to bottom, transparent, var(--red)); animation: scrollDrop 2s ease-in-out infinite; }
    @keyframes scrollDrop { 0%,100% { transform: scaleY(0); transform-origin: top; } 50% { transform: scaleY(1); transform-origin: top; } }

    @media (max-width: 767px) {
        .hero { padding: 100px 0 80px; min-height: 100svh; }
        .hero-stats { gap: 20px; }
        .hero-stat { padding: 0 16px; }
        .btn-cta-primary, .btn-cta-ghost { padding: 14px 32px; font-size: 1rem; }
        .scroll-cue { display: none; }
    }

    /* ═══════════════════ MARQUEE ═══════════════════ */
    .marquee-wrap {
        background: var(--dark2);
        border-top: 1px solid rgba(255,255,255,.06);
        border-bottom: 1px solid rgba(255,255,255,.06);
        padding: 18px 0; overflow: hidden;
    }
    .marquee-track { display: flex; animation: marqueeRoll 26s linear infinite; white-space: nowrap; }
    .marquee-word { font-family: 'Bebas Neue', cursive; font-size: .9rem; letter-spacing: 5px; color: #5a5a6e; padding: 0 36px; flex-shrink: 0; }
    .marquee-dot { color: var(--red); opacity: .7; padding: 0 6px; flex-shrink: 0; font-family: 'Bebas Neue', cursive; font-size: .9rem; }
    @keyframes marqueeRoll { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* ═══════════════════ SECTION COMMONS ═══════════════════ */
    .section-eyebrow {
        font-family: 'Inter', sans-serif; font-size: .65rem;
        letter-spacing: 5px; color: var(--red); font-weight: 600;
        text-transform: uppercase; margin-bottom: 14px;
        display: flex; align-items: center; gap: 14px;
    }
    .section-eyebrow::before { content: ''; display: block; width: 28px; height: 1px; background: var(--red); }
    .section-title { font-size: clamp(2.8rem, 5vw, 4.2rem); color: #e8e8f0; line-height: .96; margin-bottom: 0; }
    .section-sub { font-family: 'Inter', sans-serif; color: #ccc; max-width: 480px; margin-top: 18px; line-height: 1.85; font-size: .9rem; }

    /* ═══════════════════ PLANS ═══════════════════ */
    #plans { background: var(--dark2); padding: 130px 0; position: relative; }
    #plans::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse at 50% 0%, rgba(156,163,175,.04) 0%, transparent 65%);
        pointer-events: none;
    }

    .plan-card {
        background: rgba(0,0,0,.4);
        border: 1px solid rgba(255,255,255,.05);
        border-radius: 8px; padding: 48px 34px;
        position: relative; overflow: hidden;
        transition: transform .4s cubic-bezier(.2,0,.2,1), border-color .35s, box-shadow .35s;
        height: 100%;
        backdrop-filter: blur(8px);
    }
    .plan-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0;
        height: 1px; background: transparent; transition: background .35s;
    }
    .plan-card:hover { transform: translateY(-10px); border-color: rgba(156,163,175,.18); box-shadow: 0 28px 70px rgba(0,0,0,.5); }
    .plan-card.featured { border-color: rgba(156,163,175,.2); }
    .plan-card.featured::before { background: linear-gradient(90deg, transparent, var(--red), transparent); }
    .plan-card.featured:hover { box-shadow: 0 28px 70px rgba(0,0,0,.5), 0 0 60px rgba(156,163,175,.06); }

    .plan-badge {
        position: absolute; top: 22px; right: 22px;
        background: var(--red); color: #fff;
        font-family: 'Inter', sans-serif; font-size: .58rem;
        font-weight: 700; letter-spacing: 2px; padding: 5px 12px;
        border-radius: 2px; text-transform: uppercase;
    }
    .plan-type { font-family: 'Inter', sans-serif; font-size: .65rem; color: #bbb; letter-spacing: 4px; text-transform: uppercase; margin-bottom: 22px; font-weight: 600; }
    .plan-price-num { font-family: 'Bebas Neue', cursive; font-size: 5.2rem; color: #e8e8f0; line-height: 1; }
    .plan-price-cur { font-family: 'Bebas Neue', cursive; font-size: 1.3rem; color: var(--red); vertical-align: super; }
    .plan-price-dur { font-family: 'Inter', sans-serif; font-size: .72rem; color: #bbb; display: block; margin-top: 6px; }
    .plan-desc { font-family: 'Inter', sans-serif; font-size: .84rem; color: #ccc; line-height: 1.7; margin: 22px 0; }
    .plan-divider { height: 1px; background: rgba(255,255,255,.04); margin: 26px 0; }
    .plan-feat { list-style: none; padding: 0; margin: 0; }
    .plan-feat li { padding: 9px 0; color: #ddd; font-family: 'Inter', sans-serif; font-size: .85rem; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,.03); }
    .plan-feat li:last-child { border-bottom: none; }
    .plan-feat li i { color: var(--red); font-size: .7rem; flex-shrink: 0; }
    .btn-plan {
        display: block; width: 100%; padding: 15px; text-align: center;
        border-radius: 4px; font-family: 'Bebas Neue', cursive;
        font-size: 1rem; letter-spacing: 3px; text-decoration: none;
        margin-top: 30px; transition: all .3s;
    }
    .btn-plan-outline { border: 1px solid rgba(255,255,255,.07); color: #ccc; }
    .btn-plan-outline:hover { border-color: var(--red); color: var(--red); background: rgba(156,163,175,.04); }
    .btn-plan-solid { background: var(--red); color: #fff; border: 1px solid var(--red); }
    .btn-plan-solid:hover { background: var(--red-dark); color: #fff; transform: translateY(-1px); }

    /* ═══════════════════ TESTIMONIALS ═══════════════════ */
    #testimonials { background: var(--dark); padding: 130px 0; }

    .testi-card {
        background: var(--dark2);
        border: 1px solid rgba(255,255,255,.05);
        border-radius: 10px; padding: 40px;
        height: 100%; transition: border-color .3s, transform .35s;
        position: relative; overflow: hidden;
    }
    .testi-card::before {
        content: ''; position: absolute;
        top: 0; left: 0; right: 0; height: 1px;
        background: transparent; transition: background .3s;
    }
    .testi-card:hover { border-color: rgba(156,163,175,.15); transform: translateY(-5px); }
    .testi-card:hover::before { background: linear-gradient(90deg, transparent, rgba(156,163,175,.25), transparent); }

    .testi-quote { font-size: 4rem; color: rgba(255,255,255,.04); font-family: Georgia, serif; line-height: .8; margin-bottom: 20px; user-select: none; }
    .testi-stars { color: #ffd60a; font-size: .82rem; letter-spacing: 3px; margin-bottom: 18px; }
    .testi-text { font-family: 'Inter', sans-serif; font-size: .88rem; color: #ddd; line-height: 1.85; margin-bottom: 32px; }
    .testi-avatar { width: 46px; height: 46px; border-radius: 50%; background: rgba(156,163,175,.08); border: 1px solid rgba(255,255,255,.06); display: flex; align-items: center; justify-content: center; font-family: 'Bebas Neue', cursive; font-size: 1.2rem; color: var(--red); flex-shrink: 0; }
    .testi-name { font-weight: 700; color: #ddd; font-size: .9rem; font-family: 'Rajdhani', sans-serif; }
    .testi-since { font-size: .72rem; color: #bbb; font-family: 'Inter', sans-serif; }

    /* ═══════════════════ ABOUT ═══════════════════ */
    #about { background: var(--dark2); padding: 130px 0; }

    .about-img-frame {
        position: relative; padding: 0 24px 24px 0;
    }
    .about-img-frame::after {
        content: ''; position: absolute;
        top: 16px; right: 0; bottom: 0; left: 32px;
        border: 1px solid rgba(156,163,175,.12);
        border-radius: 6px; z-index: 0;
    }
    .about-img-frame img {
        width: 100%; height: 560px; object-fit: cover;
        border-radius: 4px; filter: brightness(.82) contrast(1.06);
        position: relative; z-index: 1; display: block;
    }

    .feat-item { display: flex; gap: 20px; margin-bottom: 32px; align-items: flex-start; }
    .feat-icon {
        width: 52px; height: 52px;
        background: rgba(156,163,175,.05);
        border: 1px solid rgba(255,255,255,.06);
        border-radius: 10px; display: flex; align-items: center; justify-content: center;
        color: var(--red); font-size: 1.3rem; flex-shrink: 0;
        transition: all .3s;
    }
    .feat-item:hover .feat-icon { background: rgba(156,163,175,.1); border-color: rgba(156,163,175,.2); }
    .feat-item h5 { color: #bbc; font-size: .98rem; font-family: 'Rajdhani', sans-serif; font-weight: 700; letter-spacing: 1px; margin-bottom: 4px; }
    .feat-item p { color: #ccc; font-size: .83rem; font-family: 'Inter', sans-serif; margin: 0; line-height: 1.65; }

    .achievements-bar {
        display: grid; grid-template-columns: repeat(4, 1fr);
        border: 1px solid rgba(255,255,255,.05);
        border-radius: 8px; overflow: hidden; margin-top: 48px;
        background: rgba(0,0,0,.3);
    }
    .ach-item { padding: 24px 20px; border-right: 1px solid rgba(255,255,255,.05); text-align: center; }
    .ach-item:last-child { border-right: none; }
    .ach-num { font-family: 'Bebas Neue', cursive; font-size: 2.4rem; color: var(--red); line-height: 1; }
    .ach-lbl { font-family: 'Inter', sans-serif; font-size: .62rem; letter-spacing: 2.5px; color: #bbb; text-transform: uppercase; margin-top: 5px; }

    @media (max-width: 991px) { .achievements-bar { grid-template-columns: repeat(2, 1fr); } .achievements-bar .ach-item:nth-child(2) { border-right: none; } .achievements-bar .ach-item:nth-child(3), .achievements-bar .ach-item:nth-child(4) { border-top: 1px solid rgba(255,255,255,.05); } }

    /* ═══════════════════ CONTACT ═══════════════════ */
    #contact { background: var(--dark); padding: 130px 0; }

    .contact-form-box {
        background: var(--dark2);
        border: 1px solid rgba(255,255,255,.05);
        border-radius: 10px; padding: 56px 52px;
        position: relative; overflow: hidden;
    }
    .contact-form-box::before {
        content: ''; position: absolute;
        top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(156,163,175,.18), transparent);
    }
    .f-label { font-family: 'Inter', sans-serif; font-size: .64rem; letter-spacing: 2.5px; color: #bbb; font-weight: 600; text-transform: uppercase; display: block; margin-bottom: 8px; }
    .f-input {
        background: rgba(0,0,0,.5); border: 1px solid rgba(255,255,255,.06);
        color: #ccc; padding: 13px 16px; border-radius: 5px;
        width: 100%; font-family: 'Rajdhani', sans-serif; font-size: .95rem;
        transition: border-color .25s, box-shadow .25s; outline: none;
    }
    .f-input:focus { border-color: rgba(156,163,175,.4); box-shadow: 0 0 0 3px rgba(156,163,175,.05); }
    .f-input::placeholder { color: #222; }
    textarea.f-input { resize: vertical; min-height: 148px; }

    .ci-item { display: flex; align-items: flex-start; gap: 20px; margin-bottom: 36px; }
    .ci-icon { width: 52px; height: 52px; background: rgba(156,163,175,.05); border: 1px solid rgba(255,255,255,.06); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--red); font-size: 1.2rem; flex-shrink: 0; }
    .ci-item h6 { font-family: 'Rajdhani', sans-serif; font-weight: 700; color: #ccc; font-size: .88rem; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 4px; }
    .ci-item p { color: #ccc; font-family: 'Inter', sans-serif; font-size: .85rem; margin: 0; line-height: 1.6; }

    @media (max-width: 767px) {
        #plans, #about, #testimonials, #contact { padding: 90px 0; }
        .about-img-frame img { height: 300px; }
        .contact-form-box { padding: 32px 22px; }
        .plan-card { padding: 36px 26px; }
    }
</style>
@endpush

@section('content')

{{-- ═══════════════════ HERO ═══════════════════ --}}
<section class="hero">
    <div class="hero-vline"></div>
    <div class="container position-relative" style="z-index:2;">
        <div class="row">
            <div class="col-lg-8 col-xl-7">
                <div class="hero-eyebrow fade-up">Welcome to IronForge Gym</div>
                <h1 class="hero-title fade-up" style="animation-delay:.12s;">
                    FORGE<br>YOUR<br><span class="outline">LIMITS</span>
                </h1>
                <p class="hero-sub fade-up" style="animation-delay:.24s;">
                    Elite training facility. World-class coaches. Programs built to push you beyond what you thought possible.
                </p>
                <div class="d-flex gap-3 flex-wrap fade-up" style="animation-delay:.34s;">
                    <a href="{{ route('register') }}" class="btn-cta-primary">Start Today</a>
                    <a href="#plans" class="btn-cta-ghost">View Plans</a>
                </div>
                <div class="hero-stats fade-up" style="animation-delay:.46s;">
                    <div class="hero-stat"><div class="hero-stat-num">500+</div><div class="hero-stat-lbl">Members</div></div>
                    <div class="hero-stat"><div class="hero-stat-num">15+</div><div class="hero-stat-lbl">Coaches</div></div>
                    <div class="hero-stat"><div class="hero-stat-num">8</div><div class="hero-stat-lbl">Years</div></div>
                    <div class="hero-stat"><div class="hero-stat-num">24/7</div><div class="hero-stat-lbl">Access</div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-cue"><div class="scroll-cue-bar"></div>Scroll</div>
</section>

{{-- ═══════════════════ MARQUEE ═══════════════════ --}}
<div class="marquee-wrap">
    <div class="marquee-track" aria-hidden="true">
        @php $words = ['STRENGTH','ENDURANCE','POWER','DISCIPLINE','RESULTS','COMMUNITY','PERFORMANCE','DEDICATION','CONSISTENCY','IRON']; @endphp
        @for ($i = 0; $i < 3; $i++)
            @foreach($words as $w)
                <span class="marquee-word">{{ $w }}</span>
                <span class="marquee-dot">·</span>
            @endforeach
        @endfor
    </div>
</div>

{{-- ═══════════════════ PLANS ═══════════════════ --}}
<section id="plans">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-6 reveal-left">
                <div class="section-eyebrow">Membership Plans</div>
                <h2 class="section-title">CHOOSE YOUR <span style="color:var(--red);">PATH</span></h2>
            </div>
            <div class="col-lg-6 reveal-right">
                <p class="section-sub ms-lg-auto text-lg-end">No hidden fees. Cancel anytime. Every plan includes full access to our world-class facilities.</p>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($plans as $i => $plan)
            <div class="col-lg-4 col-md-6 reveal reveal-delay-{{ $i + 1 }}">
                <div class="plan-card {{ $i === 1 ? 'featured' : '' }}">
                    @if($i === 1)<div class="plan-badge">Most Popular</div>@endif
                    <div class="plan-type">{{ $plan->name }}</div>
                    <div>
                        <span class="plan-price-cur">MAD</span>
                        <span class="plan-price-num">{{ number_format($plan->price, 0) }}</span>
                    </div>
                    <span class="plan-price-dur">{{ $plan->duration_days }}-day access · No commitment</span>
                    <p class="plan-desc">{{ $plan->description }}</p>
                    <div class="plan-divider"></div>
                    <ul class="plan-feat">
                        @if($plan->features)
                            @foreach($plan->features as $feature)
                            <li><i class="bi bi-check-circle-fill"></i>{{ $feature }}</li>
                            @endforeach
                        @endif
                    </ul>
                    <a href="{{ route('register') }}" class="btn-plan {{ $i === 1 ? 'btn-plan-solid' : 'btn-plan-outline' }}">Get Started</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════ ABOUT ═══════════════════ --}}
<section id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 reveal-left">
                <div class="about-img-frame">
                    <img src="https://images.unsplash.com/photo-1778828494354-9b717d36dc99?q=80&w=2070&auto=format&fit=crop" alt="IronForge Gym">
                </div>
            </div>
            <div class="col-lg-7 reveal-right">
                <div class="section-eyebrow">About IronForge</div>
                <h2 class="section-title mb-4">MORE THAN A <span style="color:var(--red);">GYM</span></h2>
                <p style="font-family:'Inter',sans-serif; color: #ccc; line-height:1.9; margin-bottom:40px; font-size:.9rem;">
                    Founded in 2016, IronForge has been the premier destination for serious athletes and beginners alike. Our philosophy: provide elite equipment, expert coaching, and a community that drives results.
                </p>
                <div>
                    <div class="feat-item">
                        <div class="feat-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <div><h5>State-of-the-Art Equipment</h5><p>Over $2M invested in cutting-edge strength and cardio machines, updated annually.</p></div>
                    </div>
                    <div class="feat-item">
                        <div class="feat-icon"><i class="bi bi-people-fill"></i></div>
                        <div><h5>Expert Coaching</h5><p>Certified personal trainers with decades of combined experience in elite sport.</p></div>
                    </div>
                    <div class="feat-item">
                        <div class="feat-icon"><i class="bi bi-heart-pulse-fill"></i></div>
                        <div><h5>Personalized Programs</h5><p>Custom nutrition and training plans built around your goals and schedule.</p></div>
                    </div>
                    <div class="feat-item" style="margin-bottom:0;">
                        <div class="feat-icon"><i class="bi bi-shield-fill-check"></i></div>
                        <div><h5>Safe & Clean Environment</h5><p>Rigorous cleaning protocols, 24/7 security, and spacious training areas.</p></div>
                    </div>
                </div>
                <div class="achievements-bar">
                    <div class="ach-item"><div class="ach-num">500+</div><div class="ach-lbl">Members</div></div>
                    <div class="ach-item"><div class="ach-num">15+</div><div class="ach-lbl">Coaches</div></div>
                    <div class="ach-item"><div class="ach-num">8</div><div class="ach-lbl">Years</div></div>
                    <div class="ach-item"><div class="ach-num">98%</div><div class="ach-lbl">Satisfaction</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════ TESTIMONIALS ═══════════════════ --}}
<section id="testimonials">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-eyebrow" style="justify-content:center;">Members Say</div>
            <h2 class="section-title">REAL <span style="color:var(--red);">RESULTS</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 reveal reveal-delay-1">
                <div class="testi-card">
                    <div class="testi-quote">"</div>
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">IronForge completely transformed my physique in 6 months. The coaches actually care about your progress and push you beyond your limits every session.</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="testi-avatar">Y</div>
                        <div><div class="testi-name">Youssef B.</div><div class="testi-since">Member since 2022</div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 reveal reveal-delay-2">
                <div class="testi-card">
                    <div class="testi-quote">"</div>
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">Best gym I've ever been to. Top-tier equipment, a genuinely motivating atmosphere, and a community that keeps you coming back. Worth every penny.</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="testi-avatar">F</div>
                        <div><div class="testi-name">Fatima Z.</div><div class="testi-since">Member since 2023</div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 reveal reveal-delay-3">
                <div class="testi-card">
                    <div class="testi-quote">"</div>
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">I was a complete beginner when I joined. The trainers built a program just for me and I've never felt stronger or more confident in my entire life.</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="testi-avatar">A</div>
                        <div><div class="testi-name">Amine K.</div><div class="testi-since">Member since 2024</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════ CONTACT ═══════════════════ --}}
<section id="contact">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 reveal-left">
                <div class="section-eyebrow">Get In Touch</div>
                <h2 class="section-title mb-4">LET'S <span style="color:var(--red);">TALK</span></h2>
                <p style="font-family:'Inter',sans-serif; color: #ccc; line-height:1.9; margin-bottom:52px; font-size:.9rem;">Have questions about membership, facilities, or training programs? Our team is ready to help you take the first step.</p>
                <div class="ci-item"><div class="ci-icon"><i class="bi bi-geo-alt-fill"></i></div><div><h6>Location</h6><p>Rue Ibn Sina, Casablanca 20000, Maroc</p></div></div>
                <div class="ci-item"><div class="ci-icon"><i class="bi bi-telephone-fill"></i></div><div><h6>Phone</h6><p>+212 6 22 34 56 78</p></div></div>
                <div class="ci-item"><div class="ci-icon"><i class="bi bi-envelope-fill"></i></div><div><h6>Email</h6><p>ironforge@gmail.com</p></div></div>
                <div class="ci-item" style="margin-bottom:0;"><div class="ci-icon"><i class="bi bi-clock-fill"></i></div><div><h6>Hours</h6><p>Mon–Fri: 5am–11pm<br>Sat: 6am–10pm · Sun: 7am–9pm</p></div></div>
            </div>
            <div class="col-lg-7 reveal-right">
                <div class="contact-form-box">
                    @if(session('success'))
                    <div style="background:rgba(34,197,94,.07); border:1px solid rgba(34,197,94,.2); border-radius:5px; padding:14px 18px; margin-bottom:28px; color:#4ade80; font-family:'Inter',sans-serif; font-size:.86rem;">
                        <i class="bi bi-check-circle me-2"></i>Your message was sent. We'll be in touch shortly.
                    </div>
                    @endif
                    <h3 style="font-family:'Bebas Neue',cursive; font-size:2rem; color:#e0e0e8; letter-spacing:3px; margin-bottom:32px;">SEND A MESSAGE</h3>
                    <form method="POST" action="{{ route('contact') }}">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="f-label">Your Name</label>
                                <input type="text" name="name" class="f-input" placeholder="John Doe" value="{{ old('name') }}" required>
                                @error('name')<div style="color:var(--red); font-size:.78rem; margin-top:5px; font-family:Inter;">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="f-label">Email Address</label>
                                <input type="email" name="email" class="f-input" placeholder="john@email.com" value="{{ old('email') }}" required>
                                @error('email')<div style="color:var(--red); font-size:.78rem; margin-top:5px; font-family:Inter;">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="f-label">Subject</label>
                                <input type="text" name="subject" class="f-input" placeholder="Membership Inquiry" value="{{ old('subject') }}">
                            </div>
                            <div class="col-12">
                                <label class="f-label">Message</label>
                                <textarea name="message" class="f-input" placeholder="Tell us how we can help...">{{ old('message') }}</textarea>
                                @error('message')<div style="color:var(--red); font-size:.78rem; margin-top:5px; font-family:Inter;">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" style="display:block; width:100%; padding:16px; background:var(--red); color:#fff; border:none; border-radius:5px; font-family:'Bebas Neue',cursive; font-size:1.1rem; letter-spacing:3px; cursor:pointer; transition:all .3s;" onmouseover="this.style.background='var(--red-dark)';this.style.transform='translateY(-2px)'" onmouseout="this.style.background='var(--red)';this.style.transform=''">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Google Maps --}}
        <div class="row mt-5 reveal">
            <div class="col-12">
                <div style="border-radius:10px; overflow:hidden; border:1px solid rgba(255,255,255,.06);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d106376.60987523376!2d-7.619192456604003!3d33.58831490247989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7d2939d8b6479%3A0xce9c31e61ec7e4e8!2sCasablanca%2C%20Morocco!5e0!3m2!1sen!2sma!4v1716374400000!5m2!1sen!2sma"
                        width="100%" height="360" style="border:0; display:block; filter:grayscale(1) invert(1) contrast(.85);"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

