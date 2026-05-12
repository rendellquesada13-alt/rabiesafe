<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #1a2e5a;
            --navy-dark:  #111e3d;
            --navy-mid:   #1e3568;
            --green:      #6abf3a;
            --green-dark: #4ea028;
            --green-light:#8dd660;
            --white:      #ffffff;
            --off-white:  #f4f7fc;
            --muted:      #6b7fa8;
            --border:     rgba(26, 46, 90, 0.12);
            --shadow:     0 2px 16px rgba(26,46,90,0.08);
            --shadow-lg:  0 8px 32px rgba(26,46,90,0.13);
            --danger:     #e53e3e;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--off-white);
            color: var(--navy);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ── NAVBAR ── */
        .nav {
            position: sticky; top: 0; z-index: 100;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 12px rgba(26,46,90,0.06);
            height: 60px;
            display: flex; align-items: center;
            padding: 0 24px;
        }

        .nav__logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav__logo-shield { width: 32px; height: 32px; }
        .nav__logo-text { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 18px; color: var(--navy); letter-spacing: -0.3px; }
        .nav__logo-text span { color: var(--green); }

        /* ── PAGE ── */
        .page {
            flex: 1;
            display: flex; align-items: flex-start; justify-content: center;
            padding: 48px 16px 64px;
        }

        .card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-lg);
            width: 100%; max-width: 520px;
            overflow: hidden;
            animation: fadeUp 0.5s ease both;
        }

        /* Card Header */
        .card-header {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-mid) 100%);
            padding: 28px 32px;
            position: relative; overflow: hidden;
        }
        .card-header::before {
            content: '';
            position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px; border-radius: 50%;
            background: radial-gradient(circle, rgba(106,191,58,0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .card-header-inner { display: flex; align-items: center; gap: 14px; position: relative; z-index: 1; }

        /* Avatar preview in header */
        .header-avatar-wrap { position: relative; flex-shrink: 0; cursor: pointer; }
        .header-avatar-ring {
            width: 64px; height: 64px; border-radius: 50%;
            padding: 2px;
            background: linear-gradient(135deg, rgba(255,255,255,0.4), rgba(106,191,58,0.6));
        }
        .header-avatar-inner {
            width: 100%; height: 100%; border-radius: 50%;
            border: 2px solid var(--navy-dark);
            overflow: hidden; background: rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
        }
        .header-avatar-inner img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .header-avatar-inner svg { width: 28px; height: 28px; stroke: rgba(255,255,255,0.5); fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }

        .avatar-edit-badge {
            position: absolute; bottom: 0; right: 0;
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--green); border: 2px solid var(--navy-dark);
            display: flex; align-items: center; justify-content: center;
        }
        .avatar-edit-badge svg { width: 9px; height: 9px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

        .card-header-text { flex: 1; }
        .card-eyebrow { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--green-light); margin-bottom: 4px; }
        .card-title { font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 800; color: white; letter-spacing: -0.3px; }
        .card-subtitle { font-size: 12px; color: rgba(255,255,255,0.45); margin-top: 2px; font-weight: 300; }

        /* Alert banner */
        .alert-banner {
            display: none;
            margin: 20px 28px 0;
            padding: 12px 16px;
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            font-size: 13px; color: var(--danger); font-weight: 500;
        }
        .alert-banner.show { display: flex; align-items: center; gap: 8px; }
        .alert-banner svg { width: 15px; height: 15px; stroke: var(--danger); fill: none; stroke-width: 2; stroke-linecap: round; flex-shrink: 0; }

        /* Form body */
        .card-body { padding: 24px 28px 28px; }

        /* Section divider */
        .form-section-label {
            font-size: 10px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--muted);
            margin-bottom: 14px; margin-top: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .form-section-label::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }
        .form-section-label:first-child { margin-top: 0; }

        /* Input group */
        .input-group { margin-bottom: 14px; }
        .input-label {
            display: block; font-size: 11px; font-weight: 600;
            letter-spacing: 0.5px; text-transform: uppercase; color: var(--navy);
            margin-bottom: 6px;
        }
        .input-label .req { color: var(--danger); margin-left: 2px; }

        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
            width: 15px; height: 15px; stroke: var(--muted);
            transition: stroke 0.2s; pointer-events: none;
            fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }
        .input-wrapper:focus-within .input-icon { stroke: var(--navy); }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea {
            width: 100%;
            font-family: 'DM Sans', sans-serif; font-size: 14px;
            color: var(--navy-dark);
            background: var(--off-white);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] { padding: 11px 14px 11px 40px; }
        textarea { padding: 12px 14px; resize: none; min-height: 88px; line-height: 1.55; }

        input:focus, textarea:focus {
            border-color: var(--navy); background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,46,90,0.07);
        }
        input::placeholder, textarea::placeholder { color: #aab5cc; font-weight: 300; }

        /* Password toggle */
        .toggle-pw {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--muted); display: flex; align-items: center;
            padding: 4px; transition: color 0.2s;
        }
        .toggle-pw:hover { color: var(--navy); }
        .toggle-pw svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* Password strength */
        .pw-strength { display: flex; gap: 4px; margin-top: 6px; }
        .pw-bar { flex: 1; height: 3px; border-radius: 2px; background: var(--border); transition: background 0.3s; }
        .pw-bar.weak   { background: #e53e3e; }
        .pw-bar.medium { background: #ed8936; }
        .pw-bar.strong { background: var(--green); }
        .pw-hint { font-size: 11px; color: var(--muted); margin-top: 4px; }

        /* Profile image upload */
        .upload-zone {
            border: 2px dashed var(--border); border-radius: 10px;
            padding: 18px; text-align: center; cursor: pointer;
            background: var(--off-white); position: relative;
            transition: border-color 0.2s, background 0.2s;
        }
        .upload-zone:hover { border-color: var(--navy); background: #eef1f8; }
        .upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .upload-zone-icon { width: 36px; height: 36px; border-radius: 10px; background: var(--white); border: 1.5px solid var(--border); display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; box-shadow: var(--shadow); }
        .upload-zone-icon svg { width: 18px; height: 18px; stroke: var(--muted); fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
        .upload-zone-text { font-size: 13px; color: var(--muted); }
        .upload-zone-text strong { color: var(--navy); font-weight: 600; }
        #file-name { font-size: 11px; color: var(--green-dark); margin-top: 4px; display: none; font-weight: 500; }

        /* Submit button */
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid));
            color: white; border: none; border-radius: 10px;
            font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 700;
            cursor: pointer; margin-top: 20px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: transform 0.15s, box-shadow 0.2s;
            position: relative; overflow: hidden;
        }
        .btn-submit::before {
            content: ''; position: absolute; bottom: 0; left: 0; right: 0;
            height: 2.5px; background: var(--green);
            transform: scaleX(0); transition: transform 0.3s;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(26,46,90,0.28); }
        .btn-submit:hover::before { transform: scaleX(1); }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit svg { width: 16px; height: 16px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .signin-link { text-align: center; margin-top: 16px; font-size: 13px; color: var(--muted); }
        .signin-link a { color: var(--navy); font-weight: 600; text-decoration: none; border-bottom: 1.5px solid rgba(106,191,58,0.4); transition: color 0.2s; }
        .signin-link a:hover { color: var(--green-dark); }

        /* Footer */
        footer {
            background: var(--white); border-top: 1px solid var(--border);
            padding: 14px 64px; display: flex; justify-content: space-between; align-items: center;
        }
        .footer-links { display: flex; gap: 20px; list-style: none; flex-wrap: wrap; }
        .footer-links a { font-size: 11px; color: var(--muted); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--navy); }
        .footer-copy { font-size: 11px; color: var(--muted); }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 580px) {
            .card-header { padding: 22px 20px; }
            .card-body { padding: 20px; }
            footer { padding: 14px 20px; }
            .footer-links { gap: 12px; }
        }
    </style>
