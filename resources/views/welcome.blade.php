<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Track your cargo shipment with clear, up-to-date delivery information.">
    <meta name="theme-color" content="#101d2c">
    <title>Cargo Tracking System | Track every shipment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            color-scheme: light;
            --ink: #142437;
            --muted: #647386;
            --navy: #101d2c;
            --navy-light: #1b2c40;
            --gold: #f0ad4e;
            --paper: #f7f8fa;
            --line: #e4e9ef;
            --white: #fff;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        .shell { width: min(1160px, calc(100% - 48px)); margin: 0 auto; }

        .site-header {
            position: relative;
            z-index: 2;
            background: var(--navy);
            color: var(--white);
        }

        .nav {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .brand { display: inline-flex; align-items: center; gap: 12px; }
        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border: 1px solid rgba(240, 173, 78, .5);
            border-radius: 13px;
            color: var(--gold);
        }

        .brand-name { display: block; font-size: 13px; font-weight: 800; letter-spacing: .08em; white-space: nowrap; }
        .brand-caption { display: block; margin-top: 3px; color: #a7b3c1; font-size: 10px; letter-spacing: .16em; text-transform: uppercase; }
        .nav-links { display: flex; align-items: center; gap: 34px; color: #c3ccd6; font-size: 13px; }
        .nav-links a:hover { color: var(--white); }

        .nav-action, .button {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 19px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 750;
            transition: transform .18s ease, background .18s ease, border-color .18s ease;
        }

        .nav-action { border-color: rgba(255,255,255,.25); color: var(--white); }
        .nav-action:hover { border-color: var(--gold); color: var(--gold); }
        .button-primary { background: var(--gold); color: var(--navy); }
        .button-primary:hover { transform: translateY(-2px); background: #f6bd6d; }
        .button-quiet { border-color: #d7dee6; background: var(--white); color: var(--ink); }
        .button-quiet:hover { border-color: #9aa8b7; }

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 82% 40%, rgba(52, 83, 112, .44), transparent 36%),
                linear-gradient(120deg, var(--navy) 0%, #14253a 65%, #1b2b3d 100%);
            color: var(--white);
        }

        .hero::after {
            position: absolute;
            right: -125px;
            bottom: -240px;
            width: 560px;
            height: 560px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            content: "";
            box-shadow: 0 0 0 48px rgba(255,255,255,.025), 0 0 0 96px rgba(255,255,255,.02);
            pointer-events: none;
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            min-height: 570px;
            grid-template-columns: 1.03fr .97fr;
            align-items: center;
            gap: 38px;
            padding-top: 52px;
            padding-bottom: 65px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 22px;
            color: #f3c783;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .eyebrow::before { width: 24px; height: 1px; background: var(--gold); content: ""; }
        h1 { max-width: 610px; margin: 0; font-size: clamp(44px, 5.6vw, 72px); font-weight: 760; letter-spacing: -.055em; line-height: 1.03; }
        h1 span { color: var(--gold); }
        .hero-copy { max-width: 490px; margin: 22px 0 28px; color: #b6c1ce; font-size: 16px; line-height: 1.75; }
        .track-form { display: flex; width: min(100%, 520px); padding: 6px; border: 1px solid rgba(255,255,255,.18); border-radius: 10px; background: rgba(8,18,30,.38); }
        .track-form:focus-within { border-color: rgba(240,173,78,.8); box-shadow: 0 0 0 3px rgba(240,173,78,.12); }
        .track-input { width: 100%; min-width: 0; padding: 0 14px; border: 0; outline: 0; background: transparent; color: var(--white); font-size: 14px; }
        .track-input::placeholder { color: #95a3b2; }
        .track-button { flex: 0 0 auto; min-height: 48px; border: 0; cursor: pointer; }
        .form-error { margin: 9px 0 0; color: #ffc5b9; font-size: 13px; }
        .hero-note { display: flex; align-items: center; gap: 9px; margin-top: 16px; color: #9eacba; font-size: 11px; }
        .hero-note svg { color: #91c7a6; }

        .visual {
            position: relative;
            display: grid;
            min-height: 390px;
            place-items: center;
        }

        .visual::before {
            position: absolute;
            width: min(100%, 430px);
            aspect-ratio: 1;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            content: "";
        }

        .visual::after {
            position: absolute;
            width: min(76%, 325px);
            aspect-ratio: 1;
            border: 1px dashed rgba(255,255,255,.16);
            border-radius: 50%;
            content: "";
            transform: rotate(-24deg);
        }

        .cargo-illustration { position: relative; z-index: 1; width: min(100%, 500px); filter: drop-shadow(0 26px 28px rgba(0,0,0,.24)); }
        .visual-label { position: absolute; z-index: 1; right: 3%; bottom: 10%; padding: 15px 18px; border: 1px solid rgba(255,255,255,.12); border-radius: 9px; background: rgba(13,27,42,.86); }
        .visual-label strong { display: block; color: var(--white); font-size: 12px; }
        .visual-label span { display: block; margin-top: 5px; color: #9eacba; font-size: 10px; }
        .pulse { display: inline-block; width: 7px; height: 7px; margin-right: 7px; border-radius: 50%; background: #80c99b; box-shadow: 0 0 0 4px rgba(128,201,155,.13); vertical-align: 1px; }

        .lookup-wrap { padding-top: 28px; }
        .lookup-card { padding: clamp(22px, 4vw, 38px); border: 1px solid var(--line); border-radius: 14px; background: var(--white); box-shadow: 0 18px 48px rgba(20,36,55,.07); }
        .lookup-heading { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 18px; padding-bottom: 25px; border-bottom: 1px solid var(--line); }
        .lookup-kicker { margin: 0 0 8px; color: #8b97a5; font-size: 10px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; }
        .lookup-heading h2 { margin: 0; font-size: 24px; letter-spacing: -.03em; }
        .status-pill { display: inline-flex; align-items: center; gap: 8px; padding: 9px 12px; border-radius: 999px; background: #eef5f1; color: #28714b; font-size: 12px; font-weight: 750; }
        .lookup-route { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 20px; padding: 25px 0; }
        .route-place span, .detail-block span { display: block; margin-bottom: 7px; color: #8491a0; font-size: 10px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
        .route-place strong { font-size: 17px; }
        .route-place:last-child { text-align: right; }
        .route-line { width: 74px; height: 1px; background: #cbd4de; }
        .lookup-details { display: flex; flex-wrap: wrap; gap: 38px; padding-top: 20px; border-top: 1px solid var(--line); }
        .detail-block strong { font-size: 13px; }
        .timeline-title { margin: 30px 0 16px; font-size: 14px; }
        .timeline { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin: 0; padding: 0; list-style: none; }
        .timeline-item { position: relative; padding: 0 0 0 18px; }
        .timeline-item::before { position: absolute; top: 4px; left: 0; width: 8px; height: 8px; border: 2px solid #e6a342; border-radius: 50%; background: var(--white); content: ""; }
        .timeline-item strong { display: block; font-size: 12px; }
        .timeline-item span, .timeline-item time { display: block; margin-top: 5px; color: var(--muted); font-size: 11px; }
        .not-found { display: flex; align-items: flex-start; gap: 14px; }
        .not-found-icon { display: grid; width: 38px; height: 38px; flex: 0 0 auto; place-items: center; border-radius: 10px; background: #fff2df; color: #9a5c08; font-weight: 800; }
        .not-found h2 { margin: 0 0 6px; font-size: 19px; }
        .not-found p { margin: 0; color: var(--muted); font-size: 13px; line-height: 1.6; }

        .trust-strip { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; padding: 37px 0; border-bottom: 1px solid var(--line); }
        .trust-item { display: flex; align-items: center; justify-content: center; gap: 12px; color: var(--muted); font-size: 12px; }
        .trust-icon { display: grid; width: 34px; height: 34px; flex: 0 0 auto; place-items: center; border: 1px solid #e2e8ee; border-radius: 9px; color: #b37a2c; }

        .section { padding: 88px 0; }
        .section-heading { max-width: 620px; margin: 0 auto 42px; text-align: center; }
        .section-heading .eyebrow { color: #a66d21; }
        .section-heading h2 { margin: 0; font-size: clamp(30px, 4vw, 42px); letter-spacing: -.045em; }
        .section-heading p { margin: 14px auto 0; color: var(--muted); font-size: 14px; line-height: 1.8; }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .step-card { min-height: 210px; padding: 25px; border: 1px solid var(--line); border-radius: 12px; background: var(--white); }
        .step-number { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 10px; background: #fff3e1; color: #a66d21; font-size: 12px; font-weight: 850; }
        .step-card h3 { margin: 24px 0 9px; font-size: 17px; }
        .step-card p { margin: 0; color: var(--muted); font-size: 13px; line-height: 1.7; }

        .closing { display: flex; align-items: center; justify-content: space-between; gap: 25px; padding: 32px; border-radius: 13px; background: var(--navy); color: var(--white); }
        .closing h2 { margin: 0; font-size: 22px; letter-spacing: -.03em; }
        .closing p { margin: 7px 0 0; color: #aab6c3; font-size: 13px; }
        .site-footer { margin-top: 80px; background: #0c1724; color: #aab6c3; }
        .footer-content { display: flex; min-height: 86px; align-items: center; justify-content: space-between; gap: 18px; font-size: 11px; }
        .footer-brand { color: var(--white); font-size: 12px; font-weight: 800; letter-spacing: .1em; }

        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; clip-path: inset(50%); }
        :focus-visible { outline: 3px solid #f0ad4e; outline-offset: 3px; }

        @media (max-width: 800px) {
            .nav { min-height: 72px; }
            .nav-links { gap: 18px; }
            .hero-grid { min-height: auto; grid-template-columns: 1fr; gap: 10px; padding-top: 70px; }
            .hero-copy { max-width: 580px; }
            .visual { min-height: 300px; }
            .cargo-illustration { width: min(78%, 430px); }
            .visual-label { right: 8%; bottom: 5%; }
        }

        @media (max-width: 560px) {
            .shell { width: min(100% - 32px, 1160px); }
            .nav-links { display: none; }
            .brand-mark { width: 36px; height: 36px; }
            .brand { gap: 8px; }
            .brand-name { font-size: 10px; letter-spacing: .06em; }
            .brand-caption { font-size: 8px; }
            .nav-action { min-height: 40px; padding: 0 13px; font-size: 12px; }
            .hero-grid { padding-top: 55px; padding-bottom: 35px; }
            h1 { font-size: clamp(42px, 12vw, 60px); }
            .hero-copy { font-size: 14px; }
            .track-form { flex-wrap: wrap; gap: 5px; padding: 5px; }
            .track-input { min-height: 46px; }
            .track-button { width: 100%; }
            .visual { min-height: 250px; }
            .visual-label { right: 0; bottom: 1%; }
            .trust-strip { grid-template-columns: 1fr; gap: 18px; padding: 28px 0; }
            .trust-item { justify-content: flex-start; }
            .section { padding: 64px 0; }
            .steps { grid-template-columns: 1fr; }
            .step-card { min-height: 0; }
            .closing { align-items: flex-start; flex-direction: column; padding: 25px; }
            .lookup-route { gap: 10px; }
            .route-line { width: 28px; }
            .route-place strong { font-size: 14px; }
            .footer-content { align-items: flex-start; flex-direction: column; justify-content: center; padding: 20px 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="shell nav">
            <a class="brand" href="{{ route('home') }}" aria-label="Cargo Tracking System home">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                        <path d="M3 8.5h11.5v9H3zM14.5 11h3.2l3.3 3.2v3.3h-6.5z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M6.5 17.5a1.5 1.5 0 1 0 3 0m7 0a1.5 1.5 0 1 0 3 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        <path d="M5.2 11.5h4.2m-4.2 2h6.1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <span class="brand-name">CARGO TRACKING SYSTEM</span>
                    <span class="brand-caption">Moving with confidence</span>
                </span>
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                <a href="#how-it-works">How it works</a>
                <a href="#why-us">Why choose us</a>
            </nav>
            @auth
                <a class="nav-action" href="{{ route('dashboard') }}">Go to dashboard <span aria-hidden="true">&rarr;</span></a>
            @else
                <a class="nav-action" href="{{ route('login') }}">Sign in <span aria-hidden="true">&rarr;</span></a>
            @endauth
        </div>
    </header>

    <main>
        <section class="hero" id="tracking">
            <div class="shell hero-grid">
                <div>
                    <p class="eyebrow">Cargo tracking, made clear</p>
                    <h1>Your cargo,<br>in <span>clear view.</span></h1>
                    <p class="hero-copy">Follow every delivery with straightforward updates, useful shipment details, and a little more peace of mind.</p>
                    <form class="track-form" action="{{ route('tracking.lookup') }}" method="GET" aria-label="Track a shipment">
                        <label class="sr-only" for="tracking-number">Enter your tracking number</label>
                        <input
                            class="track-input"
                            id="tracking-number"
                            name="tracking_number"
                            type="search"
                            placeholder="Enter your tracking number"
                            value="{{ $trackingNumber ?? '' }}"
                            required
                            maxlength="255"
                            autocomplete="off"
                        >
                        <button class="button button-primary track-button" type="submit">
                            Track shipment
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3 8h10m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </form>
                    @error('tracking_number')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                    <div class="hero-note">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="m3.5 8.2 2.8 2.7 6.2-6.1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Enter the tracking number provided with your shipment.
                    </div>
                </div>

                <div class="visual" aria-hidden="true">
                    <svg class="cargo-illustration" viewBox="0 0 520 390" fill="none">
                        <defs>
                            <linearGradient id="sea" x1="260" y1="253" x2="260" y2="353" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#33506a"/>
                                <stop offset="1" stop-color="#172c41"/>
                            </linearGradient>
                            <linearGradient id="hull" x1="130" y1="259" x2="389" y2="313" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#f0ad4e"/>
                                <stop offset="1" stop-color="#d8872c"/>
                            </linearGradient>
                        </defs>
                        <path d="M35 279c40-10 67 11 109 1 41-10 67-10 107 0 41 10 69 11 111 0 44-12 77-9 123 0v75H35v-76Z" fill="url(#sea)" opacity=".8"/>
                        <path d="M71 310c40-8 66 8 103 1 40-8 66-8 103 0 40 8 68 8 106 0 36-8 65-7 101 0" stroke="#83a0b7" stroke-opacity=".5" stroke-width="2" stroke-linecap="round"/>
                        <path d="M104 265h294l-30 47H155l-51-47Z" fill="url(#hull)"/>
                        <path d="M136 275h244" stroke="#fff4e3" stroke-opacity=".42" stroke-width="2"/>
                        <path d="M160 214h73v48h-73z" fill="#d87936"/>
                        <path d="M240 214h73v48h-73z" fill="#eaa247"/>
                        <path d="M320 214h52v48h-52z" fill="#c96836"/>
                        <path d="M160 160h73v48h-73z" fill="#eaa247"/>
                        <path d="M240 160h73v48h-73z" fill="#c96836"/>
                        <path d="M320 160h52v48h-52z" fill="#eaa247"/>
                        <path d="M173 222v32m13-32v32m13-32v32m13-32v32m41-32v32m13-32v32m13-32v32m13-32v32m41-32v32m13-32v32m13-32v32M173 168v32m13-32v32m13-32v32m13-32v32m41-32v32m13-32v32m13-32v32m13-32v32m41-32v32m13-32v32m13-32v32" stroke="#7d4a2d" stroke-opacity=".42" stroke-width="1.4"/>
                        <path d="M117 149h284" stroke="#9bb0c1" stroke-opacity=".45" stroke-width="2"/>
                        <path d="M129 149v-68h5v68m0-63h116m0 0-19 18m19-18-19-18" stroke="#9bb0c1" stroke-opacity=".55" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M387 149V98h5v51m0-46h74m0 0-16 15m16-15-16-15" stroke="#9bb0c1" stroke-opacity=".42" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="92" cy="147" r="4" fill="#f0ad4e"/>
                        <circle cx="424" cy="80" r="4" fill="#f0ad4e"/>
                    </svg>
                    <div class="visual-label">
                        <strong><span class="pulse"></span>Every mile, accounted for</strong>
                        <span>One place for your shipment updates</span>
                    </div>
                </div>
            </div>
        </section>

        @if(!empty($trackingNumber))
            <section class="shell lookup-wrap" aria-live="polite" aria-label="Shipment tracking result">
                <div class="lookup-card">
                    @if($cargo)
                        <div class="lookup-heading">
                            <div>
                                <p class="lookup-kicker">Tracking number {{ $cargo->tracking_number }}</p>
                                <h2>Your shipment update</h2>
                            </div>
                            <span class="status-pill"><span class="pulse"></span>{{ $cargo->status }}</span>
                        </div>
                        <div class="lookup-route">
                            <div class="route-place">
                                <span>From</span>
                                <strong>{{ $cargo->origin }}</strong>
                            </div>
                            <div class="route-line" aria-hidden="true"></div>
                            <div class="route-place">
                                <span>To</span>
                                <strong>{{ $cargo->destination }}</strong>
                            </div>
                        </div>
                        <div class="lookup-details">
                            <div class="detail-block">
                                <span>Current status</span>
                                <strong>{{ $cargo->status }}</strong>
                            </div>
                            <div class="detail-block">
                                <span>Estimated delivery</span>
                                <strong>{{ $cargo->estimated_delivery ? $cargo->estimated_delivery->format('M d, Y') : 'Not available yet' }}</strong>
                            </div>
                        </div>
                        @if($cargo->histories->isNotEmpty())
                            <h3 class="timeline-title">Recent shipment updates</h3>
                            <ol class="timeline">
                                @foreach($cargo->histories as $history)
                                    <li class="timeline-item">
                                        <strong>{{ $history->status }}</strong>
                                        @if($history->location)
                                            <span>{{ $history->location }}</span>
                                        @endif
                                        <time datetime="{{ $history->created_at->toIso8601String() }}">{{ $history->created_at->format('M d, Y') }}</time>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    @else
                        <div class="not-found">
                            <span class="not-found-icon" aria-hidden="true">?</span>
                            <div>
                                <h2>Shipment not found</h2>
                                <p>Check the tracking number for typos and try again. If you have just received it, allow a little time for the shipment to appear.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <section class="shell trust-strip" id="why-us" aria-label="Cargo Tracking System service features">
            <div class="trust-item">
                <span class="trust-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 20 20" fill="none"><path d="M10 2.5 16 5v4.7c0 3.6-2.5 6.1-6 7.8-3.5-1.7-6-4.2-6-7.8V5l6-2.5Z" stroke="currentColor" stroke-width="1.5"/><path d="m7.3 9.8 1.8 1.8 3.7-3.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                Clear shipment visibility
            </div>
            <div class="trust-item">
                <span class="trust-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M10 6v4l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </span>
                Updates when they matter
            </div>
            <div class="trust-item">
                <span class="trust-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 20 20" fill="none"><path d="M3 6h9v8H3zM12 8h3l2 2v4h-5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><circle cx="6" cy="15" r="1.5" stroke="currentColor" stroke-width="1.5"/><circle cx="14.5" cy="15" r="1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                </span>
                One reliable tracking place
            </div>
        </section>

        <section class="shell section" id="how-it-works">
            <div class="section-heading">
                <p class="eyebrow">Simple from start to arrival</p>
                <h2>Know where your cargo stands.</h2>
                <p>No complicated steps. Use your tracking number to see the shipment's latest status and route information.</p>
            </div>
            <div class="steps">
                <article class="step-card">
                    <span class="step-number">01</span>
                    <h3>Find your number</h3>
                    <p>Use the tracking number shared when your shipment was arranged.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">02</span>
                    <h3>Look up your shipment</h3>
                    <p>Enter the number above to find the latest available cargo details.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">03</span>
                    <h3>Follow the journey</h3>
                    <p>Review its current status, route, estimated delivery, and recorded updates.</p>
                </article>
            </div>
        </section>

        <section class="shell closing">
            <div>
                <h2>Have a shipment on the move?</h2>
                <p>Get the latest available update with your tracking number.</p>
            </div>
            <a class="button button-primary" href="#tracking">Track your cargo <span aria-hidden="true">&uarr;</span></a>
        </section>
    </main>

    <footer class="site-footer">
        <div class="shell footer-content">
            <a class="footer-brand" href="{{ route('home') }}">CARGO TRACKING SYSTEM</a>
            <span>Cargo tracking, made clear.</span>
            <span>&copy; {{ now()->year }} Cargo Tracking System</span>
        </div>
    </footer>
</body>
</html>
