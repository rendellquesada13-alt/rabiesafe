<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Sighting | RabieSafe</title>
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
            --danger-bg:  rgba(229,62,62,0.07);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--off-white);
            color: var(--navy);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* NAVBAR */
        .nav {
            position: sticky; top: 0; z-index: 100;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 12px rgba(26,46,90,0.06);
            height: 60px;
            display: flex; align-items: center;
            padding: 0 24px; gap: 16px;
        }
        .nav__logo { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
        .nav__logo-shield { width: 32px; height: 32px; }
        .nav__logo-text { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 18px; color: var(--navy); letter-spacing: -0.3px; }
        .nav__logo-text span { color: var(--green); }
        .nav__back {
            margin-left: auto;
            display: flex; align-items: center; gap: 6px;
            text-decoration: none; font-size: 13px; font-weight: 500; color: var(--muted);
            padding: 7px 14px; border-radius: 100px;
            border: 1.5px solid var(--border);
            transition: color 0.2s, border-color 0.2s;
        }
        .nav__back:hover { color: var(--navy); border-color: var(--navy); }
        .nav__back svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* PAGE */
        .page { flex: 1; display: flex; align-items: flex-start; justify-content: center; padding: 40px 16px 60px; }

        .card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-lg);
            width: 100%; max-width: 860px;
            overflow: hidden;
            animation: fadeUp 0.5s ease both;
        }

        /* Card Header */
        .card-header {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-mid) 100%);
            padding: 28px 32px; position: relative; overflow: hidden;
        }
        .card-header::before {
            content: ''; position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px; border-radius: 50%;
            background: radial-gradient(circle, rgba(106,191,58,0.15) 0%, transparent 70%);
        }
        .card-header-top { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; }
        .alert-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(229,62,62,0.2); border: 1px solid rgba(229,62,62,0.3);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .alert-icon svg { width: 18px; height: 18px; stroke: #fc8181; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .card-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800; color: var(--white); letter-spacing: -0.5px; }
        .card-subtitle { font-size: 13px; color: rgba(255,255,255,0.5); font-weight: 300; margin-left: 48px; }

        /* Card Body: two columns */
        .card-body { display: grid; grid-template-columns: 1fr 1fr; }

        /* LEFT: Images */
        .upload-panel { padding: 28px; border-right: 1px solid var(--border); }
        .panel-label { font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); margin-bottom: 14px; }

        /* Main drop zone */
        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: 14px;
            aspect-ratio: 1;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            cursor: pointer; transition: border-color 0.2s, background 0.2s;
            background: var(--off-white);
            position: relative; overflow: hidden;
        }
        .upload-zone:hover, .upload-zone.drag-over { border-color: var(--navy); background: #eef1f8; }
        .upload-zone.drag-over { border-color: var(--green); background: rgba(106,191,58,0.05); }

        .upload-placeholder { display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 24px; pointer-events: none; }
        .upload-placeholder-icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: var(--white); border: 1.5px solid var(--border);
            display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow);
        }
        .upload-placeholder-icon svg { width: 24px; height: 24px; stroke: var(--muted); fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
        .upload-placeholder-text { text-align: center; }
        .upload-placeholder-text strong { display: block; font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: var(--navy-dark); margin-bottom: 4px; }
        .upload-placeholder-text span { font-size: 12px; color: var(--muted); }

        /* Thumbnail strip */
        .thumb-strip { display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap; }
        .thumb-wrap {
            position: relative; width: 60px; height: 60px;
            border-radius: 8px; overflow: hidden;
            border: 2px solid var(--border);
            cursor: pointer;
        }
        .thumb-wrap.active { border-color: var(--navy); }
        .thumb-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .thumb-remove {
            position: absolute; top: 2px; right: 2px;
            width: 16px; height: 16px; border-radius: 50%;
            background: rgba(17,30,61,0.75);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; border: none;
        }
        .thumb-remove svg { width: 9px; height: 9px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; }
        .thumb-add {
            width: 60px; height: 60px; border-radius: 8px;
            border: 2px dashed var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; background: var(--off-white);
            transition: border-color 0.2s, background 0.2s;
        }
        .thumb-add:hover { border-color: var(--navy); background: #eef1f8; }
        .thumb-add svg { width: 18px; height: 18px; stroke: var(--muted); fill: none; stroke-width: 2; stroke-linecap: round; }

        /* Main preview inside upload zone */
        #main-preview {
            display: none; width: 100%; height: 100%;
            object-fit: cover; position: absolute; inset: 0;
        }
        .preview-change-hint {
            display: none; position: absolute; inset: 0;
            background: rgba(17,30,61,0.4);
            align-items: center; justify-content: center;
            pointer-events: none;
        }
        .upload-zone:hover .preview-change-hint.show { display: flex; }
        .preview-change-hint span {
            font-family: 'Syne', sans-serif; font-size: 12px; font-weight: 700; color: white;
            background: rgba(0,0,0,0.35); padding: 5px 12px; border-radius: 100px;
        }
        .photo-counter {
            position: absolute; bottom: 8px; right: 8px;
            background: rgba(17,30,61,0.7); color: white;
            font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 700;
            padding: 3px 9px; border-radius: 100px;
            display: none;
        }

        /* RIGHT: Form details */
        .details-panel { padding: 28px; display: flex; flex-direction: column; gap: 16px; }

        .user-row {
            display: flex; align-items: center; gap: 10px;
            padding-bottom: 16px; border-bottom: 1px solid var(--border);
        }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border); }
        .user-name { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: var(--navy-dark); }
        .user-role { font-size: 11px; color: var(--green-dark); font-weight: 600; }

        .input-group { display: flex; flex-direction: column; gap: 7px; }
        .input-label { font-size: 11px; font-weight: 600; letter-spacing: 0.6px; text-transform: uppercase; color: var(--navy); }
        .input-label .req { color: var(--danger); margin-left: 2px; }

        .input-wrapper { position: relative; }
        .input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; stroke: var(--muted); transition: stroke 0.2s; pointer-events: none; }
        .input-wrapper:focus-within .input-icon { stroke: var(--navy); }

        input[type="text"], textarea {
            width: 100%; font-family: 'DM Sans', sans-serif; font-size: 14px;
            color: var(--navy-dark); background: var(--off-white);
            border: 1.5px solid var(--border); border-radius: 10px;
            outline: none; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        input[type="text"] { padding: 11px 14px 11px 40px; }
        textarea { padding: 12px 14px; resize: none; min-height: 90px; line-height: 1.55; }
        input[type="text"]:focus, textarea:focus {
            border-color: var(--navy); background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,46,90,0.07);
        }
        input::placeholder, textarea::placeholder { color: #aab5cc; font-weight: 300; }

        .char-counter { font-size: 11px; color: var(--muted); text-align: right; margin-top: -4px; }
        .char-counter.warn { color: var(--danger); }

        /* ── SYMPTOMS ── */
        .symptoms-box {
            border: 1.5px solid var(--border);
            border-radius: 10px; background: var(--off-white);
            overflow: hidden;
        }
        .symptoms-search-wrap { position: relative; border-bottom: 1px solid var(--border); }
        .symptoms-search-wrap svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; stroke: var(--muted); fill: none; stroke-width: 2; stroke-linecap: round; pointer-events: none; }
        #symptom-search {
            width: 100%; padding: 10px 12px 10px 36px;
            background: transparent; border: none; outline: none;
            font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--navy);
        }
        #symptom-search::placeholder { color: #aab5cc; }

        .symptoms-list {
            max-height: 160px; overflow-y: auto;
            padding: 8px;
            display: flex; flex-direction: column; gap: 3px;
        }
        .symptoms-list::-webkit-scrollbar { width: 4px; }
        .symptoms-list::-webkit-scrollbar-track { background: transparent; }
        .symptoms-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

        .symptom-item {
            display: flex; align-items: center; gap: 9px;
            padding: 7px 10px; border-radius: 8px;
            cursor: pointer; transition: background 0.15s;
            user-select: none;
        }
        .symptom-item:hover { background: rgba(26,46,90,0.06); }
        .symptom-item.checked { background: rgba(26,46,90,0.04); }
        .symptom-item input[type="checkbox"] { display: none; }
        .symptom-check {
            width: 17px; height: 17px; border-radius: 5px;
            border: 1.5px solid var(--border); background: var(--white);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: background 0.15s, border-color 0.15s;
        }
        .symptom-check svg { width: 10px; height: 10px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; display: none; }
        .symptom-item.checked .symptom-check { background: var(--navy); border-color: var(--navy); }
        .symptom-item.checked .symptom-check svg { display: block; }
        .symptom-label { font-size: 13px; color: var(--navy); }
        .symptom-item.hidden { display: none; }

        /* Selected tags */
        .selected-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; min-height: 0; }
        .sym-tag {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(229,62,62,0.08); border: 1px solid rgba(229,62,62,0.2);
            border-radius: 100px; padding: 3px 10px 3px 10px;
            font-size: 12px; color: #c53030; font-weight: 500;
            animation: tagIn 0.2s ease both;
        }
        .sym-tag button {
            background: none; border: none; cursor: pointer;
            color: #c53030; font-size: 14px; line-height: 1;
            padding: 0; margin-left: 2px; opacity: 0.7;
        }
        .sym-tag button:hover { opacity: 1; }

        @keyframes tagIn { from { opacity: 0; transform: scale(0.85); } to { opacity: 1; transform: scale(1); } }

        /* Warning tip */
        .warning-tip {
            display: flex; gap: 10px; align-items: flex-start;
            background: var(--danger-bg); border: 1px solid rgba(229,62,62,0.18);
            border-radius: 10px; padding: 12px 14px;
        }
        .warning-tip svg { width: 16px; height: 16px; stroke: var(--danger); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 1px; }
        .warning-tip p { font-size: 12px; color: #c53030; line-height: 1.5; }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid));
            color: var(--white); border: none; border-radius: 10px;
            font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: transform 0.15s, box-shadow 0.2s;
            position: relative; overflow: hidden; margin-top: auto;
        }
        .btn-submit svg { width: 16px; height: 16px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .btn-submit::before { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 2.5px; background: var(--green); transform: scaleX(0); transition: transform 0.3s; }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(26,46,90,0.28); }
        .btn-submit:hover::before { transform: scaleX(1); }
        .btn-submit:active { transform: translateY(0); }

        footer {
            background: var(--white); border-top: 1px solid var(--border);
            padding: 14px 64px; display: flex; justify-content: space-between; align-items: center;
        }
        .footer-links { display: flex; gap: 20px; list-style: none; flex-wrap: wrap; }
        .footer-links a { font-size: 11px; color: var(--muted); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--navy); }
        .footer-copy { font-size: 11px; color: var(--muted); }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 700px) {
            .card-body { grid-template-columns: 1fr; }
            .upload-panel { border-right: none; border-bottom: 1px solid var(--border); }
            footer { padding: 14px 20px; }
        }
    </style>
