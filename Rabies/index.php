<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #1a2e5a;
            --navy-dark:  #111e3d;
            --navy-deep:  #0d1830;
            --navy-mid:   #1e3568;
            --green:      #6abf3a;
            --green-dark: #4ea028;
            --green-light:#8dd660;
            --white:      #ffffff;
            --off-white:  #f4f7fc;
            --text:       #1a2e5a;
            --muted:      #6b7fa8;
            --border:     rgba(26, 46, 90, 0.12);
            --border-green: rgba(106, 191, 58, 0.3);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--off-white);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        main {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: calc(100vh - 56px);
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            background: linear-gradient(145deg, var(--navy-dark) 0%, var(--navy) 55%, var(--navy-mid) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 72px 64px;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            top: -140px; right: -140px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(106,191,58,0.13) 0%, transparent 70%);
            pointer-events: none;
        }
        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -100px; left: -80px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(106,191,58,0.07) 0%, transparent 70%);
            pointer-events: none;
        }

        .shield-watermark {
            position: absolute;
            right: -40px; bottom: 30px;
            width: 300px; height: 300px;
            opacity: 0.04;
            pointer-events: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 60px;
            animation: fadeUp 0.5s ease both;
            position: relative; z-index: 1;
        }

        .brand-shield { width: 46px; height: 46px; }
        .brand-text-wrap { display: flex; flex-direction: column; line-height: 1.15; }

        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 22px;
            letter-spacing: -0.3px;
            color: var(--white);
        }
        .brand-name span { color: var(--green); }

        .brand-tagline {
            font-size: 11px;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.4px;
        }

        .hero-text {
            animation: fadeUp 0.5s ease 0.1s both;
            position: relative; z-index: 1;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(106,191,58,0.13);
            border: 1px solid rgba(106,191,58,0.28);
            border-radius: 100px;
            padding: 5px 14px 5px 9px;
            margin-bottom: 24px;
        }

        .hero-pill-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--green);
            animation: pulse 2s ease-in-out infinite;
        }

        .hero-pill span {
            font-size: 11px;
            font-weight: 600;
            color: var(--green-light);
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .hero-heading {
            font-family: 'Syne', sans-serif;
            font-size: 48px;
            font-weight: 800;
            line-height: 1.06;
            letter-spacing: -1.5px;
            color: var(--white);
            margin-bottom: 20px;
        }

        .hero-heading em {
            font-style: normal;
            color: var(--green);
        }

        .hero-sub {
            font-size: 15px;
            color: rgba(255,255,255,0.5);
            line-height: 1.65;
            max-width: 360px;
            font-weight: 300;
            margin-bottom: 52px;
        }

        .stats {
            display: flex;
            animation: fadeUp 0.5s ease 0.2s both;
            position: relative; z-index: 1;
        }

        .stat {
            padding-right: 36px;
            margin-right: 36px;
            border-right: 1px solid rgba(255,255,255,0.1);
        }
        .stat:last-child { border-right: none; margin-right: 0; padding-right: 0; }

        .stat-number {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--white);
        }
        .stat-number span { color: var(--green); }
        .stat-label { font-size: 12px; color: rgba(255,255,255,0.38); margin-top: 3px; }

        .dot-grid {
            position: absolute;
            bottom: 56px; left: 64px;
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 10px;
            opacity: 0.18;
            pointer-events: none;
        }
        .dot { width: 3px; height: 3px; border-radius: 50%; background: var(--green); }

        /* ── RIGHT PANEL ── */
        .panel-right {
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 72px 64px;
            animation: fadeUp 0.5s ease 0.12s both;
            position: relative;
        }

        .panel-right::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--navy) 0%, var(--green) 100%);
        }

        .form-card { max-width: 380px; width: 100%; margin: 0 auto; }
        .form-header { margin-bottom: 36px; }

        .form-eyebrow {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--green-dark);
            margin-bottom: 10px;
        }

        .form-title {
            font-family: 'Syne', sans-serif;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--navy-dark);
            margin-bottom: 8px;
        }

        .form-subtitle { font-size: 14px; color: var(--muted); }

        .form-subtitle a {
            color: var(--navy);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1.5px solid var(--border-green);
            transition: color 0.2s, border-color 0.2s;
        }
        .form-subtitle a:hover { color: var(--green-dark); border-color: var(--green-dark); }

        .input-group { margin-bottom: 16px; }

        .input-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.6px;
            color: var(--navy);
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        .input-wrapper { position: relative; }

        .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            width: 16px; height: 16px;
            stroke: var(--muted);
            transition: stroke 0.2s;
            pointer-events: none;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 13px 16px 13px 44px;
            background: var(--off-white);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            color: var(--navy-dark);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,46,90,0.07);
        }

        .input-wrapper:focus-within .input-icon { stroke: var(--navy); }
        input::placeholder { color: #aab5cc; font-weight: 300; }

        .toggle-password {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer; color: var(--muted);
            display: flex; align-items: center;
            padding: 4px;
            transition: color 0.2s;
        }
        .toggle-password:hover { color: var(--navy); }
        .toggle-password svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .form-row {
            display: flex;
            justify-content: flex-end;
            margin: -4px 0 24px;
        }

        .forgot-link {
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .forgot-link:hover { color: var(--navy); }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-mid) 100%);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }

        .btn-login::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.09) 0%, transparent 60%);
            pointer-events: none;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 2.5px;
            background: var(--green);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(26, 46, 90, 0.28);
        }
        .btn-login:hover::before { transform: scaleX(1); }
        .btn-login:active { transform: translateY(0); }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 24px 0;
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .app-badges { display: flex; gap: 10px; }

        .app-badge {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px;
            background: var(--off-white);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            color: var(--navy);
            text-decoration: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .app-badge:hover {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 2px 10px rgba(26,46,90,0.08);
        }
        .app-badge svg { width: 15px; height: 15px; fill: var(--navy); }

        footer {
            background: var(--white);
            border-top: 1px solid var(--border);
            padding: 14px 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-links { display: flex; gap: 20px; list-style: none; flex-wrap: wrap; }
        .footer-links a { font-size: 11px; color: var(--muted); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--navy); }
        .footer-copy { font-size: 11px; color: var(--muted); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.5; transform: scale(0.8); }
        }

        @media (max-width: 900px) {
            main { grid-template-columns: 1fr; }
            .panel-left { display: none; }
            .panel-right { padding: 48px 28px; }
            footer { padding: 14px 28px; }
            .footer-links { gap: 14px; }
        }
    </style>
