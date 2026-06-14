<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Payment...</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #07070a;
            color: #fff;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            flex-direction: column;
            gap: 24px;
        }
        .brand { font-family: 'Bebas Neue', cursive; font-size: 2rem; letter-spacing: 4px; color: #9ca3af; }
        .brand span { color: #fff; }
        .spinner {
            width: 44px; height: 44px;
            border: 3px solid #1a1a1a;
            border-top-color: #9ca3af;
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .msg { color: #ccc; font-size: .9rem; letter-spacing: 1px; }
        .plan-info { color: #ddd; font-size: .85rem; background: #111; border: 1px solid #1e1e1e; padding: 14px 28px; border-radius: 4px; text-align: center; }
        .plan-info strong { color: #fff; }
    </style>
</head>
<body>
    <div class="brand">IRON<span>FORGE</span></div>
    <div class="spinner"></div>
    <p class="msg">Redirecting to secure payment...</p>
    <div class="plan-info">
        <strong>{{ $plan->name }}</strong> &mdash; {{ number_format($plan->price, 2) }} MAD
    </div>

    <form id="cmiForm" method="POST" action="{{ $gatewayUrl }}">
        @foreach($params as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
    </form>

    <script>
        setTimeout(() => document.getElementById('cmiForm').submit(), 800);
    </script>
</body>
</html>
