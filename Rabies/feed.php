<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feed | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:        #1a2e5a;
            --navy-dark:   #111e3d;
            --navy-mid:    #1e3568;
            --green:       #6abf3a;
            --green-dark:  #4ea028;
            --white:       #ffffff;
            --off-white:   #f4f7fc;
            --surface:     #ffffff;
            --muted:       #6b7fa8;
            --border:      rgba(26, 46, 90, 0.1);
            --shadow:      0 2px 16px rgba(26,46,90,0.08);
            --shadow-lg:   0 8px 32px rgba(26,46,90,0.13);
            --red:         #e53e3e;
            --red-dark:    #c53030;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--off-white);
            color: var(--navy);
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
        .nav__logo { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
        .nav__logo-shield { width: 32px; height: 32px; }
        .nav__logo-text { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 18px; color: var(--navy); letter-spacing: -0.3px; }
        .nav__logo-text span { color: var(--green); }

        .nav__search {
            flex: 1; max-width: 320px; margin: 0 auto; position: relative;
        }
        .nav__search-icon {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            width: 15px; height: 15px; stroke: var(--muted); pointer-events: none;
        }
        .nav__search input[type="text"] {
            width: 100%; padding: 9px 12px 9px 38px;
            background: var(--off-white); border: 1.5px solid var(--border);
            border-radius: 100px; font-family: 'DM Sans', sans-serif;
            font-size: 14px; color: var(--navy); outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .nav__search input:focus { border-color: var(--navy); box-shadow: 0 0 0 3px rgba(26,46,90,0.07); }
        .nav__search input::placeholder { color: var(--muted); }
        .nav__search-btn {
            position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
            background: var(--navy); color: var(--white); border: none;
            border-radius: 100px; padding: 4px 12px;
            font-size: 12px; font-weight: 500; cursor: pointer;
            transition: background 0.2s;
        }
        .nav__search-btn:hover { background: var(--navy-mid); }

        .nav__icons { display: flex; align-items: center; gap: 4px; margin-left: auto; flex-shrink: 0; }
        .nav__icon-btn {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }
        .nav__icon-btn:hover { background: var(--off-white); color: var(--navy); }
        .nav__icon-btn svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .nav__icon-btn--post {
            background: var(--green); color: var(--white);
            width: auto; padding: 0 14px; gap: 6px;
            font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
        }
        .nav__icon-btn--post svg { stroke: var(--white); }
        .nav__icon-btn--post:hover { background: var(--green-dark); color: var(--white); }

        /* ── LAYOUT ── */
        .layout { max-width: 640px; margin: 0 auto; padding: 28px 16px 48px; }

        /* ── FEED HEADER ── */
        .feed-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; animation: fadeUp 0.4s ease both;
        }
        .feed-header h1 { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800; letter-spacing: -0.5px; color: var(--navy-dark); }
        .feed-header h1 span { color: var(--green); }

        .alert-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(229,62,62,0.08); border: 1px solid rgba(229,62,62,0.2);
            border-radius: 100px; padding: 4px 12px;
            font-size: 11px; font-weight: 600; color: var(--red-dark); letter-spacing: 0.5px;
        }
        .alert-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--red); animation: pulse 1.5s ease-in-out infinite; }

        /* ── POST CARD ── */
        .post-card {
            background: var(--surface); border-radius: 16px;
            border: 1px solid var(--border); box-shadow: var(--shadow);
            margin-bottom: 20px; overflow: hidden;
            animation: fadeUp 0.4s ease both;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .post-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-1px); }

        .post-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 16px;
        }
        .post-author { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .post-avatar-wrap { position: relative; }
        .post-avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border); }
        .post-avatar-wrap::after {
            content: ''; position: absolute; bottom: -1px; right: -1px;
            width: 11px; height: 11px; border-radius: 50%;
            background: var(--green); border: 2px solid var(--white);
        }
        .post-author-info { display: flex; flex-direction: column; }
        .post-author-name {
            font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700;
            color: var(--navy-dark); display: flex; align-items: center; gap: 4px;
        }
        .verified-badge {
            width: 14px; height: 14px; background: var(--navy); border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .verified-badge svg { width: 8px; height: 8px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
        .post-time { font-size: 11px; color: var(--muted); margin-top: 1px; }
        .post-menu-btn {
            background: none; border: none; cursor: pointer;
            color: var(--muted); padding: 6px; border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }
        .post-menu-btn:hover { background: var(--off-white); color: var(--navy); }
        .post-menu-btn svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; }

        .post-tag {
            display: inline-flex; align-items: center; gap: 5px;
            margin: 0 16px 10px;
            background: rgba(229,62,62,0.07); border: 1px solid rgba(229,62,62,0.18);
            border-radius: 6px; padding: 4px 10px;
            font-size: 11px; font-weight: 600; color: var(--red-dark);
            letter-spacing: 0.3px; width: fit-content;
        }
        .post-tag svg { width: 11px; height: 11px; stroke: var(--red-dark); fill: none; stroke-width: 2.5; stroke-linecap: round; }

        .post-image-wrap { position: relative; overflow: hidden; background: #e8edf5; }
        .post-image-wrap a { display: block; }
        .post-image {
            width: 100%; display: block; object-fit: cover; max-height: 480px;
            transition: transform 0.3s ease;
        }
        .post-image-wrap:hover .post-image { transform: scale(1.015); }

        /* ── ACTIONS — like button removed, only comment ── */
        .post-actions {
            display: flex; align-items: center;
            padding: 10px 14px 6px;
            gap: 6px;
        }

        /* Likes count display (no clickable button) */
        .post-likes-display {
            display: flex; align-items: center; gap: 5px;
            font-size: 13px; color: var(--muted); padding: 4px 8px;
        }
        .post-likes-display svg { width: 16px; height: 16px; stroke: var(--muted); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .post-likes-display span { font-family: 'Syne', sans-serif; font-weight: 700; color: var(--navy-dark); }

        .action-btn {
            display: flex; align-items: center; gap: 6px;
            padding: 7px 12px; border-radius: 100px;
            text-decoration: none; font-size: 13px; font-weight: 500;
            color: var(--muted); transition: background 0.2s, color 0.2s;
            border: none; background: none; cursor: pointer;
            font-family: 'DM Sans', sans-serif;
        }
        .action-btn:hover { background: var(--off-white); color: var(--navy); }
        .action-btn svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
        .action-btn--comment.active { color: var(--navy); background: var(--off-white); }

        /* View full post link */
        .view-post-link {
            display: flex; align-items: center; gap: 5px;
            margin-left: auto;
            font-size: 12px; color: var(--muted); text-decoration: none;
            padding: 6px 10px; border-radius: 8px;
            transition: color 0.2s, background 0.2s;
        }
        .view-post-link:hover { color: var(--navy); background: var(--off-white); }
        .view-post-link svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .post-comments { padding: 0 16px; list-style: none; margin-bottom: 4px; }
        .post-comment { font-size: 13px; color: var(--navy); line-height: 1.5; margin-bottom: 4px; }
        .comment-author { font-family: 'Syne', sans-serif; font-weight: 700; margin-right: 5px; }
        .post-comment.new-comment {
            animation: fadeUp 0.3s ease both;
            background: rgba(106,191,58,0.07); border-radius: 6px; padding: 3px 6px;
        }

        .post-timestamp { font-size: 11px; color: var(--muted); padding: 4px 16px 14px; text-transform: uppercase; letter-spacing: 0.5px; }

        /* ── INLINE COMMENT BOX ── */
        .comment-box {
            display: none;
            border-top: 1px solid var(--border);
            padding: 11px 16px;
            gap: 10px; align-items: center;
        }
        .comment-box.open { display: flex; }

        .comment-input {
            flex: 1; border: 1.5px solid var(--border); border-radius: 100px;
            padding: 9px 16px; font-family: 'DM Sans', sans-serif;
            font-size: 14px; color: var(--navy); background: var(--off-white);
            outline: none; transition: border-color 0.2s, box-shadow 0.2s;
        }
        .comment-input:focus { border-color: var(--navy); background: var(--white); box-shadow: 0 0 0 3px rgba(26,46,90,0.07); }
        .comment-input::placeholder { color: var(--muted); }

        .comment-submit-btn {
            background: var(--green); color: var(--white); border: none;
            width: 36px; height: 36px; border-radius: 50%; cursor: pointer;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            transition: background 0.2s, transform 0.1s;
        }
        .comment-submit-btn:hover { background: var(--green-dark); transform: scale(1.05); }
        .comment-submit-btn svg { width: 15px; height: 15px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* ── EMPTY STATE ── */
        .empty-state { text-align: center; padding: 64px 24px; animation: fadeUp 0.4s ease both; }
        .empty-icon {
            width: 56px; height: 56px; background: var(--off-white);
            border: 1.5px solid var(--border); border-radius: 16px;
            display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;
        }
        .empty-icon svg { width: 26px; height: 26px; stroke: var(--muted); fill: none; stroke-width: 1.5; }
        .empty-title { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; color: var(--navy-dark); margin-bottom: 8px; }
        .empty-sub { font-size: 14px; color: var(--muted); line-height: 1.6; }

        /* ── ACTION TAKEN BADGE ── */
        .action-badge {
            display: inline-flex; align-items: center; gap: 5px;
            border-radius: 6px; padding: 4px 10px;
            font-size: 11px; font-weight: 700; letter-spacing: 0.3px;
            margin: 0 16px 10px; width: fit-content;
        }
        .action-badge svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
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
        .mob-nav-btn--report { color: var(--green); }
        .mob-nav-btn--report:hover { color: var(--green-dark); }

        footer { text-align: center; padding: 20px; font-size: 11px; color: var(--muted); border-top: 1px solid var(--border); }

        /* Carousel */
        .carousel { position: relative; overflow: hidden; background: #e8edf5; }
        .carousel-img { width: 100%; display: block; object-fit: cover; max-height: 480px; }
        .carousel-btn {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(17,30,61,0.55); border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s; z-index: 2;
        }
        .carousel-btn:hover { background: rgba(17,30,61,0.8); }
        .carousel-btn svg { width: 16px; height: 16px; }
        .carousel-prev { left: 10px; }
        .carousel-next { right: 10px; }
        .carousel-dots { position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); display: flex; gap: 5px; z-index: 2; }
        .carousel-dot { width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,0.5); cursor: pointer; transition: background 0.2s, transform 0.2s; }
        .carousel-dot.active { background: white; transform: scale(1.2); }
        .carousel-counter { position: absolute; top: 10px; right: 10px; background: rgba(17,30,61,0.6); color: white; font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 100px; z-index: 2; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.4; transform: scale(0.8); } }

        @media (max-width: 600px) {
            .nav__logo-text { display: none; }
            .nav__search { max-width: 180px; }
            .layout { padding: 16px 10px 80px; }
            .mobile-nav-bottom { display: block; }
            footer { display: none; }
            .post-card { border-radius: 12px; }
        }
        @media (max-width: 400px) {
            .nav__search { display: none; }
            .nav { padding: 0 14px; }
        }
    </style>
</head>
<body>

<?php
    include_once 'connect.php';
    $us = isset($_GET['username']) ? mysqli_real_escape_string($conn, $_GET['username']) : '';
    if (empty($us)) die("Error: User not specified. Please log in.");

    // Check which columns exist so feed never crashes if migration hasn't run yet
    function feed_col_exists($conn, $col) {
        $r = mysqli_query($conn, "SHOW COLUMNS FROM `posts` LIKE '$col'");
        return $r && mysqli_num_rows($r) > 0;
    }
    $feed_has_status  = feed_col_exists($conn, 'status');
    $feed_has_deleted = feed_col_exists($conn, 'is_deleted');
?>

<nav class="nav">
    <a href="feed.php?username=<?php echo $us ?>" class="nav__logo">
        <svg class="nav__logo-shield" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#navsg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs>
                <linearGradient id="navsg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/>
                </linearGradient>
            </defs>
        </svg>
        <span class="nav__logo-text">Rabie<span>Safe.</span></span>
    </a>

    <form action="explore.php?curr=<?php echo $us ?>&for=_&get=search" class="nav__search" method="post">
        <svg class="nav__search-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" name="search_for" placeholder="Search users or posts…">
        <button type="submit" class="nav__search-btn" name="search">Search</button>
    </form>

    <div class="nav__icons">
        <a href="explore.php?curr=<?php echo $us ?>" class="nav__icon-btn" title="Explore">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
        </a>
        <a href="vaccines.php?username=<?php echo $us ?>" class="nav__icon-btn" title="Vaccines" style="position:relative;">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </a>
        <a href="post.php?username=<?php echo $us ?>" class="nav__icon-btn nav__icon-btn--post" title="New Post">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Report
        </a>
        <a href="profile.php?curr_us=<?php echo $us ?>&profile_for=<?php echo $us ?>" class="nav__icon-btn" title="Profile">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
    </div>
</nav>

<div class="layout">

    <div class="feed-header">
        <h1>Your <span>Feed</span></h1>
        <div class="alert-badge"><div class="alert-dot"></div>Rabies Alerts</div>
    </div>

    <?php
        // ── PENDING NOTICE: show if user just submitted a post ──────────────
        if (isset($_GET['notice']) && $_GET['notice'] === 'pending'):
        ?>
        <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:12px;animation:fadeUp 0.4s ease both;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#dd6b20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <div>
                <div style="font-family:'Syne',sans-serif;font-size:13px;font-weight:700;color:#9a3412;">Report Submitted for Review</div>
                <div style="font-size:12px;color:#c2410c;margin-top:2px;">Your report has been submitted and is awaiting admin approval before appearing on the feed.</div>
            </div>
        </div>
        <?php endif; ?>

        <?php
        // ── FEED QUERY: Only approved, non-deleted posts ─────────────────────
        // Build feed WHERE clause based on which columns exist
        $feed_where = '1=1';
        if ($feed_has_status)  $feed_where .= " AND status = 'approved'";
        if ($feed_has_deleted) $feed_where .= " AND (is_deleted = 0 OR is_deleted IS NULL)";

        // Build SELECT — only include new columns if they exist
        $feed_select_extra = '';
        if ($feed_has_status) $feed_select_extra .= ', status';
        $feed_has_action = feed_col_exists($conn, 'action_taken');

        $result = mysqli_query($conn,
            "SELECT username AS follower, post_id, description, location, symptoms_text,
                    " . ($feed_has_action ? "action_taken," : "") . "
                    likes, comments,
                    datediff(now(), time_stamp) AS days_ago,
                    time_stamp AS raw_time
             FROM posts
             WHERE $feed_where
             ORDER BY raw_time DESC"
        );
        if (!$result) die("Query Failed: " . mysqli_error($conn));

        $post_count = 0;
        while ($row = mysqli_fetch_array($result)):
            $follower       = $row['follower'];
            $post_id        = $row['post_id'];
            $description    = $row['description'] ?? '';
            $location       = $row['location'] ?? '';
            $symptoms_text  = $row['symptoms_text'] ?? '';
            $action_taken   = $row['action_taken'] ?? 'none';
            $likes          = $row['likes'];
            $comments_count = $row['comments'];
            $days_ago       = $row['days_ago'];
            $post_count++;
            $delay = ($post_count * 0.07) . 's';
    ?>

    <article class="post-card" style="animation-delay:<?php echo $delay ?>">

        <div class="post-header">
            <a href="profile.php?curr_us=<?php echo $us ?>&profile_for=<?php echo $follower ?>" class="post-author">
                <div class="post-avatar-wrap">
                    <img class="post-avatar"
                        src="get_image.php?type=avatar&username=<?php echo urlencode($follower) ?>"
                        alt="<?php echo htmlspecialchars($follower) ?>"
                        onerror="this.src='images/avatar.svg'">
                </div>
                <div class="post-author-info">
                    <span class="post-author-name">
                        <?php echo htmlspecialchars($follower) ?>
                        <span class="verified-badge"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
                    </span>
                    <span class="post-time"><?php echo ($days_ago == 0) ? 'Today' : $days_ago . ' days ago' ?></span>
                </div>
            </a>
            <button class="post-menu-btn" aria-label="More options">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
            </button>
        </div>

        <div class="post-tag">
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Rabid Dog Sighting
        </div>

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

        <!-- Image -->
        <?php
            // Count images in post_images table
            $img_count_res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM post_images WHERE post_id = $post_id");
            $img_count_row = mysqli_fetch_assoc($img_count_res);
            $img_count = intval($img_count_row['cnt']);
            // If no post_images rows, check if posts.photo has data (single image fallback)
            if ($img_count === 0) {
                $photo_check = mysqli_query($conn, "SELECT IF(photo IS NOT NULL AND LENGTH(photo) > 0, 1, 0) AS has_photo FROM posts WHERE post_id = $post_id LIMIT 1");
                $photo_row = mysqli_fetch_assoc($photo_check);
                $img_count = ($photo_row && $photo_row['has_photo']) ? 1 : 0;
            }
        ?>
        <div class="post-image-wrap">
            <?php if ($img_count > 1): ?>
            <div class="carousel" id="carousel-<?php echo $post_id ?>" data-post="<?php echo $post_id ?>" data-total="<?php echo $img_count ?>">
                <img class="post-image carousel-img"
                     id="carousel-img-<?php echo $post_id ?>"
                     src="get_image.php?type=post&id=<?php echo $post_id ?>&img=0"
                     alt="Sighting"
                     onerror="this.src='images/placeholder.jpg'"
                     onclick="window.location='image-detail.php?post_id=<?php echo $post_id ?>&curr_us=<?php echo $us ?>'"
                     style="cursor:pointer;">
                <button class="carousel-btn carousel-prev" type="button"
                        onclick="event.preventDefault();event.stopPropagation();carouselMove(<?php echo $post_id ?>,-1)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button class="carousel-btn carousel-next" type="button"
                        onclick="event.preventDefault();event.stopPropagation();carouselMove(<?php echo $post_id ?>,1)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
                <div class="carousel-dots">
                    <?php for ($d = 0; $d < $img_count; $d++): ?>
                    <span class="carousel-dot <?php echo $d===0?'active':'' ?>"
                          onclick="event.stopPropagation();carouselGo(<?php echo $post_id ?>,<?php echo $d ?>)"></span>
                    <?php endfor; ?>
                </div>
                <div class="carousel-counter" id="carousel-counter-<?php echo $post_id ?>">1 / <?php echo $img_count ?></div>
            </div>
            <?php else: ?>
            <a href="image-detail.php?post_id=<?php echo $post_id ?>&curr_us=<?php echo $us ?>">
                <img class="post-image"
                    src="get_image.php?type=post&id=<?php echo $post_id ?>"
                    alt="Rabid dog sighting by <?php echo htmlspecialchars($follower) ?>"
                    onerror="this.src='images/placeholder.jpg'">
            </a>
            <?php endif; ?>
        </div>

        <!-- ── ACTIONS: comment + view only ── -->
        <div class="post-actions">

            <!-- Comment toggle (inline box) -->
            <button
                type="button"
                class="action-btn action-btn--comment"
                onclick="toggleCommentBox(<?php echo $post_id ?>)"
                id="comment-toggle-<?php echo $post_id ?>">
                <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span id="comment-count-<?php echo $post_id ?>"><?php echo $comments_count ?></span>
            </button>

            <!-- View full post -->
            <a href="image-detail.php?post_id=<?php echo $post_id ?>&curr_us=<?php echo $us ?>" class="view-post-link">
                View post
                <svg viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>

        <!-- Description -->
        <?php if (!empty($description)): ?>
        <div style="padding:0 16px 8px; font-size:14px; color:var(--navy); line-height:1.6;">
            <span style="font-family:'Syne',sans-serif;font-weight:700;margin-right:6px;"><?php echo htmlspecialchars($follower) ?></span><?php echo htmlspecialchars($description) ?>
        </div>
        <?php endif; ?>

        <!-- Location -->
        <?php if (!empty($location)): ?>
        <div style="padding:0 16px 8px; display:flex; align-items:center; gap:5px;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6b7fa8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span style="font-size:12px; color:var(--muted);"><?php echo htmlspecialchars($location) ?></span>
        </div>
        <?php endif; ?>

        <!-- Symptoms -->
        <?php if (!empty($symptoms_text)): ?>
        <div style="padding:0 16px 10px; display:flex; flex-wrap:wrap; gap:5px;">
            <?php foreach (explode(', ', $symptoms_text) as $sym): if (empty(trim($sym))) continue; ?>
            <span style="display:inline-flex;align-items:center;gap:4px;background:rgba(229,62,62,0.07);border:1px solid rgba(229,62,62,0.18);border-radius:100px;padding:3px 10px;font-size:11px;color:#c53030;font-weight:500;">
                <?php echo htmlspecialchars(trim($sym)) ?>
            </span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Latest 2 comments -->
        <?php
            $res_c = mysqli_query($conn, "SELECT commentername, comment_text FROM comments WHERE post_id = $post_id ORDER BY time_stamp DESC LIMIT 2");
            $c_rows = [];
            while ($c = mysqli_fetch_array($res_c)) $c_rows[] = $c;
            $c_rows = array_reverse($c_rows);
        ?>
        <ul class="post-comments" id="comment-list-<?php echo $post_id ?>">
            <?php foreach ($c_rows as $c): ?>
            <li class="post-comment">
                <span class="comment-author"><?php echo htmlspecialchars($c['commentername']) ?></span>
                <?php echo htmlspecialchars($c['comment_text']) ?>
            </li>
            <?php endforeach; ?>
        </ul>

        <div class="post-timestamp">
            <?php echo ($days_ago == 0) ? 'Posted today' : 'Posted ' . $days_ago . ' days ago' ?>
        </div>

        <!-- Inline comment box -->
        <div class="comment-box" id="comment-box-<?php echo $post_id ?>">
            <input
                type="text"
                class="comment-input"
                id="comment-input-<?php echo $post_id ?>"
                placeholder="Add a comment…"
                maxlength="300"
                onkeydown="if(event.key==='Enter'){event.preventDefault();submitComment(<?php echo $post_id ?>,'<?php echo addslashes($us) ?>')}"
            >
            <button type="button" class="comment-submit-btn" onclick="submitComment(<?php echo $post_id ?>,'<?php echo addslashes($us) ?>')">
                <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>

    </article>

    <?php endwhile; ?>

    <?php if ($post_count === 0): ?>
    <div class="empty-state">
        <div class="empty-icon">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <div class="empty-title">Your feed is empty</div>
        <div class="empty-sub">Follow people in your barangay to see their rabies sighting reports here.</div>
    </div>
    <?php endif; ?>

</div>

<footer><span>© 2026 RabieSafe — Protecting Our Community</span></footer>

<!-- Mobile bottom nav -->
<nav class="mobile-nav-bottom">
    <div class="mobile-nav-bottom-inner">
        <a href="feed.php?username=<?php echo $us ?>" class="mob-nav-btn active">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Feed
        </a>
        <a href="explore.php?curr=<?php echo $us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
            Explore
        </a>
        <a href="post.php?username=<?php echo $us ?>" class="mob-nav-btn mob-nav-btn--report">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Report
        </a>
        <a href="vaccines.php?username=<?php echo $us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            Vaccines
        </a>
        <a href="profile.php?curr_us=<?php echo $us ?>&profile_for=<?php echo $us ?>" class="mob-nav-btn">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Profile
        </a>
    </div>
</nav>

<script>
const carouselState = {};

function carouselMove(postId, dir) {
    const el = document.getElementById('carousel-' + postId);
    const total = parseInt(el.dataset.total);
    if (carouselState[postId] === undefined) carouselState[postId] = 0;
    carouselState[postId] = (carouselState[postId] + dir + total) % total;
    carouselGo(postId, carouselState[postId]);
}

function carouselGo(postId, idx) {
    carouselState[postId] = idx;
    const el   = document.getElementById('carousel-' + postId);
    const total = parseInt(el.dataset.total);
    const img  = document.getElementById('carousel-img-' + postId);
    const dots = el.querySelectorAll('.carousel-dot');
    const ctr  = document.getElementById('carousel-counter-' + postId);

    img.style.opacity = '0.4';
    img.src = 'get_image.php?type=post&id=' + postId + '&img=' + idx;
    img.onload  = () => { img.style.opacity = '1'; };
    img.onerror = () => { img.style.opacity = '1'; };

    dots.forEach((d, i) => d.classList.toggle('active', i === idx));
    if (ctr) ctr.textContent = (idx + 1) + ' / ' + total;
}

function toggleCommentBox(postId) {
    const box = document.getElementById('comment-box-' + postId);
    const btn = document.getElementById('comment-toggle-' + postId);
    const isOpen = box.classList.contains('open');
    box.classList.toggle('open', !isOpen);
    btn.classList.toggle('active', !isOpen);
    if (!isOpen) {
        setTimeout(() => document.getElementById('comment-input-' + postId).focus(), 50);
    }
}

function submitComment(postId, username) {
    const input = document.getElementById('comment-input-' + postId);
    const text  = input.value.trim();
    if (!text) return;
    input.disabled = true;

    const fd = new FormData();
    fd.append('comment', text);

    fetch('comment.php?post_id=' + postId + '&username=' + encodeURIComponent(username) + '&return_to=feed', {
        method: 'POST', body: fd
    })
    .then(res => {
        if (!res.ok) throw new Error('fail');
        const list = document.getElementById('comment-list-' + postId);
        const li   = document.createElement('li');
        li.className = 'post-comment new-comment';
        li.innerHTML = '<span class="comment-author">' + esc(username) + '</span> ' + esc(text);
        list.appendChild(li);

        const cnt = document.getElementById('comment-count-' + postId);
        if (cnt) cnt.textContent = parseInt(cnt.textContent || '0') + 1;

        input.value = ''; input.disabled = false; input.focus();
        setTimeout(() => li.classList.remove('new-comment'), 2000);
    })
    .catch(() => { input.disabled = false; alert('Could not post comment. Please try again.'); });
}

function esc(s) {
    return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}
</script>
</body>
</html>