</head>
<body>

<?php
    // Show error alert if username taken
    $show_alert = isset($_GET['reg']) && $_GET['reg'] === '0';
    // Get username for back link
    $back_username = isset($_GET['username']) ? htmlspecialchars($_GET['username']) : '';
?>

<!-- NAVBAR -->
<nav class="nav">
    <a href="<?php echo $back_username ? 'feed.php?username=' . $back_username : 'index.html' ?>" class="nav__logo">
        <svg class="nav__logo-shield" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#epsg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs>
                <linearGradient id="epsg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/>
                </linearGradient>
            </defs>
        </svg>
        <span class="nav__logo-text">Rabie<span>Safe.</span></span>
    </a>
</nav>

<!-- PAGE -->
<div class="page">
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <div class="card-header-inner">
            <div class="header-avatar-wrap" onclick="document.getElementById('image').click()">
                <div class="header-avatar-ring">
                    <div class="header-avatar-inner">
                        <img id="avatar-preview" src="" alt="" style="display:none">
                        <svg id="avatar-placeholder" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                </div>
                <div class="avatar-edit-badge">
                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
            </div>
            <div class="card-header-text">
                <div class="card-eyebrow">Community Account</div>
                <div class="card-title">Create Your Profile</div>
                <div class="card-subtitle">Join the RabieSafe community</div>
            </div>
        </div>
    </div>

    <!-- Error alert -->
    <div class="alert-banner <?php echo $show_alert ? 'show' : '' ?>" id="alert-banner">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Username already taken. Please choose a different username.
    </div>

    <!-- Form body -->
    <div class="card-body">
        <form action="create_account.php" method="POST" enctype="multipart/form-data" id="reg-form">

            <!-- Hidden file input triggered by avatar click -->
            <input type="file" name="image" id="image" accept="image/*" style="display:none" onchange="previewAvatar(this)">

            <div class="form-section-label">Account Info</div>

            <!-- Username -->
            <div class="input-group">
                <label class="input-label" for="username">Username <span class="req">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <input type="text" id="username" name="username" placeholder="e.g. juandelacruz" maxlength="25" required>
                </div>
            </div>

            <!-- Profile Name -->
            <div class="input-group">
                <label class="input-label" for="profilename">Display Name <span class="req">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <input type="text" id="profilename" name="profilename" placeholder="Juan dela Cruz" maxlength="25" required>
                </div>
            </div>

            <!-- Email -->
            <div class="input-group">
                <label class="input-label" for="email">Email Address <span class="req">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <input type="email" id="email" name="email" placeholder="juan@email.com" required>
                </div>
            </div>

            <div class="form-section-label">Security</div>

            <!-- Password -->
            <div class="input-group">
                <label class="input-label" for="password">Password <span class="req">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input type="password" id="password" name="password" placeholder="Min. 8 characters" required oninput="checkStrength(this.value)">
                    <button type="button" class="toggle-pw" onclick="togglePw('password', this)" aria-label="Toggle password">
                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <div class="pw-strength">
                    <div class="pw-bar" id="bar1"></div>
                    <div class="pw-bar" id="bar2"></div>
                    <div class="pw-bar" id="bar3"></div>
                    <div class="pw-bar" id="bar4"></div>
                </div>
                <div class="pw-hint" id="pw-hint">Use 8+ characters with uppercase, numbers, and symbols.</div>
            </div>

            <div class="form-section-label">About You</div>

            <!-- Bio -->
            <div class="input-group">
                <label class="input-label" for="bio">Bio <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
                <textarea id="bio" name="bio" placeholder="Tell the community a little about yourself…" maxlength="1000"></textarea>
            </div>

            <!-- Profile Picture -->
            <div class="input-group">
                <label class="input-label">Profile Photo <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
                <div class="upload-zone" onclick="document.getElementById('image').click()">
                    <div class="upload-zone-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    </div>
                    <div class="upload-zone-text"><strong>Click to upload</strong> or drag & drop</div>
                    <div class="upload-zone-text" style="font-size:11px;margin-top:2px;">JPG, PNG up to 2MB</div>
                    <div id="file-name"></div>
                </div>
            </div>

            <button type="submit" name="register" class="btn-submit">
                <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                Create Account
            </button>
        </form>

        <p class="signin-link">Already have an account? <a href="index.php">Sign in</a></p>
    </div>

