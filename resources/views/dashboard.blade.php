<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-sm text-gray-500 tracking-widest uppercase">Dashboard</h2>
    </x-slot>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        .db * { font-family: 'Outfit', sans-serif; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fu   { animation: fadeUp 0.45s ease both; }
        .fu-1 { animation-delay: 0.05s; }
        .fu-2 { animation-delay: 0.13s; }
        .fu-3 { animation-delay: 0.21s; }
        .fu-4 { animation-delay: 0.29s; }

        /* ── SUCCESS TOAST ── */
        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #22c55e;
            border-radius: 10px;
            padding: 13px 18px;
        }
        .toast-icon {
            width: 28px; height: 28px;
            background: #dcfce7;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .toast p { font-size: 13.5px; color: #15803d; line-height: 1.4; }
        .toast strong { font-weight: 600; }

        /* ── HERO ── */
        .hero {
            background: #0c0c0c;
            border-radius: 18px;
            padding: 40px 44px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 22px 22px;
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -60px; right: -60px;
            width: 280px; height: 280px;
            background: radial-gradient(circle, rgba(251,191,36,0.08) 0%, transparent 65%);
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero-label {
            font-size: 10.5px;
            font-weight: 500;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            margin-bottom: 14px;
        }

        .hero-greeting {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            font-weight: 300;
            margin-bottom: 6px;
        }

        .hero-name {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: clamp(2rem, 4vw, 2.8rem);
            color: #fff;
            line-height: 1.1;
        }

        .hero-name span {
            font-style: normal;
            font-size: 1.8rem;
        }

        .hero-desc {
            font-size: 13px;
            color: rgba(255,255,255,0.3);
            font-weight: 300;
            margin-top: 14px;
            line-height: 1.65;
        }

        .hero-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            flex-shrink: 0;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 100px;
            padding: 7px 14px;
            font-size: 11.5px;
            color: rgba(255,255,255,0.5);
            white-space: nowrap;
        }

        .pill-dot { width: 6px; height: 6px; border-radius: 50%; }
        .dot-green  { background: #4ade80; box-shadow: 0 0 5px #4ade80; animation: blink 2s infinite; }
        .dot-yellow { background: #fbbf24; }
        .dot-blue   { background: #60a5fa; }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }

        /* ── INFO CARDS ── */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        @media (max-width: 600px) { .info-grid { grid-template-columns: 1fr; } }

        .info-card {
            background: #fff;
            border: 1px solid #ebebeb;
            border-radius: 12px;
            padding: 20px 22px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .info-card:hover {
            border-color: #d4d4d4;
            box-shadow: 0 2px 16px rgba(0,0,0,0.05);
        }

        .info-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .info-icon {
            width: 34px; height: 34px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }

        .badge {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            padding: 3px 9px;
            border-radius: 100px;
        }

        .info-label {
            font-size: 11px;
            font-weight: 500;
            color: #a3a3a3;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #171717;
        }

        /* ── BOTTOM CARD ── */
        .bottom-card {
            background: #fff;
            border: 1px solid #ebebeb;
            border-radius: 14px;
            padding: 32px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .bottom-left h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.45rem;
            color: #111;
            margin-bottom: 8px;
        }

        .bottom-left p {
            font-size: 13.5px;
            color: #737373;
            font-weight: 300;
            line-height: 1.7;
            max-width: 440px;
        }

        .bottom-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .btn-black {
            display: inline-flex; align-items: center; gap: 6px;
            background: #0c0c0c;
            color: #fff;
            font-size: 13px; font-weight: 500;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .btn-black:hover { opacity: 0.78; }

        .btn-gray {
            display: inline-flex; align-items: center; gap: 6px;
            background: #f5f5f5;
            color: #404040;
            font-size: 13px; font-weight: 400;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid #e5e5e5;
            transition: background 0.2s;
        }
        .btn-gray:hover { background: #ececec; }
    </style>

    <div class="db py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- ① Login success toast --}}
            <div class="toast fu fu-1">
                <div class="toast-icon">
                    <svg width="13" height="13" fill="none" stroke="#16a34a" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p><strong>Login successful.</strong> Welcome back — you're securely signed in.</p>
            </div>

            {{-- ② Hero --}}
            <div class="hero fu fu-2">
                <div class="hero-inner">
                    <div>
                        <p class="hero-label">Dashboard Overview</p>
                        <p class="hero-greeting">Hello there,</p>
                        <h1 class="hero-name">
                            {{ auth()->user()->name }} <span>👋</span>
                        </h1>
                        <p class="hero-desc">
                            Good to see you. Your workspace is ready<br>and everything looks great.
                        </p>
                    </div>

                    <div class="hero-right">
                        <div class="pill">
                            <span class="pill-dot dot-green"></span>
                            Session active
                        </div>
                        <div class="pill">
                            <span class="pill-dot dot-yellow"></span>
                            {{ now()->format('D, M j') }}
                        </div>
                        <div class="pill">
                            <span class="pill-dot dot-blue"></span>
                            {{ now()->format('g:i A') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- ③ Info cards --}}
            <div class="info-grid fu fu-3">

                <div class="info-card">
                    <div class="info-top">
                        <div class="info-icon" style="background:#eff6ff;">
                            <svg width="15" height="15" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="badge" style="background:#eff6ff;color:#2563eb;">Active</span>
                    </div>
                    <p class="info-label">Email</p>
                    <p class="info-value" style="font-size:12.5px;word-break:break-all;">{{ auth()->user()->email }}</p>
                </div>

                <div class="info-card">
                    <div class="info-top">
                        <div class="info-icon" style="background:#f0fdf4;">
                            <svg width="15" height="15" fill="none" stroke="#22c55e" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="badge" style="background:#f0fdf4;color:#16a34a;">Verified</span>
                    </div>
                    <p class="info-label">Account Status</p>
                    <p class="info-value">All Systems Normal</p>
                </div>

                <div class="info-card">
                    <div class="info-top">
                        <div class="info-icon" style="background:#fafaf9;">
                            <svg width="15" height="15" fill="none" stroke="#78716c" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="badge" style="background:#fafaf9;color:#78716c;border:1px solid #e7e5e4;">Joined</span>
                    </div>
                    <p class="info-label">Member Since</p>
                    <p class="info-value">{{ auth()->user()->created_at->format('M Y') }}</p>
                </div>

            </div>

            {{-- ④ Bottom CTA --}}
            <div class="bottom-card fu fu-4">
                <div class="bottom-left">
                    <h2>Ready to explore?</h2>
                    <p>
                        Welcome, <strong style="color:#111;font-weight:600;">{{ auth()->user()->name }}</strong>.
                        Use the navigation above to get around. Your session is secure and active.
                    </p>
                </div>
                <div class="bottom-actions">
                    <a href="#" class="btn-black">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Explore
                    </a>
                    <a href="#" class="btn-gray">Profile →</a>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>