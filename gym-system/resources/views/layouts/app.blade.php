<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IronForge Gym') | IronForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --red:      #9ca3af;
            --red-dark: #6b7280;
            --gold:     #ffd60a;
            --dark:     #07070a;
            --dark2:    #0d0d10;
            --dark3:    #141418;
            --dark4:    #1c1c21;
            --border:   rgba(255,255,255,.06);
            --gray:     #555;
            --text:     #b0b4bc;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { background: var(--dark); color: var(--text); font-family: 'Rajdhani', sans-serif; overflow-x: hidden; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Bebas Neue', cursive; letter-spacing: 1px; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #2a2a30; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--red); }

        /* ── NAVBAR ── */
        .navbar {
            background: rgba(7,7,10,.88);
            backdrop-filter: blur(28px) saturate(160%);
            -webkit-backdrop-filter: blur(28px) saturate(160%);
            border-bottom: 1px solid rgba(255,255,255,.04);
            padding: 18px 0;
            position: sticky; top: 0; z-index: 1000;
            transition: padding .4s ease, background .4s ease;
        }
        .navbar.scrolled {
            padding: 12px 0;
            background: rgba(7,7,10,.97);
            box-shadow: 0 8px 40px rgba(0,0,0,.4);
        }
        .navbar::after {
            content: '';
            position: absolute;
            bottom: 0; left: 10%; right: 10%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(156,163,175,.18), transparent);
        }
        .navbar-brand {
            font-family: 'Bebas Neue', cursive;
            font-size: 1.9rem;
            color: var(--red) !important;
            letter-spacing: 4px;
            text-decoration: none;
            transition: letter-spacing .3s;
        }
        .navbar-brand:hover { letter-spacing: 6px; }
        .navbar-brand span { color: #fff; }
        .nav-link {
            color: #bbb !important;
            font-weight: 600;
            font-size: .78rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            padding: 8px 18px !important;
            transition: color .25s;
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 2px; left: 50%; right: 50%;
            height: 1px;
            background: var(--red);
            transition: left .3s cubic-bezier(.4,0,.2,1), right .3s cubic-bezier(.4,0,.2,1);
        }
        .nav-link:hover::after, .nav-link.active::after { left: 18px; right: 18px; }
        .nav-link:hover, .nav-link.active { color: #e0e0e8 !important; }
        .btn-join {
            background: transparent;
            color: #ccc !important;
            border: 1px solid rgba(156,163,175,.3) !important;
            border-radius: 3px;
            padding: 8px 26px !important;
            font-weight: 700;
            letter-spacing: 2px;
            transition: all .3s;
        }
        .btn-join:hover {
            background: var(--red) !important;
            border-color: var(--red) !important;
            color: #fff !important;
            transform: translateY(-1px);
        }
        .btn-join::after { display: none; }

        /* ── BURGER ── */
        .burger-btn { display: none; background: none; border: none; cursor: pointer; padding: 6px; z-index: 1100; position: relative; }
        .burger-btn span { display: block; width: 22px; height: 2px; background: #aaa; margin: 5px 0; transition: all .35s cubic-bezier(.4,0,.2,1); border-radius: 2px; }
        .burger-btn.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); background: var(--red); }
        .burger-btn.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
        .burger-btn.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); background: var(--red); }

        /* ── MOBILE MENU ── */
        .mobile-menu {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: 78%; max-width: 310px;
            background: linear-gradient(160deg, #0d0d12 0%, #121218 100%);
            border-right: 1px solid rgba(255,255,255,.05);
            z-index: 1050;
            flex-direction: column;
            padding: 84px 0 40px;
            transform: translateX(-100%);
            transition: transform .38s cubic-bezier(.4,0,.2,1);
            display: flex;
        }
        .mobile-menu.open { transform: translateX(0); }
        .mobile-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.75);
            backdrop-filter: blur(3px);
            z-index: 1040;
        }
        .mobile-overlay.open { display: block; }
        .mobile-menu a {
            font-family: 'Bebas Neue', cursive;
            font-size: 1.7rem;
            letter-spacing: 3px;
            color: #ccc;
            text-decoration: none;
            padding: 13px 32px;
            transition: color .2s, padding-left .25s;
            border-bottom: 1px solid rgba(255,255,255,.03);
            width: 100%;
        }
        .mobile-menu a:hover { color: #fff; padding-left: 42px; }
        .mobile-menu .menu-logout {
            font-family: 'Rajdhani', sans-serif; font-size: .85rem; letter-spacing: 2.5px;
            text-transform: uppercase; color: #bbb; padding: 14px 32px;
            border-top: 1px solid rgba(255,255,255,.04); margin-top: auto;
            width: 100%; background: none; border-bottom: none;
            border-left: none; border-right: none; cursor: pointer; text-align: left;
        }
        .mobile-auth { display: none !important; }
        @media (max-width: 991px) {
            .burger-btn { display: block; }
            .desktop-nav { display: none !important; }
            .mobile-auth { display: flex !important; }
            .brand-center { position: absolute; left: 50%; transform: translateX(-50%); pointer-events: auto; }
        }

        /* ── ALERTS ── */
        .alert { border-radius: 6px; border: none; font-weight: 600; font-family: 'Inter', sans-serif; font-size: .86rem; }
        .alert-success { background: rgba(34,197,94,.08); color: #4ade80; border-left: 3px solid #4ade80; }
        .alert-danger  { background: rgba(156,163,175,.08); color: var(--red); border-left: 3px solid var(--red); }

        /* ── FOOTER ── */
        footer {
            background: var(--dark2);
            border-top: 1px solid rgba(255,255,255,.04);
            padding: 88px 0 36px;
            position: relative;
        }
        footer::before {
            content: '';
            position: absolute;
            top: 0; left: 15%; right: 15%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(156,163,175,.25), transparent);
        }
        .footer-brand { font-family: 'Bebas Neue', cursive; font-size: 2.6rem; color: var(--red); letter-spacing: 4px; line-height: 1; }
        .footer-brand span { color: #fff; }
        footer h5 { font-family: 'Inter', sans-serif; font-size: .65rem; font-weight: 700; letter-spacing: 3px; color: #ccc; text-transform: uppercase; margin-bottom: 22px; }
        footer a { color: #ccc; text-decoration: none; font-size: .86rem; font-family: 'Inter', sans-serif; transition: color .25s; display: block; padding: 3px 0; }
        footer a:hover { color: var(--red); }
        .footer-hours li { font-family: 'Inter', sans-serif; font-size: .84rem; color: #ccc; display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid rgba(255,255,255,.03); }
        .footer-hours li span:last-child { color: #ddd; }
        .footer-contact li { display: flex; gap: 12px; align-items: flex-start; padding: 6px 0; font-family: 'Inter', sans-serif; font-size: .84rem; color: #ccc; }
        .footer-contact li i { color: var(--red); flex-shrink: 0; margin-top: 2px; }
        .social-icon {
            width: 40px; height: 40px;
            display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,.06); border-radius: 50%;
            color: #ccc; transition: all .3s;
        }
        .social-icon:hover { border-color: var(--red); color: var(--red); transform: translateY(-3px); background: rgba(156,163,175,.05); }

        /* ── SCROLL REVEAL ── */
        .reveal { opacity: 0; transform: translateY(36px); transition: opacity .75s ease, transform .75s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: .1s; }
        .reveal-delay-2 { transition-delay: .2s; }
        .reveal-delay-3 { transition-delay: .3s; }
        .reveal-delay-4 { transition-delay: .4s; }
        .reveal-left { opacity: 0; transform: translateX(-30px); transition: opacity .75s ease, transform .75s ease; }
        .reveal-left.visible { opacity: 1; transform: translateX(0); }
        .reveal-right { opacity: 0; transform: translateX(30px); transition: opacity .75s ease, transform .75s ease; }
        .reveal-right.visible { opacity: 1; transform: translateX(0); }

        @keyframes fadeUp { from { opacity:0; transform:translateY(28px); } to { opacity:1; transform:translateY(0); } }
        .fade-up { animation: fadeUp .85s cubic-bezier(.2,0,.2,1) both; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar" id="mainNav">
    <div class="container d-flex align-items-center justify-content-between" style="position:relative;">
        <button class="burger-btn" id="burgerBtn" onclick="toggleMobileMenu()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
        <a class="navbar-brand brand-center" href="{{ route('home') }}">IRON<span>FORGE</span></a>
        <div class="desktop-nav d-flex align-items-center gap-1">
            <a class="nav-link" href="{{ route('home') }}">Home</a>
            <a class="nav-link" href="{{ route('home') }}#plans">Plans</a>
            <a class="nav-link" href="{{ route('home') }}#about">About</a>
            <a class="nav-link" href="{{ route('home') }}#contact">Contact</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                @else
                    <a href="{{ route('member.dashboard') }}" class="nav-link"><i class="bi bi-person-circle me-1"></i>My Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn-join" style="border:none; cursor:pointer;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">Login</a>
                <a href="{{ route('register') }}" class="nav-link btn-join">Join Now</a>
            @endauth
        </div>
        <div class="d-flex align-items-center gap-2 mobile-auth">
            @guest
                <a href="{{ route('login') }}" style="font-family:'Rajdhani',sans-serif; font-size:.8rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#ccc; text-decoration:none; padding:6px 14px; border:1px solid rgba(255,255,255,.1); border-radius:3px;">Login</a>
                <a href="{{ route('register') }}" style="font-family:'Rajdhani',sans-serif; font-size:.8rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#fff; text-decoration:none; padding:6px 14px; background:var(--red); border-radius:3px;">Join</a>
            @endguest
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" style="color:#ccc; text-decoration:none; padding:6px 10px; border:1px solid rgba(255,255,255,.08); border-radius:3px;"><i class="bi bi-speedometer2"></i></a>
                @else
                    <a href="{{ route('member.dashboard') }}" style="color:#ccc; text-decoration:none; padding:6px 10px; border:1px solid rgba(255,255,255,.08); border-radius:3px;"><i class="bi bi-person-circle"></i></a>
                @endif
            @endauth
        </div>
    </div>
</nav>

<div class="mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
<div class="mobile-menu" id="mobileMenu">
    <div style="position:absolute; top:0; left:0; right:0; padding:18px 28px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid rgba(255,255,255,.04);">
        <span style="font-family:'Bebas Neue',cursive; font-size:1.4rem; color:var(--red); letter-spacing:3px;">IRON<span style="color:#fff;">FORGE</span></span>
        <button onclick="toggleMobileMenu()" style="background:none; border:none; color: #ccc; font-size:1.4rem; cursor:pointer; padding:0;"><i class="bi bi-x-lg"></i></button>
    </div>
    <a href="{{ route('home') }}" onclick="toggleMobileMenu()">Home</a>
    <a href="{{ route('home') }}#plans" onclick="toggleMobileMenu()">Plans</a>
    <a href="{{ route('home') }}#about" onclick="toggleMobileMenu()">About</a>
    <a href="{{ route('home') }}#contact" onclick="toggleMobileMenu()">Contact</a>
    @auth
        <form method="POST" action="{{ route('logout') }}" style="width:100%; margin-top:auto;">
            @csrf
            <button type="submit" class="menu-logout"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
        </form>
    @endauth
</div>

@if(session('success'))
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif
@if(session('error'))
<div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

@yield('content')

<footer>
    <div class="container">
        <div class="row g-5 mb-5">
            <div class="col-lg-4">
                <div class="footer-brand mb-4">IRON<span>FORGE</span></div>
                <p style="font-family:'Inter',sans-serif; color: #bbb; font-size:.86rem; line-height:1.9; max-width:270px;">Forge your body. Define your limits. Transform your life. IronForge is more than a gym — it's a movement.</p>
                <div class="d-flex gap-2 mt-4">
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h5>Navigate</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="#plans">Membership</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="{{ route('register') }}">Join Now</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-6">
                <h5>Opening Hours</h5>
                <ul class="list-unstyled footer-hours">
                    <li><span>Mon – Fri</span><span>5am – 11pm</span></li>
                    <li><span>Saturday</span><span>6am – 10pm</span></li>
                    <li><span>Sunday</span><span>7am – 9pm</span></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5>Contact Info</h5>
                <ul class="list-unstyled footer-contact">
                    <li><i class="bi bi-geo-alt"></i><span>Rue Ibn Sina, Casablanca 20000, Maroc</span></li>
                    <li><i class="bi bi-telephone"></i><span>+212 6 22 34 56 78</span></li>
                    <li><i class="bi bi-envelope"></i><span>ironforge@gmail.com</span></li>
                </ul>
            </div>
        </div>
        <div style="border-top:1px solid rgba(255,255,255,.04); padding-top:28px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <p style="color: #555; font-size:.78rem; font-family:'Inter',sans-serif; margin:0;">© {{ date('Y') }} IronForge Gym. All rights reserved.</p>
            <p style="color:#222228; font-size:.78rem; font-family:'Inter',sans-serif; margin:0;">Built with Laravel &amp; Bootstrap</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('mobileOverlay');
    const burger = document.getElementById('burgerBtn');
    const isOpen = menu.classList.toggle('open');
    overlay.classList.toggle('open', isOpen);
    burger.classList.toggle('open', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
}
window.addEventListener('resize', () => {
    if (window.innerWidth > 991) {
        document.getElementById('mobileMenu').classList.remove('open');
        document.getElementById('mobileOverlay').classList.remove('open');
        document.getElementById('burgerBtn').classList.remove('open');
        document.body.style.overflow = '';
    }
});

// Navbar shrink on scroll
const nav = document.getElementById('mainNav');
if (nav) window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 60), { passive: true });

// Scroll reveal
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revealObserver.unobserve(e.target); } });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => revealObserver.observe(el));
</script>
@stack('scripts')
</body>
</html>