</div>
</div>

<footer>
    <ul class="footer-links">
        <li><a href="#">About</a></li>
        <li><a href="#">Support</a></li>
        <li><a href="#">Privacy</a></li>
        <li><a href="#">Terms</a></li>
    </ul>
    <span class="footer-copy">© 2026 RabieSafe</span>
</footer>

<script>
// ── Avatar preview (header + file label) ──
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('avatar-preview');
            const ph  = document.getElementById('avatar-placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            ph.style.display  = 'none';
        };
        reader.readAsDataURL(input.files[0]);

        const label = document.getElementById('file-name');
        label.textContent = '✓ ' + input.files[0].name;
        label.style.display = 'block';
    }
}

// ── Password toggle ──
function togglePw(id, btn) {
    const input  = document.getElementById(id);
    const hidden = input.type === 'password';
    input.type = hidden ? 'text' : 'password';
    btn.querySelector('svg').innerHTML = hidden
        ? '<line x1="1" y1="1" x2="23" y2="23"/><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>'
        : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
}

// ── Password strength ──
function checkStrength(val) {
    const bars  = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
    const hint  = document.getElementById('pw-hint');
    let score   = 0;
    if (val.length >= 8)                     score++;
    if (/[A-Z]/.test(val))                   score++;
    if (/[0-9]/.test(val))                   score++;
    if (/[^A-Za-z0-9]/.test(val))            score++;

    const levels = ['', 'weak', 'medium', 'strong', 'strong'];
    const hints  = [
        'Use 8+ characters with uppercase, numbers, and symbols.',
        'Weak — add uppercase letters, numbers or symbols.',
        'Fair — add numbers or special characters.',
        'Good — add a special character for stronger security.',
        'Strong password!'
    ];

    bars.forEach((b, i) => {
        b.className = 'pw-bar' + (i < score ? ' ' + levels[score] : '');
    });
    hint.textContent = hints[score];
    hint.style.color = score <= 1 ? 'var(--danger)' : score === 2 ? '#ed8936' : 'var(--green-dark)';
}
</script>
</body>
</html>