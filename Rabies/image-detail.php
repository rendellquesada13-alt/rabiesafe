<?php
    $post_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 1;
    $curr_us = isset($_GET['curr_us']) ? $_GET['curr_us'] : 'guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Detail | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #1a2e5a;
            --navy-dark:  #111e3d;
            --navy-mid:   #1e3568;
            --green:      #6abf3a;
            --green-dark: #4ea028;
            --white:      #ffffff;
            --off-white:  #f4f7fc;
            --muted:      #6b7fa8;
            --border:     rgba(26, 46, 90, 0.12);
            --shadow-lg:  0 8px 32px rgba(26,46,90,0.12);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--off-white);
            color: var(--navy);
            display: flex; flex-direction: column;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .nav {
            position: sticky; top: 0; z-index: 100;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 12px rgba(26,46,90,0.06);
            height: 60px;
            display: flex; align-items: center;
            padding: 0 24px; gap: 16px;
        }
        .nav__logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav__logo-shield { width: 32px; height: 32px; }
        .nav__logo-text { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 18px; color: var(--navy); letter-spacing: -0.3px; }
        .nav__logo-text span { color: var(--green); }
        .nav__icons { display: flex; align-items: center; gap: 4px; margin-left: auto; }
        .nav__icon-btn {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }
        .nav__icon-btn:hover { background: var(--off-white); color: var(--navy); }
        .nav__icon-btn svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        /* ── MAIN ── */
        .image-detail {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 36px 16px 60px;
        }

        /* ── POST CARD ── */
        .post-card {
            display: flex;
            background: var(--white);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            width: 100%;
            max-width: 980px;
            border: 1px solid var(--border);
        }

        /* ── IMAGE COLUMN ── */
        .post-image-col {
            flex: 1;
            background: var(--navy-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 520px;
        }

        /* KEY FIX: contain shows the entire image without any cropping or black gaps */
        .post-image-col img {
            width: 100%;
            max-height: 680px;
            object-fit: contain;
            object-position: center;
            display: block;
        }

        /* ── INFO COLUMN ── */
        .post-info-col {
            flex: 0 0 340px;
            display: flex;
            flex-direction: column;
            background: var(--white);
            border-left: 1px solid var(--border);
        }

        /* Header */
        .photo__header {
            display: flex; align-items: center;
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .avatar-ring {
            width: 44px; height: 44px; border-radius: 50%;
            padding: 2px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--navy), var(--green));
        }
        .avatar-inner {
            width: 100%; height: 100%; border-radius: 50%;
            border: 2px solid var(--white);
            overflow: hidden; background: var(--off-white);
        }
        .avatar-inner img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .header-username {
            font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: 14px; color: var(--navy-dark);
            text-decoration: none;
            display: flex; align-items: center; gap: 5px;
        }
        .header-username:hover { color: var(--green-dark); }

        .verified-badge {
            width: 15px; height: 15px; border-radius: 50%;
            background: var(--navy);
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .verified-badge svg { width: 7px; height: 7px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

        /* Caption */
        .photo__caption {
            padding: 12px 18px;
            font-size: 13px; color: var(--navy); line-height: 1.6;
            border-bottom: 1px solid var(--border);
        }
        .photo__caption strong { font-family: 'Syne', sans-serif; font-weight: 700; margin-right: 5px; }

        /* Comments */
        .photo__info {
            flex: 1;
            padding: 14px 18px;
            overflow-y: auto;
            max-height: 380px;
        }
        .photo__comments { list-style: none; }
        .photo__comment {
            margin-bottom: 10px;
            font-size: 13px; line-height: 1.5; color: var(--navy);
            padding: 5px 8px; border-radius: 8px;
        }
        .photo__comment.new-comment {
            background: rgba(106,191,58,0.08);
            animation: fadeUp 0.3s ease both;
        }
        .photo__comment-author {
            font-family: 'Syne', sans-serif;
            font-weight: 700; color: var(--navy-dark); margin-right: 4px;
        }

        /* Stats */
        .photo__stats {
            padding: 11px 18px;
            border-top: 1px solid var(--border);
            display: flex; align-items: center; gap: 10px;
        }
        .photo__likes {
            font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: 13px; color: var(--navy-dark);
        }
        .photo__time-ago {
            font-size: 11px; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-left: auto;
        }

        /* Add Comment */
        .photo__add-comment-container {
            padding: 12px 18px;
            border-top: 1px solid var(--border);
        }
        .comment-form { display: flex; align-items: center; gap: 10px; }
        .comment-input {
            flex: 1;
            border: 1.5px solid var(--border);
            border-radius: 100px;
            padding: 9px 16px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px; color: var(--navy);
            background: var(--off-white);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .comment-input:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,46,90,0.07);
        }
        .comment-input::placeholder { color: var(--muted); }

        .comment-submit-btn {
            background: var(--green); color: var(--white); border: none;
            width: 36px; height: 36px; border-radius: 50%;
            cursor: pointer; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s, transform 0.1s;
        }
        .comment-submit-btn:hover { background: var(--green-dark); transform: scale(1.05); }
        .comment-submit-btn svg { width: 15px; height: 15px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* ── ACTION TAKEN BADGE ── */
        .action-badge {
            display: inline-flex; align-items: center; gap: 6px;
            border-radius: 8px; padding: 6px 12px;
            font-size: 12px; font-weight: 700; letter-spacing: 0.3px;
            margin: 0 18px 10px;
        }
        .action-badge svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
        .action-badge--treated { background: rgba(106,191,58,0.1); border: 1px solid rgba(106,191,58,0.25); color: #2d7a0a; }
        .action-badge--dead    { background: rgba(107,127,168,0.1); border: 1px solid rgba(107,127,168,0.25); color: var(--muted); }

        /* ── MOBILE BOTTOM NAV ── */
        .mobile-nav-bottom {
            display: none;
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 200;
            background: var(--white); border-top: 1px solid var(--border);
            padding: 8px 0 env(safe-area-inset-bottom, 8px);
            box-shadow: 0 -4px 16px rgba(26,46,90,0.08);
        }
        .mobile-nav-bottom-inner { display: flex; justify-content: space-around; align-items: center; }
        .mob-nav-btn {
            display: flex; flex-direction: column; align-items: center; gap: 3px;
            text-decoration: none; color: var(--muted); font-size: 10px; font-weight: 600;
            padding: 6px 12px; border-radius: 10px; transition: color 0.2s;
            font-family: 'Syne', sans-serif; letter-spacing: 0.3px;
        }
        .mob-nav-btn svg { width: 22px; height: 22px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .mob-nav-btn.active, .mob-nav-btn:hover { color: var(--navy); }

        /* Footer */
        footer {
            background: var(--white); border-top: 1px solid var(--border);
            padding: 14px 64px; display: flex; justify-content: space-between; align-items: center;
        }
        .footer-links { display: flex; gap: 20px; list-style: none; }
        .footer-links a { font-size: 11px; color: var(--muted); text-decoration: none; }
        .footer-links a:hover { color: var(--navy); }
        .footer-copy { font-size: 11px; color: var(--muted); }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 800px) {
            .post-card { flex-direction: column; }
            .post-image-col { min-height: 260px; }
            .post-info-col { flex: none; border-left: none; border-top: 1px solid var(--border); }
            footer { padding: 14px 20px; display: none; }
            .image-detail { padding: 16px 10px 80px; }
            .mobile-nav-bottom { display: block; }
        }
    </style>
</head>
<body>

<nav class="nav">
    <a href="feed.php?username=<?php echo htmlspecialchars($curr_us) ?>" class="nav__logo">
        <svg class="nav__logo-shield" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#detsg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs>
                <linearGradient id="detsg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/>
                </linearGradient>
            </defs>
        </svg>
        <span class="nav__logo-text">Rabie<span>Safe.</span></span>
    </a>
    <div class="nav__icons">
        <a href="explore.php?curr=<?php echo $curr_us ?>" class="nav__icon-btn" title="Explore">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
        </a>
        <a href="post.php?username=<?php echo $curr_us ?>" class="nav__icon-btn" title="New Report">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </a>
        <a href="profile.php?curr_us=<?php echo $curr_us ?>&profile_for=<?php echo $curr_us ?>" class="nav__icon-btn" title="My Profile">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
    </div>
</nav>

<main class="image-detail">
<?php
    include_once 'connect.php';

    $result = mysqli_query($conn, "SELECT username, photo, likes, description, location, symptoms_text,
                                    datediff(now(), time_stamp) AS created_at
                                    FROM posts WHERE post_id = $post_id");

    // Check if action_taken column exists
    $has_action_col = false;
    $ac = mysqli_query($conn, "SHOW COLUMNS FROM `posts` LIKE 'action_taken'");
    if ($ac && mysqli_num_rows($ac) > 0) $has_action_col = true;
    $action_taken = 'none';
    if ($has_action_col) {
        $ar = mysqli_query($conn, "SELECT action_taken FROM posts WHERE post_id = $post_id LIMIT 1");
        if ($ar) { $arow = mysqli_fetch_row($ar); $action_taken = $arow[0] ?? 'none'; }
    }

    if ($result && mysqli_num_rows($result) > 0):
        $row         = mysqli_fetch_array($result);
        $username    = $row['username'];
        $photo       = $row['photo'];
        $likes       = intval($row['likes']);
        $description = $row['description'] ?? '';
        $location    = $row['location'] ?? '';
        $symptoms_text = $row['symptoms_text'] ?? '';
        $created_at  = intval($row['created_at']);

        // Avatar
        $result2 = mysqli_query($conn, "SELECT profile_picture FROM users WHERE username = '$username'");
        $row2    = mysqli_fetch_array($result2);
        $profile_picture = $row2['profile_picture'];

        // Auto-detect MIME so PNG/WEBP/JPG all work
        $img_src = 'images/placeholder.jpg';
        if (!empty($photo)) {
            $finfo  = new finfo(FILEINFO_MIME_TYPE);
            $mime   = $finfo->buffer($photo);
            if (!$mime || strpos($mime, 'image/') !== 0) $mime = 'image/jpeg';
            $img_src = 'data:' . $mime . ';base64,' . base64_encode($photo);
        }

        $avatar_src = 'images/avatar.svg';
        if (!empty($profile_picture)) {
            $finfo2     = new finfo(FILEINFO_MIME_TYPE);
            $mime2      = $finfo2->buffer($profile_picture);
            if (!$mime2 || strpos($mime2, 'image/') !== 0) $mime2 = 'image/jpeg';
            $avatar_src = 'data:' . $mime2 . ';base64,' . base64_encode($profile_picture);
        }
?>

    <div class="post-card">

        <!-- Full image, no cropping -->
        <div class="post-image-col">
            <img src="<?php echo $img_src ?>"
                 alt="Post Image"
                 onerror="this.src='images/placeholder.jpg'">
        </div>

        <div class="post-info-col">

            <!-- Author header -->
            <div class="photo__header">
                <div class="avatar-ring">
                    <div class="avatar-inner">
                        <img src="<?php echo $avatar_src ?>"
                             onerror="this.src='images/avatar.svg'"
                             alt="<?php echo htmlspecialchars($username) ?>">
                    </div>
                </div>
                <a href="profile.php?curr_us=<?php echo $curr_us ?>&profile_for=<?php echo htmlspecialchars($username) ?>" class="header-username">
                    <?php echo htmlspecialchars($username) ?>
                    <span class="verified-badge">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
            </div>

            <!-- Caption/description -->
            <?php if (!empty($description)): ?>
            <div class="photo__caption">
                <strong><?php echo htmlspecialchars($username) ?></strong><?php echo htmlspecialchars($description) ?>
            </div>
            <?php endif; ?>

            <!-- Action Taken badge -->
            <?php if ($action_taken === 'treated'): ?>
            <div class="action-badge action-badge--treated">
                <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                Animal Being Treated
            </div>
            <?php elseif ($action_taken === 'dead'): ?>
            <div class="action-badge action-badge--dead">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                Animal Deceased
            </div>
            <?php endif; ?>

            <!-- Location + symptoms -->
            <?php if (!empty($location)): ?>
            <div style="padding:0 18px 8px;display:flex;align-items:center;gap:5px;">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6b7fa8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span style="font-size:12px;color:var(--muted);"><?php echo htmlspecialchars($location) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($symptoms_text)): ?>
            <div style="padding:0 18px 10px;display:flex;flex-wrap:wrap;gap:5px;">
                <?php foreach (explode(', ', $symptoms_text) as $sym): if (empty(trim($sym))) continue; ?>
                <span style="display:inline-flex;align-items:center;background:rgba(229,62,62,0.07);border:1px solid rgba(229,62,62,0.18);border-radius:100px;padding:3px 9px;font-size:11px;color:#c53030;font-weight:500;"><?php echo htmlspecialchars(trim($sym)) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- All comments -->
            <div class="photo__info">
                <ul class="photo__comments" id="comment-list">
                    <?php
                        $result3 = mysqli_query($conn, "SELECT commentername, comment_text FROM comments WHERE post_id = $post_id ORDER BY time_stamp ASC");
                        while ($row3 = mysqli_fetch_array($result3)):
                    ?>
                        <li class="photo__comment">
                            <span class="photo__comment-author"><?php echo htmlspecialchars($row3['commentername']) ?></span>
                            <?php echo htmlspecialchars($row3['comment_text']) ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>

            <!-- Stats row (likes + date — no like button per request) -->
            <div class="photo__stats">
                <span class="photo__likes"><?php echo $likes ?> likes</span>
                <span class="photo__time-ago"><?php echo $created_at === 0 ? 'Today' : $created_at . ' days ago' ?></span>
            </div>

            <!-- AJAX comment box — no page redirect -->
            <div class="photo__add-comment-container">
                <div class="comment-form">
                    <input
                        type="text"
                        class="comment-input"
                        id="comment-input"
                        placeholder="Add a comment…"
                        maxlength="300"
                        onkeydown="if(event.key==='Enter'){event.preventDefault();submitComment()}"
                    >
                    <button type="button" class="comment-submit-btn" onclick="submitComment()">
                        <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

<?php else: ?>
    <p style="color:var(--muted);text-align:center;margin-top:60px;">Post not found.</p>
<?php endif; ?>
</main>

<footer>
    <ul class="footer-links">
        <li><a href="#">About</a></li>
        <li><a href="#">Support</a></li>
        <li><a href="#">Privacy</a></li>
        <li><a href="#">Terms</a></li>
    </ul>
    <span class="footer-copy">© 2026 RabieSafe</span>
</footer>

<!-- Mobile bottom nav -->
<nav class="mobile-nav-bottom">
    <div class="mobile-nav-bottom-inner">
        <a href="feed.php?username=<?php echo $curr_us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Feed
        </a>
        <a href="explore.php?curr=<?php echo $curr_us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
            Explore
        </a>
        <a href="post.php?username=<?php echo $curr_us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Report
        </a>
        <a href="vaccines.php?username=<?php echo $curr_us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            Vaccines
        </a>
        <a href="profile.php?curr_us=<?php echo $curr_us ?>&profile_for=<?php echo $curr_us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Profile
        </a>
    </div>
</nav>

<script>
const POST_ID = <?php echo $post_id ?>;
const CURR_US = '<?php echo addslashes($curr_us) ?>';

function submitComment() {
    const input = document.getElementById('comment-input');
    const text  = input.value.trim();
    if (!text) return;

    input.disabled = true;

    const fd = new FormData();
    fd.append('comment', text);

    fetch('comment.php?post_id=' + POST_ID + '&username=' + encodeURIComponent(CURR_US) + '&return_to=feed', {
        method: 'POST',
        body: fd
    })
    .then(res => {
        if (!res.ok) throw new Error('fail');

        const list = document.getElementById('comment-list');
        const li   = document.createElement('li');
        li.className = 'photo__comment new-comment';
        li.innerHTML = '<span class="photo__comment-author">' + esc(CURR_US) + '</span> ' + esc(text);
        list.appendChild(li);

        // Scroll to newest comment
        const info = list.closest('.photo__info');
        if (info) info.scrollTop = info.scrollHeight;

        input.value    = '';
        input.disabled = false;
        input.focus();

        setTimeout(() => li.classList.remove('new-comment'), 2000);
    })
    .catch(() => {
        input.disabled = false;
        alert('Could not post comment. Please try again.');
    });
}

function esc(s) {
    return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}
</script>
</body>
</html>