<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile | RabieSafe</title>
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
            --white:      #ffffff;
            --off-white:  #f4f7fc;
            --muted:      #6b7fa8;
            --border:     rgba(26, 46, 90, 0.11);
            --shadow:     0 2px 16px rgba(26,46,90,0.08);
            --shadow-lg:  0 8px 32px rgba(26,46,90,0.12);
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
            padding: 0 24px; gap: 16px;
        }

        .nav__logo { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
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

        /* ── LAYOUT ── */
        .page { flex: 1; max-width: 900px; margin: 0 auto; padding: 40px 16px 60px; width: 100%; }

        /* ── PROFILE HEADER ── */
        .profile-header {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 36px 40px;
            display: flex; align-items: flex-start; gap: 48px;
            margin-bottom: 24px;
            animation: fadeUp 0.4s ease both;
        }

        /* Avatar */
        .avatar-wrap { position: relative; flex-shrink: 0; }

        .avatar-ring {
            width: 110px; height: 110px; border-radius: 50%;
            padding: 3px;
            background: linear-gradient(135deg, var(--navy), var(--green));
        }

        .avatar-inner {
            width: 100%; height: 100%; border-radius: 50%;
            border: 3px solid var(--white);
            overflow: hidden;
            background: var(--off-white);
        }

        .avatar-img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* Profile info */
        .profile-info { flex: 1; }

        .profile-name-row {
            display: flex; align-items: center; gap: 12px;
            flex-wrap: wrap; margin-bottom: 16px;
        }

        .profile-username {
            font-family: 'Syne', sans-serif;
            font-size: 24px; font-weight: 800;
            letter-spacing: -0.5px; color: var(--navy-dark);
        }

        .verified-badge {
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--navy);
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .verified-badge svg { width: 10px; height: 10px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

        .btn-edit, .btn-follow, .btn-following {
            padding: 7px 18px; border-radius: 8px;
            font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
            text-decoration: none; cursor: pointer; border: none;
            transition: transform 0.15s, box-shadow 0.15s, background 0.2s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-edit {
            background: var(--off-white); color: var(--navy);
            border: 1.5px solid var(--border);
        }
        .btn-edit:hover { background: #e8edf5; border-color: var(--navy); }

        .btn-follow {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid));
            color: white;
        }
        .btn-follow:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(26,46,90,0.25); }

        .btn-following {
            background: var(--off-white); color: var(--navy);
            border: 1.5px solid var(--border);
        }
        .btn-following:hover { background: #ffe5e5; border-color: #e53e3e; color: #e53e3e; }

        .btn-edit svg, .btn-follow svg, .btn-following svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* Stats row */
        .profile-stats {
            display: flex; gap: 32px; margin-bottom: 16px;
        }

        .stat-item { text-align: center; }
        .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 20px; font-weight: 800; color: var(--navy-dark);
            display: block;
        }
        .stat-label { font-size: 12px; color: var(--muted); }
        .stat-link { text-decoration: none; }
        .stat-link:hover .stat-num { color: var(--green-dark); }

        /* Bio */
        .profile-display-name {
            font-family: 'Syne', sans-serif;
            font-size: 15px; font-weight: 700;
            color: var(--navy-dark); margin-bottom: 4px;
        }

        .profile-bio {
            font-size: 14px; color: var(--muted);
            line-height: 1.6; max-width: 420px; font-weight: 300;
        }

        /* ── POSTS GRID ── */
        .posts-section { animation: fadeUp 0.4s ease 0.1s both; }

        .posts-header {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 16px; padding-bottom: 14px;
            border-bottom: 2px solid var(--border);
        }

        .posts-header-title {
            font-family: 'Syne', sans-serif;
            font-size: 13px; font-weight: 700;
            letter-spacing: 1.5px; text-transform: uppercase; color: var(--navy);
        }

        .posts-header svg { width: 16px; height: 16px; stroke: var(--navy); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 4px;
        }

        .post-thumb {
            position: relative; aspect-ratio: 1; overflow: hidden;
            background: var(--border);
            border-radius: 4px;
            display: block; text-decoration: none;
        }

        .post-thumb img {
            width: 100%; height: 100%; object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }

        .post-thumb:hover img { transform: scale(1.05); }

        .post-thumb-overlay {
            position: absolute; inset: 0;
            background: rgba(17, 30, 61, 0.55);
            display: flex; align-items: center; justify-content: center; gap: 24px;
            opacity: 0; transition: opacity 0.2s;
        }

        .post-thumb:hover .post-thumb-overlay { opacity: 1; }

        .post-thumb-stat {
            display: flex; align-items: center; gap: 6px;
            color: white; font-family: 'Syne', sans-serif;
            font-size: 14px; font-weight: 700;
        }

        .post-thumb-stat svg { width: 18px; height: 18px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .post-thumb-stat svg.filled { fill: white; }

        /* Multi-image indicator */
        .multi-badge {
            position: absolute; top: 8px; right: 8px;
            background: rgba(255,255,255,0.9);
            border-radius: 4px; padding: 2px 5px;
            display: flex; align-items: center; gap: 3px;
        }
        .multi-badge svg { width: 12px; height: 12px; stroke: var(--navy); fill: none; stroke-width: 2; stroke-linecap: round; }

        /* Empty state */
        .empty-posts {
            grid-column: 1 / -1;
            text-align: center; padding: 60px 24px;
        }
        .empty-posts-icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: var(--off-white); border: 1.5px solid var(--border);
            display: flex; align-items: center; justify-content: center; margin: 0 auto 14px;
        }
        .empty-posts-icon svg { width: 24px; height: 24px; stroke: var(--muted); fill: none; stroke-width: 1.5; }
        .empty-posts-title { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 700; color: var(--navy-dark); margin-bottom: 6px; }
        .empty-posts-sub { font-size: 14px; color: var(--muted); }

        /* ── POPUP (logout) ── */
        .popup-backdrop {
            display: none; position: fixed; inset: 0;
            background: rgba(17,30,61,0.5); z-index: 200;
            align-items: center; justify-content: center;
        }
        .popup-backdrop.open { display: flex; }
        .popup-card {
            background: var(--white); border-radius: 16px;
            padding: 28px; width: 280px; text-align: center;
            box-shadow: var(--shadow-lg);
            animation: fadeUp 0.25s ease both;
        }
        .popup-title { font-family: 'Syne', sans-serif; font-size: 16px; font-weight: 700; color: var(--navy-dark); margin-bottom: 6px; }
        .popup-sub { font-size: 13px; color: var(--muted); margin-bottom: 20px; }
        .popup-btns { display: flex; flex-direction: column; gap: 8px; }
        .popup-btn-logout {
            display: block; padding: 11px;
            background: #e53e3e; color: white; border-radius: 8px;
            font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
            text-decoration: none; transition: background 0.2s;
        }
        .popup-btn-logout:hover { background: #c53030; }
        .popup-btn-cancel {
            display: block; padding: 11px;
            background: var(--off-white); color: var(--muted); border-radius: 8px;
            font-size: 13px; font-weight: 500; cursor: pointer; border: none;
            font-family: 'DM Sans', sans-serif;
            transition: background 0.2s;
        }
        .popup-btn-cancel:hover { background: #e8edf5; }

        /* Footer */
        footer {
            background: var(--white); border-top: 1px solid var(--border);
            padding: 14px 64px; display: flex; justify-content: space-between; align-items: center;
        }
        .footer-links { display: flex; gap: 20px; list-style: none; flex-wrap: wrap; }
        .footer-links a { font-size: 11px; color: var(--muted); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--navy); }
        .footer-copy { font-size: 11px; color: var(--muted); }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 640px) {
            .profile-header { flex-direction: column; align-items: center; text-align: center; padding: 24px 20px; gap: 20px; }
            .profile-name-row { justify-content: center; }
            .profile-stats { justify-content: center; }
            .profile-bio { margin: 0 auto; }
            .posts-grid { grid-template-columns: repeat(3, 1fr); gap: 3px; }
            footer { padding: 14px 20px; }
        }
    </style>
</head>
<body>

<?php
    include_once 'connect.php';
    $curr_us = isset($_GET['curr_us']) ? mysqli_real_escape_string($conn, $_GET['curr_us']) : '';
    $us      = isset($_GET['profile_for']) ? mysqli_real_escape_string($conn, $_GET['profile_for']) : '';

    if (empty($us)) die("Error: No user specified.");

    // Fetch profile
    $result = mysqli_query($conn, "SELECT
        (SELECT 1 FROM followings WHERE username = '$curr_us' AND following = '$us') AS is_follower,
        profile_name, bio, posts, followings, followers, profile_picture
        FROM users WHERE username = '$us'"
    );
    $row = mysqli_fetch_array($result);

    $is_follower  = $row['is_follower'];
    $profile_name = $row['profile_name'];
    $bio          = $row['bio'];
    $followers    = $row['followers'];
    $followings   = $row['followings'];

    // Count posts live from DB — ignores soft-deleted and respects is_deleted column if it exists
    $del_col = mysqli_query($conn, "SHOW COLUMNS FROM `posts` LIKE 'is_deleted'");
    $has_del = $del_col && mysqli_num_rows($del_col) > 0;
    $status_col = mysqli_query($conn, "SHOW COLUMNS FROM `posts` LIKE 'status'");
    $has_stat   = $status_col && mysqli_num_rows($status_col) > 0;

    $count_where = "username = '" . $us . "'";
    if ($has_del)  $count_where .= " AND is_deleted = 0";
    if ($has_stat) $count_where .= " AND (status = 'approved' OR status IS NULL)";
    $cnt_res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM posts WHERE $count_where");
    $posts   = mysqli_fetch_assoc($cnt_res)['c'];

    // Sync the stale users.posts counter so it stays accurate going forward
    mysqli_query($conn, "UPDATE users SET posts = $posts WHERE username = '" . $us . "'");
?>

<!-- NAVBAR -->
<nav class="nav">
    <a href="feed.php?username=<?php echo $curr_us ?>" class="nav__logo">
        <svg class="nav__logo-shield" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#profsg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs>
                <linearGradient id="profsg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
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
        <?php if ($curr_us === $us): ?>
        <button class="nav__icon-btn" id="settings-btn" title="Settings" style="background:none;border:none;cursor:pointer;">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        </button>
        <?php endif; ?>
    </div>
</nav>

<!-- PAGE -->
<div class="page">

    <!-- Profile Header Card -->
    <div class="profile-header">
        <!-- Avatar -->
        <div class="avatar-wrap">
            <div class="avatar-ring">
                <div class="avatar-inner">
                    <img class="avatar-img"
                        src="get_image.php?type=avatar&username=<?php echo urlencode($us) ?>"
                        onerror="this.src='images/avatar.svg'"
                        alt="<?php echo htmlspecialchars($us) ?>">
                </div>
            </div>
        </div>

        <!-- Info -->
        <div class="profile-info">
            <div class="profile-name-row">
                <span class="profile-username"><?php echo htmlspecialchars($us) ?></span>
                <span class="verified-badge">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </span>

                <?php if ($curr_us === $us): ?>
                    <a href="edit-profile.php?username=<?php echo $curr_us ?>" class="btn-edit">
                        <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit Profile
                    </a>
                <?php elseif ($is_follower == 1): ?>
                    <a href="unfollow.php?follower=<?php echo $curr_us ?>&unfollowing=<?php echo $us ?>&return=profile" class="btn-following">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Following
                    </a>
                <?php else: ?>
                    <a href="follow.php?follower=<?php echo $curr_us ?>&following=<?php echo $us ?>&return=profile" class="btn-follow">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        Follow
                    </a>
                <?php endif; ?>
            </div>

            <!-- Stats -->
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-num"><?php echo intval($posts) ?></span>
                    <span class="stat-label">posts</span>
                </div>
                <a href="explore.php?curr=<?php echo $curr_us ?>&for=<?php echo $us ?>&get=followers" class="stat-item stat-link">
                    <span class="stat-num"><?php echo intval($followers) ?></span>
                    <span class="stat-label">followers</span>
                </a>
                <a href="explore.php?curr=<?php echo $curr_us ?>&for=<?php echo $us ?>&get=followings" class="stat-item stat-link">
                    <span class="stat-num"><?php echo intval($followings) ?></span>
                    <span class="stat-label">following</span>
                </a>
            </div>

            <!-- Bio -->
            <div class="profile-display-name"><?php echo htmlspecialchars($profile_name) ?></div>
            <?php if (!empty($bio)): ?>
            <p class="profile-bio"><?php echo htmlspecialchars($bio) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Posts Grid -->
    <div class="posts-section">
        <div class="posts-header">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            <span class="posts-header-title">Reports</span>
        </div>

        <div class="posts-grid">
        <?php
            // Build WHERE safely — only use columns that exist
            $grid_where = "username = '$us'";
            if ($has_stat) $grid_where .= " AND (status = 'approved' OR status IS NULL)";
            if ($has_del)  $grid_where .= " AND (is_deleted = 0 OR is_deleted IS NULL)";

            $posts_result = mysqli_query($conn,
                "SELECT post_id, likes, comments,
                    (SELECT COUNT(*) FROM post_images WHERE post_images.post_id = posts.post_id) AS img_count
                 FROM posts
                 WHERE $grid_where
                 ORDER BY time_stamp DESC"
            );

            $post_count = 0;
            while ($prow = mysqli_fetch_array($posts_result)):
                $post_id    = $prow['post_id'];
                $likes      = $prow['likes'];
                $comments   = $prow['comments'];
                $img_count  = intval($prow['img_count']);
                $post_count++;
        ?>
            <a href="image-detail.php?post_id=<?php echo $post_id ?>&curr_us=<?php echo $curr_us ?>" class="post-thumb">
                <img
                    src="get_image.php?type=post&id=<?php echo $post_id ?>"
                    alt="Post <?php echo $post_id ?>"
                    onerror="this.src='images/placeholder.jpg'"
                    loading="lazy">
                <div class="post-thumb-overlay">
                    <div class="post-thumb-stat">
                        <svg class="filled" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <?php echo intval($likes) ?>
                    </div>
                    <div class="post-thumb-stat">
                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <?php echo intval($comments) ?>
                    </div>
                </div>
                <?php if ($img_count > 1): ?>
                <div class="multi-badge">
                    <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="2"/><rect x="7" y="7" width="10" height="10" rx="1"/></svg>
                </div>
                <?php endif; ?>
            </a>
        <?php endwhile; ?>

        <?php if ($post_count === 0): ?>
            <div class="empty-posts">
                <div class="empty-posts-icon">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </div>
                <div class="empty-posts-title">No reports yet</div>
                <div class="empty-posts-sub">
                    <?php echo ($curr_us === $us) ? 'Share your first rabies sighting report.' : htmlspecialchars($us) . ' hasn\'t posted any reports yet.'; ?>
                </div>
            </div>
        <?php endif; ?>
        </div>
    </div>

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

<!-- Logout Popup -->
<div class="popup-backdrop" id="popup">
    <div class="popup-card">
        <div class="popup-title">Log Out</div>
        <p class="popup-sub">Are you sure you want to log out of RabieSafe?</p>
        <div class="popup-btns">
            <a href="index.php" class="popup-btn-logout">Log Out</a>
            <button class="popup-btn-cancel" id="popup-cancel">Cancel</button>
        </div>
    </div>
</div>

<script>
const settingsBtn = document.getElementById('settings-btn');
const popup       = document.getElementById('popup');
const popupCancel = document.getElementById('popup-cancel');

if (settingsBtn) {
    settingsBtn.addEventListener('click', () => popup.classList.add('open'));
}
if (popupCancel) {
    popupCancel.addEventListener('click', () => popup.classList.remove('open'));
}
popup.addEventListener('click', e => {
    if (e.target === popup) popup.classList.remove('open');
});
</script>
</body>
</html>