</head>
<body>

<?php
    include_once 'connect.php';
    $username = isset($_GET['username']) ? mysqli_real_escape_string($conn, $_GET['username']) : '';
    if (empty($username)) { die("Error: User not specified."); }
?>

<nav class="nav">
    <a href="feed.php?username=<?php echo $username ?>" class="nav__logo">
        <svg class="nav__logo-shield" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#psg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs>
                <linearGradient id="psg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/>
                </linearGradient>
            </defs>
        </svg>
        <span class="nav__logo-text">Rabie<span>Safe.</span></span>
    </a>
    <a href="feed.php?username=<?php echo $username ?>" class="nav__back">
        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Feed
    </a>
</nav>

<div class="page">
<div class="card">

    <!-- Header -->
    <div class="card-header">
        <div class="card-header-top">
            <div class="alert-icon">
                <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <h1 class="card-title">Report a Rabid Dog Sighting</h1>
        </div>
        <p class="card-subtitle">Help protect your barangay — upload photos and describe what you saw.</p>
    </div>

    <!-- Body -->
    <div class="card-body">

        <!-- LEFT: Multi-image upload -->
        <div class="upload-panel">
            <div class="panel-label">Photo Evidence <span style="color:var(--muted);font-weight:400;text-transform:none;letter-spacing:0;">(up to 5 photos)</span></div>

            <div class="upload-zone" id="upload-zone">
                <img id="main-preview" alt="Preview">
                <div class="preview-change-hint" id="preview-hint"><span>Click to change</span></div>
                <div class="upload-placeholder" id="upload-placeholder">
                    <div class="upload-placeholder-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    </div>
                    <div class="upload-placeholder-text">
                        <strong>Upload photos</strong>
                        <span>Drag & drop or click to browse<br>JPG, PNG — up to 5 images</span>
                    </div>
                </div>
                <div class="photo-counter" id="photo-counter">1 / 1</div>
            </div>

            <!-- Thumbnail strip -->
            <div class="thumb-strip" id="thumb-strip">
                <div class="thumb-add" id="thumb-add-btn" title="Add more photos">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </div>
            </div>
        </div>

        <!-- RIGHT: Form -->
        <div class="details-panel">

            <div class="user-row">
                <img class="user-avatar"
                    src="get_image.php?type=avatar&username=<?php echo urlencode($username) ?>"
                    onerror="this.src='images/avatar.svg'"
                    alt="<?php echo htmlspecialchars($username) ?>">
                <div>
                    <div class="user-name"><?php echo htmlspecialchars($username) ?></div>
                    <div class="user-role">Community Reporter</div>
                </div>
            </div>

            <form action="post_query.php" method="POST" enctype="multipart/form-data" id="post-form">
                <input type="hidden" name="username" value="<?php echo htmlspecialchars($username) ?>">

                <!-- Hidden file input (multiple) -->
                <input type="file" name="images[]" id="file-input" accept="image/*" multiple style="display:none" onchange="handleFiles(this.files)">

                <!-- Location -->
                <div class="input-group" style="margin-bottom:14px;">
                    <label class="input-label" for="location">Location <span class="req">*</span></label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                        <input type="text" id="location" name="location" placeholder="e.g. San Antonio, Brgy. 5" required>
                    </div>
                </div>

                <!-- Description -->
                <div class="input-group" style="margin-bottom:14px;">
                    <label class="input-label" for="description">Description <span class="req">*</span></label>
                    <textarea id="description" name="description" maxlength="255"
                        placeholder="Describe the dog — color, size, behavior, exact spot you saw it…"
                        required oninput="updateCounter(this)"></textarea>
                    <div class="char-counter" id="char-counter">0 / 255</div>
                </div>

                <!-- Symptoms -->
                <div class="input-group" style="margin-bottom:14px;">
                    <label class="input-label">Observed Symptoms</label>
                    <div class="symptoms-box">
                        <div class="symptoms-search-wrap">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" id="symptom-search" placeholder="Search symptoms…" oninput="filterSymptoms(this.value)" autocomplete="off">
                        </div>
                        <div class="symptoms-list" id="symptoms-list">
                            <?php
                            $symptoms = [
                                "Aggressive behavior / unprovoked biting",
                                "Excessive drooling / foaming at mouth",
                                "Staggering or loss of balance",
                                "Paralysis of hind legs",
                                "Disorientation / confusion",
                                "Self-mutilation (biting own limbs)",
                                "Wandering aimlessly",
                                "Unusual vocalization / howling",
                                "Hypersensitivity to light",
                                "Hypersensitivity to sound",
                                "Difficulty swallowing",
                                "Dropped jaw",
                                "Glazed or bloodshot eyes",
                                "Hiding in dark places",
                                "Eating unusual objects (sticks, stones)",
                                "No fear of humans",
                                "Chasing without provocation",
                                "Muscle tremors or convulsions",
                                "Excessive scratching",
                                "Sudden change in behavior",
                            ];
                            foreach ($symptoms as $i => $s):
                            ?>
                            <div class="symptom-item" data-value="<?php echo htmlspecialchars($s) ?>">
                                <span class="symptom-check">
                                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span class="symptom-label"><?php echo htmlspecialchars($s) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Selected symptom tags -->
                    <div class="selected-tags" id="selected-tags"></div>
                    <!-- Hidden field to store symptoms as comma-separated string -->
                    <input type="hidden" name="symptoms_text" id="symptoms-hidden">
                </div>

                <!-- Warning -->
                <div class="warning-tip" style="margin-bottom:14px;">
                    <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <p><strong>Reminder:</strong> Only report confirmed or strongly suspected rabid dogs. False reports cause unnecessary panic in the community.</p>
                </div>

                <button type="submit" class="btn-submit">
                    <svg viewBox="0 0 24 24"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg>
                    Submit Report
                </button>
            </form>
        </div>
    </div><!-- /card-body -->
