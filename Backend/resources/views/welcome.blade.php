<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SENETEL — Referral & Trust System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #060403;
            --bg2:        #0b0804;
            --surface:    #100d08;
            --card:       #161008;
            --amber:      #ff8c00;
            --coral:      #ff4d2e;
            --gold:       #ffc044;
            --gold-lt:    #ffe8a0;
            --emerald:    #00c97d;
            --rose:       #ff3f6c;
            --text:       #faf3e8;
            --muted:      #8a7a62;
            --dim:        #3d3020;
            --border:     rgba(255,160,40,0.1);
            --border-hi:  rgba(255,160,40,0.28);
            --glow-amber: rgba(255,140,0,0.22);
            --glow-coral: rgba(255,77,46,0.18);
            --grad-fire:  linear-gradient(135deg,#ff8c00 0%,#ff4d2e 55%,#ff1f7e 100%);
            --grad-gold:  linear-gradient(135deg,#ffc044 0%,#ff8c00 100%);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            cursor: none;
        }

        /* ── CUSTOM CURSOR ── */
        #cursor {
            position: fixed; z-index: 9999;
            width: 10px; height: 10px;
            background: var(--amber);
            border-radius: 50%;
            pointer-events: none;
            transform: translate(-50%,-50%);
            mix-blend-mode: screen;
        }
        #cursor-ring {
            position: fixed; z-index: 9998;
            width: 38px; height: 38px;
            border: 1.5px solid rgba(255,140,0,0.45);
            border-radius: 50%;
            pointer-events: none;
            transform: translate(-50%,-50%);
        }

        /* ── CANVAS BG ── */
        #ember-canvas { position: fixed; inset: 0; z-index: 0; pointer-events: none; }

        /* ── OVERLAYS ── */
        .noise {
            position: fixed; inset: 0; z-index: 0; pointer-events: none; opacity: .025;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }
        .vignette {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background: radial-gradient(ellipse 90% 90% at 50% 50%, transparent 40%, rgba(4,2,1,0.7) 100%);
        }

        /* ── LAYOUT ── */
        .wrap { max-width: 1200px; margin: 0 auto; padding: 0 32px; position: relative; z-index: 2; }

        /* ── NAVBAR ── */
        nav {
            position: sticky; top: 0; z-index: 300;
            backdrop-filter: blur(32px) saturate(1.6);
            -webkit-backdrop-filter: blur(32px);
            background: rgba(6,4,3,0.78);
            border-bottom: 1px solid var(--border);
        }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .logo { display: flex; align-items: center; gap: 14px; text-decoration: none; }
        .logo-gem {
            width: 42px; height: 42px; border-radius: 14px;
            background: var(--grad-fire);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Fraunces', serif; font-weight: 900; font-size: 20px;
            color: #fff; letter-spacing: -0.02em;
            box-shadow: 0 0 28px var(--glow-amber), inset 0 1px 0 rgba(255,255,255,0.25);
            position: relative; overflow: hidden;
        }
        .logo-gem::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 50%;
            background: linear-gradient(180deg,rgba(255,255,255,0.18) 0%,transparent);
            border-radius: 14px 14px 0 0;
        }
        .logo-name {
            font-family: 'Fraunces', serif; font-weight: 700;
            font-size: 22px; letter-spacing: 0.08em; color: var(--text);
        }
        .nav-links { display: flex; align-items: center; gap: 4px; }
        .nav-link {
            padding: 8px 18px; border-radius: 10px; font-size: 14px; font-weight: 400;
            color: var(--muted); text-decoration: none; transition: color .2s, background .2s;
        }
        .nav-link:hover { color: var(--text); background: rgba(255,140,0,0.07); }
        .btn-fire {
            display: inline-block; padding: 10px 24px; border-radius: 12px;
            background: var(--grad-fire); color: #fff;
            font-family: 'Outfit', sans-serif; font-size: 14px; font-weight: 600;
            text-decoration: none; border: none; cursor: pointer;
            box-shadow: 0 0 30px var(--glow-amber), 0 0 60px var(--glow-coral), inset 0 1px 0 rgba(255,255,255,0.2);
            transition: transform .2s, box-shadow .2s;
            position: relative; overflow: hidden;
        }
        .btn-fire::before {
            content: ''; position: absolute; top: 0; left: -120%; width: 60%; height: 100%;
            background: linear-gradient(90deg,transparent,rgba(255,255,255,0.15),transparent);
            transform: skewX(-20deg); transition: left .55s ease;
        }
        .btn-fire:hover::before { left: 160%; }
        .btn-fire:hover { transform: translateY(-2px); box-shadow: 0 0 50px var(--glow-amber), 0 8px 40px rgba(255,77,46,0.4), inset 0 1px 0 rgba(255,255,255,0.2); }
        .btn-ghost {
            display: inline-block; padding: 10px 24px; border-radius: 12px;
            background: rgba(255,140,0,0.06); color: var(--text);
            border: 1px solid var(--border-hi); font-size: 14px; font-weight: 400;
            text-decoration: none; transition: all .2s; backdrop-filter: blur(6px);
        }
        .btn-ghost:hover { background: rgba(255,140,0,0.12); border-color: var(--amber); transform: translateY(-2px); }
        form.inline { display: inline; }
        button.nav-btn {
            padding: 8px 18px; background: transparent; border: none; cursor: pointer;
            border-radius: 10px; font-size: 14px; font-weight: 400;
            color: var(--muted); font-family: 'Outfit', sans-serif; transition: all .2s;
        }
        button.nav-btn:hover { color: var(--rose); background: rgba(255,63,108,0.07); }

        /* ── HERO ── */
        .hero { padding: 140px 0 60px; position: relative; text-align: center; }
        .hero-bg-word {
            position: absolute; top: 60px; left: 50%; transform: translateX(-50%);
            font-family: 'Fraunces', serif; font-weight: 900;
            font-size: clamp(100px, 20vw, 280px);
            color: transparent;
            -webkit-text-stroke: 1px rgba(255,140,0,0.042);
            white-space: nowrap; user-select: none; pointer-events: none;
            letter-spacing: -0.04em; line-height: 1; z-index: 0;
        }
        .hero-tag {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 7px 20px; border-radius: 100px;
            background: rgba(255,140,0,0.08);
            border: 1px solid rgba(255,140,0,0.25);
            font-size: 13px; font-weight: 500; color: var(--gold);
            margin-bottom: 40px; backdrop-filter: blur(10px);
            animation: riseIn .8s ease both;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.05), 0 0 20px rgba(255,140,0,0.08);
            position: relative; z-index: 2;
        }
        .live-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--emerald); box-shadow: 0 0 10px var(--emerald);
            animation: livePulse 2s ease infinite;
        }
        @keyframes livePulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(0,201,125,0.6); }
            50%      { box-shadow: 0 0 0 6px rgba(0,201,125,0); }
        }
        .hero-h1 {
            font-family: 'Fraunces', serif;
            font-size: clamp(52px, 8.5vw, 100px);
            font-weight: 900; line-height: 0.96;
            letter-spacing: -0.045em; margin-bottom: 30px;
            animation: riseIn .8s .1s ease both; position: relative; z-index: 2;
        }
        .hero-h1 em {
            font-style: italic; font-weight: 700; display: block;
            background: var(--grad-fire);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            filter: drop-shadow(0 0 50px rgba(255,140,0,0.35));
        }
        .hero-p {
            font-size: 18px; font-weight: 300; color: var(--muted);
            max-width: 560px; margin: 0 auto 52px; line-height: 1.8;
            animation: riseIn .8s .2s ease both; position: relative; z-index: 2;
        }
        .hero-p strong { color: var(--text); font-weight: 500; }
        .hero-btns {
            display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;
            animation: riseIn .8s .3s ease both; position: relative; z-index: 2;
        }
        .btn-xl { padding: 16px 40px; font-size: 16px; border-radius: 14px; }

        /* ── STATS BAR ── */
        .stats-bar {
            display: flex; justify-content: center; gap: 0;
            margin: 80px auto 0; max-width: 700px;
            background: var(--surface); border: 1px solid var(--border-hi);
            border-radius: 22px; overflow: hidden;
            animation: riseIn .8s .5s ease both; position: relative; z-index: 2;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04), 0 0 40px rgba(255,140,0,0.05);
        }
        .stats-bar::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,140,0,0.4), transparent);
        }
        .stat-cell {
            flex: 1; padding: 28px 20px; text-align: center;
            border-right: 1px solid var(--border); position: relative;
            transition: background .2s;
        }
        .stat-cell:last-child { border-right: none; }
        .stat-cell:hover { background: rgba(255,140,0,0.04); }
        .stat-n {
            font-family: 'Fraunces', serif; font-size: 34px; font-weight: 700;
            display: block; line-height: 1; margin-bottom: 8px;
        }
        .sn-a { color: var(--amber); text-shadow: 0 0 30px rgba(255,140,0,0.4); }
        .sn-c { color: var(--coral); text-shadow: 0 0 30px rgba(255,77,46,0.4); }
        .sn-g { color: var(--gold);  text-shadow: 0 0 30px rgba(255,192,68,0.4); }
        .stat-l { font-size: 11px; text-transform: uppercase; letter-spacing: 0.12em; color: var(--muted); font-weight: 500; }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── SECTIONS ── */
        section { padding: 120px 0; position: relative; z-index: 2; }
        .sep { height: 1px; background: linear-gradient(90deg, transparent, var(--border-hi), transparent); position: relative; z-index: 2; }
        .tag { font-size: 11px; font-weight: 600; letter-spacing: 0.18em; text-transform: uppercase; color: var(--amber); margin-bottom: 18px; display: inline-block; }
        .h2 { font-family: 'Fraunces', serif; font-weight: 800; font-size: clamp(32px, 4.5vw, 56px); letter-spacing: -0.03em; line-height: 1.08; margin-bottom: 20px; }
        .h2 em { font-style: italic; color: var(--amber); }
        .sub { font-size: 17px; color: var(--muted); max-width: 520px; line-height: 1.8; font-weight: 300; }
        .tc { text-align: center; }
        .tc .sub { margin: 0 auto; }

        /* ── STEPS ── */
        .steps-section { background: linear-gradient(180deg,transparent,rgba(255,140,0,0.025) 50%,transparent); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .steps-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 3px; margin-top: 64px; background: var(--border); border-radius: 24px; overflow: hidden; }
        .step { background: var(--card); padding: 52px 40px; position: relative; overflow: hidden; transition: background .3s; }
        .step:hover { background: #1c1409; }
        .step::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: var(--grad-fire); transform: scaleX(0); transform-origin: left; transition: transform .4s ease; }
        .step:hover::before { transform: scaleX(1); }
        .step-n {
            font-family: 'Fraunces', serif; font-size: 120px; font-weight: 900;
            position: absolute; bottom: -20px; right: -10px; line-height: 1;
            color: transparent; -webkit-text-stroke: 1px rgba(255,140,0,0.07);
            user-select: none; pointer-events: none; transition: -webkit-text-stroke .3s;
        }
        .step:hover .step-n { -webkit-text-stroke: 1px rgba(255,140,0,0.14); }
        .step-ico {
            width: 58px; height: 58px; border-radius: 18px;
            background: rgba(255,140,0,0.1); border: 1px solid rgba(255,140,0,0.22);
            display: flex; align-items: center; justify-content: center; margin-bottom: 28px;
            box-shadow: 0 0 20px rgba(255,140,0,0.1), inset 0 1px 0 rgba(255,255,255,0.06);
            transition: background .3s, box-shadow .3s;
        }
        .step:hover .step-ico { background: rgba(255,140,0,0.18); box-shadow: 0 0 30px rgba(255,140,0,0.2), inset 0 1px 0 rgba(255,255,255,0.1); }
        .step-ico svg { width: 26px; height: 26px; }
        .step-title { font-family: 'Fraunces', serif; font-size: 24px; font-weight: 700; margin-bottom: 12px; }
        .step-desc { font-size: 15px; color: var(--muted); line-height: 1.75; font-weight: 300; }

        /* ── TRUST ── */
        .trust-grid { display: grid; grid-template-columns: 1fr 1.1fr; gap: 80px; align-items: center; }
        .trust-card {
            background: var(--card); border: 1px solid var(--border-hi); border-radius: 28px; padding: 52px 44px;
            position: relative; overflow: hidden;
            box-shadow: 0 50px 100px rgba(0,0,0,0.55), 0 0 80px rgba(255,140,0,0.05), inset 0 1px 0 rgba(255,255,255,0.05);
            transform-style: preserve-3d; transition: transform .4s ease, box-shadow .4s ease;
        }
        .trust-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg,transparent,rgba(255,160,60,0.45),transparent); }
        .trust-card::after { content: ''; position: absolute; top: -100px; right: -80px; width: 300px; height: 300px; background: radial-gradient(circle,rgba(255,140,0,0.1) 0%,transparent 65%); pointer-events: none; }
        .trust-card:hover { transform: rotateY(-4deg) rotateX(2deg); box-shadow: 0 60px 120px rgba(0,0,0,0.6), 0 0 100px rgba(255,140,0,0.07), inset 0 1px 0 rgba(255,255,255,0.05); }

        .ring-box { width: 190px; height: 190px; margin: 0 auto 36px; position: relative; }
        .ring-box svg { width: 100%; height: 100%; overflow: visible; }
        .r-trk { fill: none; stroke: rgba(255,255,255,0.04); stroke-width: 13; }
        .r-fill {
            fill: none; stroke: url(#fg); stroke-width: 13; stroke-linecap: round;
            stroke-dasharray: 490; stroke-dashoffset: 147;
            transform-origin: 50% 50%; transform: rotate(-90deg);
            filter: drop-shadow(0 0 10px rgba(255,140,0,0.7));
            transition: stroke-dashoffset 2s cubic-bezier(.4,0,.2,1);
        }
        .r-inner { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .r-val {
            font-family: 'Fraunces', serif; font-size: 56px; font-weight: 900; line-height: 1;
            background: var(--grad-gold); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            filter: drop-shadow(0 0 24px rgba(255,140,0,0.5));
        }
        .r-cap { font-size: 11px; text-transform: uppercase; letter-spacing: 0.12em; color: var(--muted); margin-top: 4px; }

        .ev-list { display: flex; flex-direction: column; gap: 10px; }
        .ev-row {
            display: flex; align-items: center; justify-content: space-between; padding: 14px 18px;
            background: rgba(0,0,0,0.35); border: 1px solid rgba(255,140,0,0.08);
            border-radius: 12px; font-size: 13.5px; transition: background .25s, border-color .25s;
        }
        .ev-row:hover { background: rgba(255,140,0,0.05); border-color: rgba(255,140,0,0.2); }
        .ev-lbl { color: var(--muted); display: flex; align-items: center; gap: 10px; font-weight: 300; }
        .ev-pip { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
        .pip-g { background: var(--emerald); box-shadow: 0 0 8px var(--emerald); }
        .pip-r { background: var(--rose); box-shadow: 0 0 8px var(--rose); }
        .pip-a { background: var(--amber); box-shadow: 0 0 8px var(--amber); }
        .ev-badge { font-family: 'Fraunces', serif; font-weight: 700; font-size: 14px; padding: 4px 13px; border-radius: 8px; }
        .b-pos { background: rgba(0,201,125,0.1); color: var(--emerald); border: 1px solid rgba(0,201,125,0.2); }
        .b-neg { background: rgba(255,63,108,0.1); color: var(--rose); border: 1px solid rgba(255,63,108,0.2); }
        .b-amb { background: rgba(255,140,0,0.1); color: var(--amber); border: 1px solid rgba(255,140,0,0.2); }

        /* ── FEATURES ── */
        .feats-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; margin-top: 68px; }
        .feat {
            background: var(--card); border: 1px solid var(--border); border-radius: 22px; padding: 40px 34px;
            position: relative; overflow: hidden; transition: border-color .3s, transform .3s, box-shadow .3s; transform-style: preserve-3d;
        }
        .feat::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg,transparent,rgba(255,160,60,0.12),transparent); }
        .feat-line { position: absolute; bottom: 0; left: 0; right: 0; height: 2px; background: var(--grad-fire); transform: scaleX(0); transform-origin: left; transition: transform .4s ease; }
        .feat:hover .feat-line { transform: scaleX(1); }
        .feat:hover { border-color: rgba(255,140,0,0.22); transform: translateY(-6px) rotateX(1.5deg); box-shadow: 0 30px 60px rgba(0,0,0,0.45), 0 0 40px rgba(255,140,0,0.06); }
        .feat-ico { width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 22px; }
        .fi-a { background: rgba(255,140,0,0.13); border: 1px solid rgba(255,140,0,0.22); }
        .fi-c { background: rgba(255,77,46,0.13); border: 1px solid rgba(255,77,46,0.22); }
        .fi-g { background: rgba(0,201,125,0.13); border: 1px solid rgba(0,201,125,0.22); }
        .fi-r { background: rgba(255,63,108,0.13); border: 1px solid rgba(255,63,108,0.22); }
        .fi-y { background: rgba(255,192,68,0.13); border: 1px solid rgba(255,192,68,0.22); }
        .feat-ico svg { width: 24px; height: 24px; }
        .feat-title { font-family: 'Fraunces', serif; font-size: 20px; font-weight: 700; margin-bottom: 10px; }
        .feat-desc { font-size: 14px; color: var(--muted); line-height: 1.75; font-weight: 300; }

        /* ── CTA ── */
        .cta-outer {
            background: var(--card); border: 1px solid var(--border-hi); border-radius: 32px; padding: 96px 64px;
            text-align: center; position: relative; overflow: hidden;
            box-shadow: 0 50px 100px rgba(0,0,0,0.55), 0 0 80px rgba(255,140,0,0.04), inset 0 1px 0 rgba(255,255,255,0.04);
        }
        .cta-outer::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: var(--grad-fire); }
        .cta-glow { position: absolute; top: -150px; left: 50%; transform: translateX(-50%); width: 700px; height: 400px; background: radial-gradient(ellipse,rgba(255,140,0,0.1) 0%,rgba(255,77,46,0.06) 40%,transparent 70%); pointer-events: none; }
        .cta-outer .h2 { font-size: clamp(36px,5vw,62px); position: relative; }
        .cta-outer .sub { margin: 0 auto 48px; position: relative; }

        /* ── FOOTER ── */
        footer { background: var(--bg2); border-top: 1px solid var(--border); padding: 80px 0 48px; position: relative; z-index: 2; }
        .footer-grid { display: grid; grid-template-columns: 2.2fr 1fr 1fr 1fr; gap: 52px; margin-bottom: 56px; }
        .footer-brand p { font-size: 14px; color: var(--muted); line-height: 1.8; margin-top: 18px; max-width: 280px; font-weight: 300; }
        .footer-col h4 { font-family: 'Fraunces', serif; font-size: 11px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; color: var(--dim); margin-bottom: 22px; }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 13px; }
        .footer-col ul li a { font-size: 14px; color: var(--muted); text-decoration: none; transition: color .2s; font-weight: 300; }
        .footer-col ul li a:hover { color: var(--amber); }
        .footer-bottom { border-top: 1px solid var(--border); padding-top: 32px; display: flex; align-items: center; justify-content: space-between; font-size: 13px; color: var(--dim); }
        .footer-bottom a { color: var(--dim); text-decoration: none; }
        .footer-bottom a:hover { color: var(--muted); }

        /* ── REVEAL ── */
        .reveal { opacity: 0; transform: translateY(36px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.in { opacity: 1; transform: translateY(0); }
        .d1 { transition-delay: .1s; } .d2 { transition-delay: .2s; } .d3 { transition-delay: .3s; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1000px) {
            .trust-grid { grid-template-columns: 1fr; gap: 48px; }
            .feats-grid { grid-template-columns: 1fr 1fr; }
            .steps-row { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .feats-grid, .steps-row { grid-template-columns: 1fr; }
            .stats-bar { flex-direction: column; }
            .stat-cell { border-right: none; border-bottom: 1px solid var(--border); }
            .stat-cell:last-child { border-bottom: none; }
            .hero-btns { flex-direction: column; align-items: center; }
            .hero { padding: 100px 0 40px; }
            .cta-outer { padding: 60px 28px; }
            .footer-grid { grid-template-columns: 1fr; gap: 36px; }
            .footer-bottom { flex-direction: column; gap: 12px; text-align: center; }
            body { cursor: auto; }
            #cursor, #cursor-ring { display: none; }
        }
    </style>
</head>
<body>

<div id="cursor"></div>
<div id="cursor-ring"></div>
<canvas id="ember-canvas"></canvas>
<div class="noise"></div>
<div class="vignette"></div>

<!-- ═══ NAV ═══ -->
<nav>
    <div class="wrap nav-inner">
        <a href="/" class="logo">
            <div class="logo-gem">S</div>
            <span class="logo-name">SENETEL</span>
        </a>
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="nav-btn">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Sign In</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-fire">Get Started →</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</nav>

<!-- ═══ HERO ═══ -->
<section class="hero">
    <div class="hero-bg-word">TRUST</div>
    <div class="wrap">
        <div class="hero-tag">
            <span class="live-dot"></span>
            Referral Platform · Trust Scoring · Fraud Detection
        </div>
        <h1 class="hero-h1">
            Build Networks<br>
            <em>Worth Trusting</em>
        </h1>
        <p class="hero-p">
            SENETEL rewards <strong>authentic growth</strong> with intelligent trust scoring,
            real-time fraud detection, and analytics that make your reputation undeniable.
        </p>
        <div class="hero-btns">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-fire btn-xl">Start for Free →</a>
            @endif
            <a href="#how-it-works" class="btn-ghost btn-xl">How It Works ↓</a>
        </div>
        <div class="stats-bar">
            <div class="stat-cell">
                <span class="stat-n sn-a">0–100</span>
                <span class="stat-l">Trust Score Range</span>
            </div>
            <div class="stat-cell">
                <span class="stat-n sn-c">+5 pts</span>
                <span class="stat-l">Per Valid Referral</span>
            </div>
            <div class="stat-cell">
                <span class="stat-n sn-g">100%</span>
                <span class="stat-l">Fraud Detection</span>
            </div>
        </div>
    </div>
</section>

<div class="sep"></div>

<!-- ═══ HOW IT WORKS ═══ -->
<section id="how-it-works" class="steps-section">
    <div class="wrap">
        <div class="tc reveal">
            <span class="tag">How it works</span>
            <h2 class="h2">Three steps to a<br><em>trusted network</em></h2>
            <p class="sub">From signup to earning — frictionless, transparent, and rewarding at every step.</p>
        </div>
        <div class="steps-row">
            <div class="step reveal d1">
                <span class="step-n">01</span>
                <div class="step-ico">
                    <svg fill="none" stroke="#ff8c00" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <h3 class="step-title">Get Your Code</h3>
                <p class="step-desc">Receive a unique 8-character referral code the moment you register. Yours forever — instantly shareable across every platform.</p>
            </div>
            <div class="step reveal d2">
                <span class="step-n">02</span>
                <div class="step-ico">
                    <svg fill="none" stroke="#ff4d2e" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <h3 class="step-title">They Sign Up</h3>
                <p class="step-desc">Anyone registering with your code automatically joins your trusted network. Zero manual tracking, zero spreadsheets.</p>
            </div>
            <div class="step reveal d3">
                <span class="step-n">03</span>
                <div class="step-ico">
                    <svg fill="none" stroke="#ffc044" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <h3 class="step-title">Build Trust</h3>
                <p class="step-desc">Earn +5 trust points per verified referral. Higher score means better rewards, elevated status, and real credibility.</p>
            </div>
        </div>
    </div>
</section>

<div class="sep"></div>

<!-- ═══ TRUST SCORE ═══ -->
<section>
    <div class="wrap">
        <div class="trust-grid">
            <div class="reveal">
                <span class="tag">Trust Score</span>
                <h2 class="h2">Reputation that<br>actually <em>means something</em></h2>
                <p class="sub" style="margin-bottom:40px;">Your score reflects the quality of your network — not just its size. Start at 50, grow with every verified referral, and watch suspicious activity get flagged instantly.</p>
                <div class="ev-list">
                    <div class="ev-row">
                        <span class="ev-lbl"><span class="ev-pip pip-g"></span> Successful referral verified</span>
                        <span class="ev-badge b-pos">+5 pts</span>
                    </div>
                    <div class="ev-row">
                        <span class="ev-lbl"><span class="ev-pip pip-a"></span> New account registered</span>
                        <span class="ev-badge b-amb">Start 50</span>
                    </div>
                    <div class="ev-row">
                        <span class="ev-lbl"><span class="ev-pip pip-r"></span> Suspicious activity detected</span>
                        <span class="ev-badge b-neg">−10 pts</span>
                    </div>
                </div>
            </div>
            <div class="trust-card reveal" id="trustCard">
                <div class="ring-box">
                    <svg viewBox="0 0 190 190">
                        <defs>
                            <linearGradient id="fg" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#ffc044"/>
                                <stop offset="50%" stop-color="#ff8c00"/>
                                <stop offset="100%" stop-color="#ff4d2e"/>
                            </linearGradient>
                        </defs>
                        <circle class="r-trk" cx="95" cy="95" r="78"/>
                        <circle class="r-fill" cx="95" cy="95" r="78" id="ringFill"/>
                    </svg>
                    <div class="r-inner">
                        <span class="r-val" id="ringNum">70</span>
                        <span class="r-cap">Trust Score</span>
                    </div>
                </div>
                <p style="text-align:center;font-size:13px;color:var(--muted);margin-bottom:28px;font-weight:300;">After 4 verified referrals</p>
                <div class="ev-list">
                    <div class="ev-row">
                        <span class="ev-lbl"><span class="ev-pip pip-a"></span> Starting score</span>
                        <span class="ev-badge b-amb">50 pts</span>
                    </div>
                    <div class="ev-row">
                        <span class="ev-lbl"><span class="ev-pip pip-g"></span> 4 referrals × 5 pts</span>
                        <span class="ev-badge b-pos">+20 pts</span>
                    </div>
                    <div class="ev-row">
                        <span class="ev-lbl"><span class="ev-pip pip-g"></span> Current score</span>
                        <span class="ev-badge b-pos">70 pts ✦</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="sep"></div>

<!-- ═══ FEATURES ═══ -->
<section id="features">
    <div class="wrap">
        <div class="tc reveal">
            <span class="tag">Features</span>
            <h2 class="h2">Everything you need,<br><em>nothing you don't</em></h2>
            <p class="sub">Tight, focused, and built for authentic growth — every feature serves a real purpose.</p>
        </div>
        <div class="feats-grid">
            <div class="feat reveal d1">
                <div class="feat-line"></div>
                <div class="feat-ico fi-a"><svg fill="none" stroke="#ff8c00" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg></div>
                <h3 class="feat-title">Unique Referral Codes</h3>
                <p class="feat-desc">Every user gets a permanent 8-character code on signup. Easy to copy, share, and track across any channel.</p>
            </div>
            <div class="feat reveal d2">
                <div class="feat-line"></div>
                <div class="feat-ico fi-c"><svg fill="none" stroke="#ff4d2e" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg></div>
                <h3 class="feat-title">Live Trust Scoring</h3>
                <p class="feat-desc">A dynamic 0–100 score updating in real time. Earn points for quality, lose them for bad behaviour.</p>
            </div>
            <div class="feat reveal d3">
                <div class="feat-line"></div>
                <div class="feat-ico fi-g"><svg fill="none" stroke="#00c97d" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
                <h3 class="feat-title">Smart Fraud Detection</h3>
                <p class="feat-desc">Suspicious patterns are caught automatically. Your network stays clean without any effort from you.</p>
            </div>
            <div class="feat reveal d1">
                <div class="feat-line"></div>
                <div class="feat-ico fi-y"><svg fill="none" stroke="#ffc044" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                <h3 class="feat-title">Real-Time Analytics</h3>
                <p class="feat-desc">Track every referral, monitor score history, and watch your network grow with live dashboard data.</p>
            </div>
            <div class="feat reveal d2">
                <div class="feat-line"></div>
                <div class="feat-ico fi-a"><svg fill="none" stroke="#ff8c00" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
                <h3 class="feat-title">Account Management</h3>
                <p class="feat-desc">All your data in one clean dashboard. Update profile, view referral history, manage settings in seconds.</p>
            </div>
            <div class="feat reveal d3">
                <div class="feat-line"></div>
                <div class="feat-ico fi-r"><svg fill="none" stroke="#ff3f6c" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
                <h3 class="feat-title">Enterprise Security</h3>
                <p class="feat-desc">CSRF tokens, secure sessions, encrypted data, and strict validation baked in from the ground up.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══ CTA ═══ -->
<section>
    <div class="wrap">
        <div class="cta-outer reveal">
            <div class="cta-glow"></div>
            <span class="tag">Get started today</span>
            <h2 class="h2">Ready to build<br><em>real trust?</em></h2>
            <p class="sub">Join users growing authentic networks backed by a system that rewards integrity. Free to start, always.</p>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-fire btn-xl">Create Your Account →</a>
            @endif
        </div>
    </div>
</section>

<!-- ═══ FOOTER ═══ -->
<footer>
    <div class="wrap">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="/" class="logo">
                    <div class="logo-gem">S</div>
                    <span class="logo-name">SENETEL</span>
                </a>
                <p>A trust-based referral platform built for sustainable, fraud-resistant network growth.</p>
            </div>
            <div class="footer-col">
                <h4>Platform</h4>
                <ul>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="#features">Features</a></li>
                    @if (Route::has('login'))
                        <li><a href="{{ route('login') }}">Sign In</a></li>
                    @endif
                </ul>
            </div>
            <div class="footer-col">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Security</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#">Email Support</a></li>
                    <li><a href="#">Twitter / X</a></li>
                    <li><a href="#">GitHub</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 SENETEL. All rights reserved.</span>
            <span>Built with trust and transparency.</span>
        </div>
    </div>
</footer>

<script>
// ── Custom Cursor ──
const cur = document.getElementById('cursor');
const curR = document.getElementById('cursor-ring');
let mx = 0, my = 0, rx = 0, ry = 0;
document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
(function raf() {
    if (cur) { cur.style.left = mx + 'px'; cur.style.top = my + 'px'; }
    rx += (mx - rx) * 0.12; ry += (my - ry) * 0.12;
    if (curR) { curR.style.left = rx + 'px'; curR.style.top = ry + 'px'; }
    requestAnimationFrame(raf);
})();

// cursor size on hover
document.querySelectorAll('a, button').forEach(el => {
    el.addEventListener('mouseenter', () => {
        if (cur) { cur.style.width = '18px'; cur.style.height = '18px'; cur.style.background = 'var(--gold)'; }
        if (curR) { curR.style.width = '54px'; curR.style.height = '54px'; curR.style.borderColor = 'rgba(255,192,68,0.5)'; }
    });
    el.addEventListener('mouseleave', () => {
        if (cur) { cur.style.width = '10px'; cur.style.height = '10px'; cur.style.background = 'var(--amber)'; }
        if (curR) { curR.style.width = '38px'; curR.style.height = '38px'; curR.style.borderColor = 'rgba(255,140,0,0.45)'; }
    });
});

// transition on cursor
if (cur) cur.style.transition = 'width .2s, height .2s, background .2s';
if (curR) curR.style.transition = 'width .3s, height .3s, border-color .2s';

// ── Scroll Reveal ──
const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in'); });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

// ── 3D Tilt ──
document.querySelectorAll('.feat, .step, .trust-card').forEach(card => {
    card.addEventListener('mousemove', e => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - .5;
        const y = (e.clientY - r.top) / r.height - .5;
        card.style.transform = `translateY(-6px) rotateX(${-y * 7}deg) rotateY(${x * 7}deg)`;
    });
    card.addEventListener('mouseleave', () => { card.style.transform = ''; });
});

// ── Animated Trust Ring ──
(function() {
    const fill = document.getElementById('ringFill');
    const num  = document.getElementById('ringNum');
    if (!fill || !num) return;
    const circ = 2 * Math.PI * 78;
    let started = false;
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting && !started) {
            started = true;
            fill.style.strokeDashoffset = circ;
            const t0 = performance.now(), dur = 1800, target = 70;
            (function tick(now) {
                const p = Math.min((now - t0) / dur, 1);
                const ease = p < .5 ? 4*p*p*p : 1 - Math.pow(-2*p+2,3)/2;
                const v = Math.round(ease * target);
                num.textContent = v;
                fill.style.strokeDashoffset = circ * (1 - v/100);
                if (p < 1) requestAnimationFrame(tick);
            })(t0);
        }
    }, { threshold: .4 }).observe(document.getElementById('trustCard'));
})();