</head>
<body>
<main>

    <!-- LEFT: Hero -->
    <div class="panel-left">
        <div class="brand">
            <svg class="brand-shield" viewBox="0 0 44 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#sg)" stroke="rgba(255,255,255,0.15)" stroke-width="1"/>
                <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="white" opacity="0.9"/>
                <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="white" opacity="0.45"/>
                <defs>
                    <linearGradient id="sg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#4ea0e0"/>
                        <stop offset="100%" stop-color="#1a2e5a"/>
                    </linearGradient>
                </defs>
            </svg>
            <div class="brand-text-wrap">
                <div class="brand-name">Rabie<span>Safe.</span></div>
                <div class="brand-tagline">Protecting Our Community</div>
            </div>
        </div>

        <div class="hero-text">
            <div class="hero-pill">
                <div class="hero-pill-dot"></div>
                <span>Prevention Platform</span>
            </div>
            <h1 class="hero-heading">Stay<br>Protected.<br><em>Stay Safe.</em></h1>
            <p class="hero-sub">Monitor, track, and manage rabies prevention for you and your community — all in one place.</p>
        </div>



        <div class="dot-grid">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div>
            <div class="dot"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div>
            <div class="dot"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div>
            <div class="dot"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div>
            <div class="dot"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div>
            <div class="dot"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </div>

        <svg class="shield-watermark" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="white"/>
        </svg>
    </div>

    <!-- RIGHT: Form -->
    <div class="panel-right">
        <div class="form-card">
            <div class="form-header">
                <div class="form-eyebrow">Welcome back</div>
                <h2 class="form-title">Sign in to your account</h2>
                <p class="form-subtitle">No account? <a href="registration.php">Create one free</a></p>
            </div>

            <form action="login.php" method="POST">
                <div class="input-group">
                    <label class="input-label" for="username">Username</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required>
                    </div>
                </div>

                <div class="input-group">
                    <label class="input-label" for="password">Password</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword(this)" aria-label="Toggle password visibility">
                            <svg viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-row">
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <input type="submit" value="Log in" class="btn-login">
            </form>

            <div class="divider">Get the app</div>

            <div class="app-badges">
                <a href="#" class="app-badge">
                    <svg viewBox="0 0 24 24"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                    App Store
                </a>
                <a href="#" class="app-badge">
                    <svg viewBox="0 0 24 24"><path d="M3.18 23.76c.3.17.64.22.97.14l.05-.03 10.81-6.24-2.33-2.33-9.5 8.46zm-1.1-20.6C2.03 3.4 2 3.67 2 3.95v16.1c0 .28.03.55.08.8l9.62-9.55-9.62-9.14zM20.47 10.2l-2.17-1.26-2.63 2.58 2.63 2.63 2.2-1.27c.63-.36 1-.99 1-1.67s-.4-1.3-1.03-1.01zM4.15.24L4.1.21C3.76.13 3.4.18 3.1.36L12.74 9.9l2.33-2.33L4.15.24z"/></svg>
                    Google Play
                </a>
            </div>
        </div>
    </div>

</main>

<footer>
    <ul class="footer-links">
        <li><a href="#">About</a></li>
        <li><a href="#">Support</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Privacy</a></li>
        <li><a href="#">Terms</a></li>
        <li><a href="#">API</a></li>
    </ul>
    <div style="display:flex;align-items:center;gap:16px;">
        <span class="footer-copy">© 2026 RabieSafe</span>
        <a href="admin.php"
           style="display:inline-flex;align-items:center;gap:5px;font-size:11px;color:#aab5cc;text-decoration:none;border:1px solid rgba(26,46,90,0.1);border-radius:6px;padding:3px 9px;transition:color 0.2s,border-color 0.2s;"
           onmouseover="this.style.color='#1a2e5a';this.style.borderColor='rgba(26,46,90,0.3)'"
           onmouseout="this.style.color='#aab5cc';this.style.borderColor='rgba(26,46,90,0.1)'">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
            Admin
        </a>
    </div>
</footer>

<script>
function togglePassword(btn) {
    const input = document.getElementById('password');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.querySelector('svg').innerHTML = isHidden
        ? '<line x1="1" y1="1" x2="23" y2="23"/><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>'
        : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
}
</script>
</body>
</html>