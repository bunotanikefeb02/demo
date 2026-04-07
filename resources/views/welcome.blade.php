<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,600;1,300;1,600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #fafaf8;
            --surface: #ffffff;
            --border:  #e9e7e2;
            --text:    #18181b;
            --muted:   #8e8a82;
            --sage:    #5c7a5e;
            --sage-bg: #f0f5f0;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg:      #0f0f0e;
                --surface: #181816;
                --border:  #272522;
                --text:    #eeece8;
                --muted:   #65625c;
                --sage:    #7aaa7d;
                --sage-bg: #111a11;
            }
        }

        html, body { height: 100%; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* NAV */
        nav {
            padding: 18px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: fadeIn 0.5s ease both;
        }

        .brand {
            font-family: 'Fraunces', serif;
            font-size: 17px;
            font-weight: 600;
            color: var(--text);
            text-decoration: none;
            letter-spacing: -0.01em;
        }

        .nav-links { display: flex; gap: 6px; }

        .nav-a {
            font-size: 13px; font-weight: 400;
            color: var(--muted);
            text-decoration: none;
            padding: 7px 16px;
            border-radius: 8px;
            border: 1px solid transparent;
            transition: all 0.18s;
        }
        .nav-a:hover { color: var(--text); border-color: var(--border); background: var(--surface); }
        .nav-a.solid { background: var(--text); color: var(--bg); border-color: var(--text); }
        .nav-a.solid:hover { opacity: 0.82; }

        /* MAIN */
        main {
            flex: 1;
            display: grid;
            place-items: center;
            padding: 48px 24px 64px;
        }

        .center { width: 100%; max-width: 520px; }

        /* Eyebrow */
        .eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }
        .eyebrow-line { height: 1px; width: 32px; background: var(--border); }
        .eyebrow-text {
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 500;
        }

        /* Heading */
        .heading {
            font-family: 'Fraunces', serif;
            font-size: clamp(2.6rem, 6vw, 3.8rem);
            font-weight: 300;
            line-height: 1.12;
            letter-spacing: -0.025em;
            color: var(--text);
            margin-bottom: 20px;
        }
        .heading em { font-style: italic; font-weight: 300; color: var(--sage); }

        .sub {
            font-size: 15px; font-weight: 300;
            color: var(--muted);
            line-height: 1.75;
            margin-bottom: 36px;
        }

        /* CTAs */
        .ctas { display: flex; gap: 10px; flex-wrap: wrap; }

        .btn-fill {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--text); color: var(--bg);
            font-size: 13.5px; font-weight: 500;
            padding: 11px 22px; border-radius: 9px;
            text-decoration: none;
            transition: opacity 0.18s, transform 0.18s;
        }
        .btn-fill:hover { opacity: 0.8; transform: translateY(-1px); }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 7px;
            background: transparent; color: var(--muted);
            font-size: 13.5px; font-weight: 400;
            padding: 11px 22px; border-radius: 9px;
            border: 1px solid var(--border);
            text-decoration: none;
            transition: border-color 0.18s, color 0.18s;
        }
        .btn-ghost:hover { border-color: var(--muted); color: var(--text); }

        /* Divider */
        .rule {
            margin: 48px 0 36px;
            height: 1px;
            background: var(--border);
            position: relative;
        }
        .rule::after {
            content: '✦';
            position: absolute;
            left: 50%; top: 50%;
            transform: translate(-50%, -50%);
            background: var(--bg);
            padding: 0 10px;
            color: var(--border);
            font-size: 11px;
        }

        /* Resource cards */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        @media (max-width: 460px) { .grid { grid-template-columns: 1fr; } }

        .res-card {
            display: flex; align-items: center; gap: 14px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 16px 18px;
            text-decoration: none;
            transition: border-color 0.18s, transform 0.18s, box-shadow 0.18s;
        }
        .res-card:hover {
            border-color: var(--muted);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        }

        .res-emoji {
            font-size: 18px;
            width: 38px; height: 38px;
            background: var(--sage-bg);
            border-radius: 8px;
            display: grid; place-items: center;
            flex-shrink: 0;
        }

        .res-title { font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 2px; }
        .res-desc  { font-size: 11.5px; color: var(--muted); font-weight: 300; line-height: 1.4; }

        /* Footer */
        footer {
            padding: 16px 36px;
            border-top: 1px solid var(--border);
            display: flex; align-items: center;
            justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
            animation: fadeIn 0.5s 0.35s ease both;
        }

        .footer-left { font-size: 12px; color: var(--muted); }

        .ver-pill {
            font-size: 11px; color: var(--muted);
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 3px 12px; border-radius: 100px;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .eyebrow { animation: fadeIn 0.5s 0.05s ease both; }
        .heading { animation: fadeIn 0.5s 0.12s ease both; }
        .sub     { animation: fadeIn 0.5s 0.18s ease both; }
        .ctas    { animation: fadeIn 0.5s 0.24s ease both; }
        .rule    { animation: fadeIn 0.5s 0.28s ease both; }
        .grid    { animation: fadeIn 0.5s 0.32s ease both; }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="brand">{{ config('app.name', 'Laravel') }}</a>
        @if (Route::has('login'))
            <div class="nav-links">
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-a solid">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-a">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-a solid">Get started</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    <main>
        <div class="center">

            <div class="eyebrow">
                <span class="eyebrow-line"></span>
                <span class="eyebrow-text">Built with Laravel</span>
            </div>

            <h1 class="heading">
                Craft something<br><em>worth building.</em>
            </h1>

            <p class="sub">
                A thoughtful starting point for your next project.<br>
                Simple, clean, and ready when you are.
            </p>

            <div class="ctas">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-fill">Go to Dashboard →</a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-fill">Get started free</a>
                    @endif
                    <a href="{{ route('login') }}" class="btn-ghost">Sign in</a>
                @endauth
            </div>

            <div class="rule"></div>

            <div class="grid">
                <a href="https://laravel.com/docs" target="_blank" class="res-card">
                    <div class="res-emoji">📖</div>
                    <div>
                        <div class="res-title">Documentation</div>
                        <div class="res-desc">Everything you need to build.</div>
                    </div>
                </a>
                <a href="https://laracasts.com" target="_blank" class="res-card">
                    <div class="res-emoji">🎬</div>
                    <div>
                        <div class="res-title">Laracasts</div>
                        <div class="res-desc">Video tutorials for all levels.</div>
                    </div>
                </a>
                <a href="https://laravel.com/docs/starter-kits" target="_blank" class="res-card">
                    <div class="res-emoji">⚡</div>
                    <div>
                        <div class="res-title">Starter Kits</div>
                        <div class="res-desc">Breeze & Jetstream, ready to go.</div>
                    </div>
                </a>
                <a href="https://cloud.laravel.com" target="_blank" class="res-card">
                    <div class="res-emoji">🚀</div>
                    <div>
                        <div class="res-title">Deploy</div>
                        <div class="res-desc">Ship to Laravel Cloud in minutes.</div>
                    </div>
                </a>
            </div>

        </div>
    </main>

    <footer>
        <span class="footer-left">Laravel — The PHP Framework for Web Artisans</span>
        <span class="ver-pill">v{{ app()->version() }}</span>
    </footer>

</body>
</html>