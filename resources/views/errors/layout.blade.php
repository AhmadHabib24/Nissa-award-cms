<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') — Nissa Awards</title>
    <link rel="icon" type="image/png" href="{{ asset('images/nisaalogo.png') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(165deg, #fdfaf6 0%, #f3e8ee 100%);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .card {
            max-width: 28rem;
            width: 100%;
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(157, 34, 84, 0.15);
            padding: 2.5rem 2rem;
            text-align: center;
        }
        .brand { font-weight: 800; color: #9D2254; font-size: 1.5rem; letter-spacing: 0.02em; }
        .brand span { display: block; font-size: 0.65rem; color: #6b8f71; letter-spacing: 0.35em; margin-top: 0.25rem; }
        .icon {
            width: 4rem; height: 4rem; margin: 1.5rem auto;
            border-radius: 50%; background: rgba(157, 34, 84, 0.1);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem;
        }
        h1 { font-size: 1.35rem; margin-bottom: 0.75rem; color: #0f172a; }
        p { font-size: 0.95rem; line-height: 1.6; color: #64748b; margin-bottom: 1.5rem; }
        .btn {
            display: inline-block;
            background: #9D2254;
            color: #fff !important;
            text-decoration: none;
            font-weight: 700;
            padding: 0.75rem 1.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .btn:hover { background: #c73d6f; }
        .code { font-size: 0.75rem; color: #94a3b8; margin-top: 1.25rem; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">NISSA<span>AWARDS</span></div>
        @yield('content')
    </div>
</body>
</html>