</div><!-- /card -->
</div><!-- /page -->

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
const MAX_PHOTOS = 5;
let allFiles = [];   // DataTransfer-managed file list
let activeIdx = 0;

const zone        = document.getElementById('upload-zone');
const fileInput   = document.getElementById('file-input');
const placeholder = document.getElementById('upload-placeholder');
const mainPreview = document.getElementById('main-preview');
const previewHint = document.getElementById('preview-hint');
const thumbStrip  = document.getElementById('thumb-strip');
const thumbAddBtn = document.getElementById('thumb-add-btn');
const counter     = document.getElementById('photo-counter');

// Click on zone or add-btn triggers file picker
zone.addEventListener('click', () => fileInput.click());
thumbAddBtn.addEventListener('click', (e) => { e.stopPropagation(); fileInput.click(); });

// Drag & drop
zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('drag-over'); });
zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('drag-over');
    handleFiles(e.dataTransfer.files);
});

function handleFiles(newFiles) {
    for (let f of newFiles) {
        if (allFiles.length >= MAX_PHOTOS) break;
        if (!f.type.startsWith('image/')) continue;
        allFiles.push(f);
    }
    renderThumbs();
    if (allFiles.length > 0) showMain(activeIdx < allFiles.length ? activeIdx : 0);

    // Sync to file input via DataTransfer
    const dt = new DataTransfer();
    allFiles.forEach(f => dt.items.add(f));
    fileInput.files = dt.files;
}