// ── Ember Particle Canvas ──
(function() {
    const canvas = document.getElementById('ember-canvas');
    const ctx = canvas.getContext('2d');
    let W, H;
    function resize() { W = canvas.width = innerWidth; H = canvas.height = innerHeight; }
    resize(); window.addEventListener('resize', resize);

    const sparks = Array.from({ length: 80 }, () => mkSpark(true));
    function mkSpark(init) {
        return {
            x: Math.random() * 1920,
            y: init ? Math.random() * 1080 : H + 5,
            r: Math.random() * 1.8 + 0.3,
            vx: (Math.random() - .5) * 0.4,
            vy: -(Math.random() * 0.5 + 0.1),
            life: init ? Math.random() : 1,
            hue: 18 + Math.random() * 35,
            alpha: Math.random() * 0.5 + 0.15,
        };
    }

    const scanLines = Array.from({ length: 4 }, () => ({
        y: Math.random() * 1080, speed: (Math.random()-.5)*.2,
        op: Math.random() * 0.035 + 0.008, w: Math.random()*500+200,
        x: Math.random() * 1920,
    }));

    function draw() {
        ctx.clearRect(0, 0, W, H);
        for (const l of scanLines) {
            l.x += l.speed;
            if (l.x > W + l.w) l.x = -l.w;
            if (l.x < -l.w) l.x = W + l.w;
            const g = ctx.createLinearGradient(l.x-l.w/2, 0, l.x+l.w/2, 0);
            g.addColorStop(0,'transparent'); g.addColorStop(.5,`rgba(255,140,0,${l.op})`); g.addColorStop(1,'transparent');
            ctx.beginPath(); ctx.moveTo(l.x-l.w/2,l.y); ctx.lineTo(l.x+l.w/2,l.y);
            ctx.strokeStyle = g; ctx.lineWidth = 1; ctx.stroke();
        }
        for (const s of sparks) {
            s.x += s.vx; s.y += s.vy; s.life -= 0.004;
            if (s.life <= 0 || s.y < -10) Object.assign(s, mkSpark(false));
            const a = s.life * s.alpha;
            ctx.beginPath(); ctx.arc(s.x, s.y, s.r, 0, Math.PI*2);
            ctx.fillStyle = `hsla(${s.hue},100%,68%,${a})`; ctx.fill();
            if (s.r > 1.1) {
                ctx.beginPath(); ctx.arc(s.x, s.y, s.r*3.5, 0, Math.PI*2);
                ctx.fillStyle = `hsla(${s.hue},100%,68%,${a*0.07})`; ctx.fill();
            }
        }
        requestAnimationFrame(draw);
    }
    draw();
})();
</script>
</body>
</html>