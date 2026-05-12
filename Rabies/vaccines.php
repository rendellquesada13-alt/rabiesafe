<?php
    $username = isset($_GET['username']) ? htmlspecialchars($_GET['username']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Vaccines | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy: #1a2e5a; --navy-dark: #111e3d; --navy-mid: #1e3568;
            --green: #6abf3a; --green-dark: #4ea028;
            --white: #ffffff; --off: #f4f7fc; --muted: #6b7fa8;
            --border: rgba(26,46,90,0.11); --shadow: 0 2px 16px rgba(26,46,90,0.08);
            --red: #e53e3e; --red-lt: #fff0f0; --orange: #dd6b20; --orange-lt: #fff7ed;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--off); color: var(--navy); min-height: 100vh; display: flex; flex-direction: column; }

        /* NAV */
        .nav { position: sticky; top: 0; z-index: 100; background: var(--white); border-bottom: 1px solid var(--border); box-shadow: 0 1px 12px rgba(26,46,90,0.06); height: 60px; display: flex; align-items: center; padding: 0 24px; gap: 16px; }
        .nav__logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav__logo-text { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 18px; color: var(--navy); letter-spacing: -0.3px; }
        .nav__logo-text span { color: var(--green); }
        .nav__back { margin-left: auto; display: flex; align-items: center; gap: 6px; text-decoration: none; font-size: 13px; font-weight: 500; color: var(--muted); padding: 7px 14px; border-radius: 100px; border: 1.5px solid var(--border); transition: color 0.2s, border-color 0.2s; }
        .nav__back:hover { color: var(--navy); border-color: var(--navy); }
        .nav__back svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* HERO */
        .hero { background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid)); padding: 40px 24px; text-align: center; position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; top: -80px; right: -80px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(106,191,58,0.12) 0%, transparent 70%); pointer-events: none; }
        .hero-pill { display: inline-flex; align-items: center; gap: 7px; background: rgba(106,191,58,0.15); border: 1px solid rgba(106,191,58,0.3); border-radius: 100px; padding: 5px 14px; margin-bottom: 16px; }
        .hero-pill-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--green); animation: pulse 2s ease-in-out infinite; }
        .hero-pill span { font-size: 11px; font-weight: 700; color: #8dd660; letter-spacing: 1px; text-transform: uppercase; }
        .hero h1 { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; color: #fff; letter-spacing: -0.5px; margin-bottom: 10px; }
        .hero h1 em { font-style: normal; color: var(--green); }
        .hero p { font-size: 14px; color: rgba(255,255,255,0.55); max-width: 520px; margin: 0 auto; line-height: 1.65; font-weight: 300; }

        /* LAYOUT */
        .layout { max-width: 820px; margin: 0 auto; padding: 32px 16px 80px; flex: 1; }

        /* SECTION HEADER */
        .section-head { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; margin-top: 32px; }
        .section-head:first-child { margin-top: 0; }
        .section-head h2 { font-family: 'Syne', sans-serif; font-size: 16px; font-weight: 800; color: var(--navy-dark); }
        .section-line { flex: 1; height: 1px; background: var(--border); }

        /* ALERT BOX */
        .alert-box { background: rgba(229,62,62,0.06); border: 1px solid rgba(229,62,62,0.2); border-radius: 14px; padding: 16px 20px; margin-bottom: 24px; display: flex; gap: 14px; align-items: flex-start; }
        .alert-box svg { width: 20px; height: 20px; stroke: var(--red); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 2px; }
        .alert-box strong { font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700; color: #c53030; display: block; margin-bottom: 4px; }
        .alert-box p { font-size: 13px; color: #c53030; line-height: 1.55; }

        /* VACCINE CARD */
        .vaccine-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .vaccine-card { background: var(--white); border: 1px solid var(--border); border-radius: 16px; box-shadow: var(--shadow); padding: 20px; display: flex; flex-direction: column; gap: 10px; transition: transform 0.15s, box-shadow 0.2s; }
        .vaccine-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,46,90,0.1); }
        .vaccine-card-top { display: flex; align-items: center; gap: 12px; }
        .vaccine-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .vaccine-icon svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .vaccine-icon--green { background: rgba(106,191,58,0.1); color: var(--green-dark); }
        .vaccine-icon--navy { background: rgba(26,46,90,0.07); color: var(--navy-mid); }
        .vaccine-icon--orange { background: rgba(221,107,32,0.1); color: var(--orange); }
        .vaccine-name { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: var(--navy-dark); }
        .vaccine-brand { font-size: 11px; color: var(--muted); font-weight: 500; }
        .vaccine-desc { font-size: 13px; color: var(--navy); line-height: 1.6; }
        .vaccine-tags { display: flex; flex-wrap: wrap; gap: 5px; }
        .vaccine-tag { display: inline-flex; align-items: center; background: rgba(26,46,90,0.06); border-radius: 100px; padding: 3px 9px; font-size: 11px; font-weight: 500; color: var(--navy-mid); }
        .vaccine-avail { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; border-radius: 100px; padding: 4px 11px; }
        .vaccine-avail--yes { background: rgba(106,191,58,0.1); color: var(--green-dark); border: 1px solid rgba(106,191,58,0.25); }
        .vaccine-avail--rhu { background: rgba(26,46,90,0.07); color: var(--navy-mid); border: 1px solid rgba(26,46,90,0.15); }
        .vaccine-avail--hospital { background: var(--orange-lt); color: var(--orange); border: 1px solid #fed7aa; }
        .vaccine-avail svg { width: 10px; height: 10px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

        /* STEP CARD */
        .steps-card { background: var(--white); border: 1px solid var(--border); border-radius: 16px; box-shadow: var(--shadow); padding: 24px; margin-bottom: 24px; }
        .step { display: flex; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--border); }
        .step:last-child { border-bottom: none; padding-bottom: 0; }
        .step-num { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid)); color: #fff; font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .step-body strong { font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700; color: var(--navy-dark); display: block; margin-bottom: 3px; }
        .step-body p { font-size: 13px; color: var(--muted); line-height: 1.55; }

        /* INFO CARDS */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 24px; }
        .info-card { background: var(--white); border: 1px solid var(--border); border-radius: 14px; padding: 18px 20px; }
        .info-card h3 { font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700; color: var(--navy-dark); margin-bottom: 8px; display: flex; align-items: center; gap: 7px; }
        .info-card h3 svg { width: 15px; height: 15px; stroke: var(--muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .info-card ul { list-style: none; display: flex; flex-direction: column; gap: 5px; }
        .info-card ul li { font-size: 13px; color: var(--navy); display: flex; align-items: flex-start; gap: 7px; line-height: 1.5; }
        .info-card ul li::before { content: '›'; color: var(--green-dark); font-weight: 700; flex-shrink: 0; }

        /* HOTLINE */
        .hotline-card { background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid)); border-radius: 16px; padding: 24px; display: flex; align-items: center; gap: 20px; color: #fff; margin-bottom: 24px; }
        .hotline-icon { width: 48px; height: 48px; border-radius: 14px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .hotline-icon svg { width: 22px; height: 22px; stroke: #fff; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .hotline-num { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800; color: var(--green); letter-spacing: -0.5px; }
        .hotline-label { font-size: 13px; color: rgba(255,255,255,0.55); }
        .hotline-sub { font-size: 12px; color: rgba(255,255,255,0.4); margin-top: 2px; }

        /* MOBILE */
        .mobile-nav-bottom { display: none; position: fixed; bottom: 0; left: 0; right: 0; z-index: 200; background: var(--white); border-top: 1px solid var(--border); padding: 8px 0 env(safe-area-inset-bottom,8px); box-shadow: 0 -4px 16px rgba(26,46,90,0.08); }
        .mobile-nav-bottom-inner { display: flex; justify-content: space-around; align-items: center; }
        .mob-nav-btn { display: flex; flex-direction: column; align-items: center; gap: 3px; text-decoration: none; color: var(--muted); font-size: 10px; font-weight: 600; padding: 6px 12px; border-radius: 10px; transition: color 0.2s; font-family: 'Syne', sans-serif; letter-spacing: 0.3px; }
        .mob-nav-btn svg { width: 22px; height: 22px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .mob-nav-btn.active, .mob-nav-btn:hover { color: var(--navy); }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.5;transform:scale(0.8)} }

        @media (max-width: 600px) {
            .nav__logo-text { font-size: 15px; }
            .hero { padding: 28px 16px; }
            .hero h1 { font-size: 22px; }
            .info-grid { grid-template-columns: 1fr; }
            .hotline-card { flex-direction: column; text-align: center; gap: 12px; }
            footer { display: none; }
            .mobile-nav-bottom { display: block; }
        }
        footer { background: var(--white); border-top: 1px solid var(--border); padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; font-size: 11px; color: var(--muted); }
    </style>
</head>
<body>

<nav class="nav">
    <a href="<?php echo $username ? 'feed.php?username='.$username : 'index.php' ?>" class="nav__logo">
        <svg width="30" height="30" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#vsg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs><linearGradient id="vsg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/></linearGradient></defs>
        </svg>
        <span class="nav__logo-text">Rabie<span>Safe.</span></span>
    </a>
    <?php if ($username): ?>
    <a href="feed.php?username=<?php echo $username ?>" class="nav__back">
        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Feed
    </a>
    <?php endif; ?>
</nav>

<!-- Hero -->
<div class="hero">
    <div class="hero-pill"><div class="hero-pill-dot"></div><span>Health Information</span></div>
    <h1>Available <em>Vaccines</em><br>for Rabies</h1>
    <p>Know your options. Rabies is 100% preventable when treated promptly. Find out which vaccines are available near you and what to do after an animal bite.</p>
</div>

<div class="layout">

    <!-- Emergency Alert -->
    <div class="alert-box" style="animation:fadeUp 0.4s ease both;">
        <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <div>
            <strong>⚠️ Bitten by an animal? Act immediately.</strong>
            <p>Wash the wound with soap and water for 15 minutes, then go to your nearest health center or hospital RIGHT AWAY. Do not wait for symptoms — rabies is fatal once symptoms appear.</p>
        </div>
    </div>

    <!-- Available Vaccines -->
    <div class="section-head">
        <h2>Human Rabies Vaccines (Available in the Philippines)</h2>
        <div class="section-line"></div>
    </div>

    <div class="vaccine-grid">

        <div class="vaccine-card">
            <div class="vaccine-card-top">
                <div class="vaccine-icon vaccine-icon--green">
                    <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z"/></svg>
                </div>
                <div>
                    <div class="vaccine-name">Verorab</div>
                    <div class="vaccine-brand">Sanofi Pasteur</div>
                </div>
            </div>
            <p class="vaccine-desc">Purified Vero cell rabies vaccine. Widely used for both pre- and post-exposure prophylaxis. Administered intramuscularly or intradermally.</p>
            <div class="vaccine-tags">
                <span class="vaccine-tag">Inactivated virus</span>
                <span class="vaccine-tag">IM or ID</span>
                <span class="vaccine-tag">WHO-approved</span>
            </div>
            <span class="vaccine-avail vaccine-avail--rhu">
                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                RHU &amp; Hospitals
            </span>
        </div>

        <div class="vaccine-card">
            <div class="vaccine-card-top">
                <div class="vaccine-icon vaccine-icon--navy">
                    <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z"/></svg>
                </div>
                <div>
                    <div class="vaccine-name">Rabipur / RabAvert</div>
                    <div class="vaccine-brand">Novartis / GSK</div>
                </div>
            </div>
            <p class="vaccine-desc">Purified chick embryo cell vaccine (PCECV). Highly effective for post-exposure prophylaxis. Used widely in government animal bite clinics.</p>
            <div class="vaccine-tags">
                <span class="vaccine-tag">PCECV</span>
                <span class="vaccine-tag">Intramuscular</span>
                <span class="vaccine-tag">DOH-approved</span>
            </div>
            <span class="vaccine-avail vaccine-avail--rhu">
                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                Animal Bite Clinics
            </span>
        </div>

        <div class="vaccine-card">
            <div class="vaccine-card-top">
                <div class="vaccine-icon vaccine-icon--orange">
                    <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z"/></svg>
                </div>
                <div>
                    <div class="vaccine-name">Speeda</div>
                    <div class="vaccine-brand">Zhejiang Pukang / Local</div>
                </div>
            </div>
            <p class="vaccine-desc">Human diploid cell rabies vaccine (HDCV). One of the most immunogenic rabies vaccines. Used in some regional hospitals and private clinics.</p>
            <div class="vaccine-tags">
                <span class="vaccine-tag">HDCV</span>
                <span class="vaccine-tag">Intramuscular</span>
                <span class="vaccine-tag">Pre &amp; Post-exposure</span>
            </div>
            <span class="vaccine-avail vaccine-avail--hospital">
                <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                Hospitals &amp; Private Clinics
            </span>
        </div>

        <div class="vaccine-card">
            <div class="vaccine-card-top">
                <div class="vaccine-icon vaccine-icon--green">
                    <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z"/></svg>
                </div>
                <div>
                    <div class="vaccine-name">Abhayrab</div>
                    <div class="vaccine-brand">Human Biologicals Institute</div>
                </div>
            </div>
            <p class="vaccine-desc">Purified chick embryo cell vaccine. Cost-effective option available through DOH's Rabies Prevention and Control Program (RPCP).</p>
            <div class="vaccine-tags">
                <span class="vaccine-tag">PCECV</span>
                <span class="vaccine-tag">DOH Program</span>
                <span class="vaccine-tag">Free in some RHUs</span>
            </div>
            <span class="vaccine-avail vaccine-avail--yes">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Free at DOH Facilities
            </span>
        </div>

        <div class="vaccine-card">
            <div class="vaccine-card-top">
                <div class="vaccine-icon vaccine-icon--navy">
                    <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z"/></svg>
                </div>
                <div>
                    <div class="vaccine-name">Rabies Immunoglobulin (RIG)</div>
                    <div class="vaccine-brand">Human / Equine RIG</div>
                </div>
            </div>
            <p class="vaccine-desc">Passive immunization given alongside the vaccine for Category III exposures (deep bites, wounds near head/neck). Provides immediate protection.</p>
            <div class="vaccine-tags">
                <span class="vaccine-tag">Category III</span>
                <span class="vaccine-tag">Passive immunity</span>
                <span class="vaccine-tag">Given with vaccine</span>
            </div>
            <span class="vaccine-avail vaccine-avail--hospital">
                <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                Hospitals Only
            </span>
        </div>

    </div>

    <!-- What to do after a bite -->
    <div class="section-head">
        <h2>What to Do After an Animal Bite</h2>
        <div class="section-line"></div>
    </div>

    <div class="steps-card">
        <div class="step">
            <div class="step-num">1</div>
            <div class="step-body">
                <strong>Wash the wound immediately</strong>
                <p>Wash thoroughly with soap and running water for at least 15 minutes. This alone significantly reduces the risk of rabies infection.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-num">2</div>
            <div class="step-body">
                <strong>Go to the nearest Animal Bite Center or RHU</strong>
                <p>Do not delay. Bring the patient to a clinic or hospital immediately, even if the wound seems minor.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-num">3</div>
            <div class="step-body">
                <strong>Get assessed for exposure category</strong>
                <p><strong>Category I</strong>: touching/feeding animals, no skin broken — no vaccine needed.<br>
                <strong>Category II</strong>: nibbling, minor scratches — vaccine required.<br>
                <strong>Category III</strong>: deep bites, wounds near head — vaccine + RIG required.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-num">4</div>
            <div class="step-body">
                <strong>Complete the full vaccination schedule</strong>
                <p>Do not stop after one or two doses. Missing doses greatly reduces protection. The standard schedule is Days 0, 3, 7, 14, and 28.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-num">5</div>
            <div class="step-body">
                <strong>Report the animal sighting</strong>
                <p>Use RabieSafe to report the location of the animal to help protect your barangay community.</p>
            </div>
        </div>
    </div>

    <!-- Info grids -->
    <div class="info-grid">
        <div class="info-card">
            <h3><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> Who Needs a Vaccine?</h3>
            <ul>
                <li>Anyone bitten or scratched by a dog, cat, or bat</li>
                <li>People with open wounds licked by a potentially rabid animal</li>
                <li>Veterinarians, animal handlers (pre-exposure)</li>
                <li>Laboratory workers handling rabies virus</li>
                <li>Travelers to high-risk areas</li>
            </ul>
        </div>
        <div class="info-card">
            <h3><svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg> Where to Get Vaccinated</h3>
            <ul>
                <li>Government Animal Bite Treatment Centers (ABTC)</li>
                <li>Rural Health Units (RHU) with RPCP</li>
                <li>Provincial &amp; District Hospitals</li>
                <li>DOH-accredited private hospitals</li>
                <li>Some barangay health centers</li>
            </ul>
        </div>
        <div class="info-card">
            <h3><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Vaccination Schedule (PEP)</h3>
            <ul>
                <li><strong>Day 0</strong> — First dose (day of bite)</li>
                <li><strong>Day 3</strong> — Second dose</li>
                <li><strong>Day 7</strong> — Third dose</li>
                <li><strong>Day 14</strong> — Fourth dose</li>
                <li><strong>Day 28</strong> — Fifth dose (final)</li>
            </ul>
        </div>
        <div class="info-card">
            <h3><svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg> Warning Signs in Animals</h3>
            <ul>
                <li>Unprovoked aggression or biting</li>
                <li>Foaming at the mouth</li>
                <li>Staggering or loss of balance</li>
                <li>Paralysis of hind legs</li>
                <li>Wandering aimlessly during daylight</li>
            </ul>
        </div>
    </div>

    <!-- Hotline -->
    <div class="hotline-card">
        <div class="hotline-icon">
            <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2.82h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 10.1a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </div>
        <div>
            <div class="hotline-num">📞 1555</div>
            <div class="hotline-label">DOH Hotline — Available 24/7</div>
            <div class="hotline-sub">For animal bite emergencies and rabies inquiries in the Philippines</div>
        </div>
    </div>

</div>

<footer>
    <span>© 2026 RabieSafe — Protecting Our Community</span>
    <span>Source: DOH Philippines, WHO</span>
</footer>

<!-- Mobile bottom nav -->
<?php if ($username): ?>
<nav class="mobile-nav-bottom">
    <div class="mobile-nav-bottom-inner">
        <a href="feed.php?username=<?php echo $username ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Feed
        </a>
        <a href="explore.php?curr=<?php echo $username ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
            Explore
        </a>
        <a href="post.php?username=<?php echo $username ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Report
        </a>
        <a href="vaccines.php?username=<?php echo $username ?>" class="mob-nav-btn active">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            Vaccines
        </a>
        <a href="profile.php?curr_us=<?php echo $username ?>&profile_for=<?php echo $username ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Profile
        </a>
    </div>
</nav>
<?php endif; ?>
</body>
</html>