function renderThumbs() {
    // Clear all thumbs (keep add btn)
    document.querySelectorAll('.thumb-wrap').forEach(t => t.remove());

    allFiles.forEach((file, idx) => {
        const url = URL.createObjectURL(file);
        const wrap = document.createElement('div');
        wrap.className = 'thumb-wrap' + (idx === activeIdx ? ' active' : '');
        wrap.innerHTML = `<img src="${url}" alt="photo ${idx+1}">
            <button class="thumb-remove" type="button" data-idx="${idx}">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>`;
        wrap.addEventListener('click', (e) => {
            if (!e.target.closest('.thumb-remove')) showMain(idx);
        });
        wrap.querySelector('.thumb-remove').addEventListener('click', (e) => {
            e.stopPropagation(); removePhoto(idx);
        });
        thumbStrip.insertBefore(wrap, thumbAddBtn);
    });

    // Hide add btn if max reached
    thumbAddBtn.style.display = allFiles.length >= MAX_PHOTOS ? 'none' : 'flex';
    counter.style.display = allFiles.length > 1 ? 'block' : 'none';
}

function showMain(idx) {
    if (allFiles.length === 0) {
        mainPreview.style.display = 'none';
        previewHint.classList.remove('show');
        placeholder.style.display = 'flex';
        counter.style.display = 'none';
        return;
    }
    activeIdx = idx;
    const url = URL.createObjectURL(allFiles[idx]);
    mainPreview.src = url;
    mainPreview.style.display = 'block';
    placeholder.style.display = 'none';
    previewHint.classList.add('show');
    counter.textContent = (idx + 1) + ' / ' + allFiles.length;
    counter.style.display = allFiles.length > 1 ? 'block' : 'none';

    document.querySelectorAll('.thumb-wrap').forEach((t, i) => {
        t.classList.toggle('active', i === idx);
    });
}

function removePhoto(idx) {
    allFiles.splice(idx, 1);
    if (activeIdx >= allFiles.length) activeIdx = Math.max(0, allFiles.length - 1);
    const dt = new DataTransfer();
    allFiles.forEach(f => dt.items.add(f));
    fileInput.files = dt.files;
    renderThumbs();
    showMain(activeIdx);
}

// ── SYMPTOMS ──
// Use event delegation on the list container instead of inline onclick
document.getElementById('symptoms-list').addEventListener('click', function(e) {
    const item = e.target.closest('.symptom-item');
    if (!item) return;
    item.classList.toggle('checked');
    updateTags();
});

function updateTags() {
    const container = document.getElementById('selected-tags');
    const hidden    = document.getElementById('symptoms-hidden');
    const checked   = [...document.querySelectorAll('.symptom-item.checked')];
    const values    = checked.map(el => el.dataset.value);

    container.innerHTML = '';
    values.forEach(v => {
        const tag = document.createElement('div');
        tag.className = 'sym-tag';
        tag.innerHTML = `${v} <button type="button" data-val="${v.replace(/"/g,'&quot;')}">×</button>`;
        container.appendChild(tag);
    });

    // Handle remove via delegation on tags container
    hidden.value = values.join(', ');
}

document.getElementById('selected-tags').addEventListener('click', function(e) {
    const btn = e.target.closest('button');
    if (!btn) return;
    const val = btn.dataset.val;
    const item = [...document.querySelectorAll('.symptom-item')]
        .find(el => el.dataset.value === val);
    if (item) item.classList.remove('checked');
    updateTags();
});

function filterSymptoms(query) {
    const q = query.toLowerCase();
    document.querySelectorAll('.symptom-item').forEach(el => {
        el.classList.toggle('hidden', !el.dataset.value.toLowerCase().includes(q));
    });
}

function updateCounter(el) {
    const c = document.getElementById('char-counter');
    c.textContent = el.value.length + ' / 255';
    c.classList.toggle('warn', el.value.length >= 230);
}
</script>
</body>
</html>