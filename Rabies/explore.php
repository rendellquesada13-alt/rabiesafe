<?php
    $curr_us   = isset($_GET['curr']) ? $_GET['curr'] : '';
    $for_us    = isset($_GET['for'])  ? $_GET['for']  : '';
    $get       = isset($_GET['get'])  ? $_GET['get']  : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Explore | RabieSafe</title>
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
        .nav__icon-btn:hover, .nav__icon-btn.active { background: var(--off-white); color: var(--navy); }
        .nav__icon-btn svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        /* ── LAYOUT ── */
        .page { flex: 1; max-width: 680px; margin: 0 auto; padding: 40px 16px 60px; width: 100%; }

        /* ── SEARCH BAR ── */
        .search-wrap {
            margin-bottom: 24px;
            animation: fadeUp 0.3s ease both;
        }

        .search-form {
            display: flex; gap: 10px;
        }

        .search-input-wrap {
            flex: 1; position: relative;
        }

        .search-input-wrap svg {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px; stroke: var(--muted); fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
            pointer-events: none;
        }

        .search-input {
            width: 100%; height: 44px;
            padding: 0 16px 0 42px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            background: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px; color: var(--navy);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-shadow: var(--shadow);
        }

        .search-input::placeholder { color: var(--muted); }
        .search-input:focus { border-color: var(--navy); box-shadow: 0 0 0 3px rgba(26,46,90,0.08); }

        .search-btn {
            height: 44px; padding: 0 20px;
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid));
            color: white; border: none; border-radius: 12px;
            font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center; gap: 6px;
            transition: transform 0.15s, box-shadow 0.15s;
            white-space: nowrap;
        }
        .search-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(26,46,90,0.25); }
        .search-btn svg { width: 14px; height: 14px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* ── SECTION HEADER ── */
        .section-header {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 16px; padding-bottom: 14px;
            border-bottom: 2px solid var(--border);
            animation: fadeUp 0.35s ease both;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 13px; font-weight: 700;
            letter-spacing: 1.5px; text-transform: uppercase; color: var(--navy);
        }

        .section-header svg { width: 16px; height: 16px; stroke: var(--navy); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* ── PEOPLE LIST ── */
        .people-list {
            list-style: none;
            display: flex; flex-direction: column; gap: 8px;
        }

        .person-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 16px 20px;
            display: flex; align-items: center; gap: 14px;
            animation: fadeUp 0.4s ease both;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .person-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-1px); }

        /* Avatar */
        .person-avatar-ring {
            width: 52px; height: 52px; border-radius: 50%;
            padding: 2px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--navy), var(--green));
            text-decoration: none;
        }

        .person-avatar-inner {
            width: 100%; height: 100%; border-radius: 50%;
            border: 2px solid var(--white);
            overflow: hidden; background: var(--off-white);
        }

        .person-avatar-img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* Info */
        .person-info { flex: 1; min-width: 0; text-decoration: none; }

        .person-username-row {
            display: flex; align-items: center; gap: 6px; margin-bottom: 2px;
        }

        .person-username {
            font-family: 'Syne', sans-serif;
            font-size: 15px; font-weight: 700;
            color: var(--navy-dark);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .verified-badge {
            width: 16px; height: 16px; border-radius: 50%;
            background: var(--navy);
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .verified-badge svg { width: 8px; height: 8px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

        .person-fullname {
            font-size: 13px; color: var(--muted); font-weight: 300;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        /* Buttons */
        .btn-follow, .btn-following {
            padding: 7px 18px; border-radius: 8px;
            font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
            text-decoration: none; cursor: pointer; border: none; flex-shrink: 0;
            transition: transform 0.15s, box-shadow 0.15s, background 0.2s;
            display: inline-flex; align-items: center; gap: 6px;
        }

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

        .btn-follow svg, .btn-following svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* Empty state */
        .empty-state {
            text-align: center; padding: 60px 24px;
            animation: fadeUp 0.4s ease both;
        }
        .empty-icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: var(--off-white); border: 1.5px solid var(--border);
            display: flex; align-items: center; justify-content: center; margin: 0 auto 14px;
        }
        .empty-icon svg { width: 24px; height: 24px; stroke: var(--muted); fill: none; stroke-width: 1.5; }
        .empty-title { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 700; color: var(--navy-dark); margin-bottom: 6px; }
        .empty-sub { font-size: 14px; color: var(--muted); }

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
            .person-card { padding: 14px 16px; }
            footer { padding: 14px 20px; }
            .search-btn span { display: none; }
            .search-btn { padding: 0 14px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="nav">
    <a href="feed.php?username=<?php echo $curr_us ?>" class="nav__logo">
        <svg class="nav__logo-shield" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#expsg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs>
                <linearGradient id="expsg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/>
                </linearGradient>
            </defs>
        </svg>
        <span class="nav__logo-text">Rabie<span>Safe.</span></span>
    </a>

    <div class="nav__icons">
        <a href="explore.php?curr=<?php echo $curr_us ?>" class="nav__icon-btn active" title="Explore">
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

<!-- PAGE -->
<div class="page">

    <!-- Search Bar -->
    <div class="search-wrap">
        <form class="search-form" method="POST" action="explore.php?curr=<?php echo $curr_us ?>&for=&get=search">
            <div class="search-input-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input
                    class="search-input"
                    type="text"
                    name="search_for"
                    placeholder="Search users..."
                    value="<?php echo ($get === 'search') ? htmlspecialchars($for_us) : '' ?>"
                >
            </div>
            <button type="submit" class="search-btn">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span>Search</span>
            </button>
        </form>
    </div>

    <!-- Section Header -->
    <div class="section-header">
        <?php if ($get === 'followers'): ?>
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="section-title">Followers</span>
        <?php elseif ($get === 'followings'): ?>
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="section-title">Following</span>
        <?php else: ?>
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <span class="section-title">Search Results</span>
        <?php endif; ?>
    </div>

    <!-- People List -->
    <ul class="people-list">
    <?php
        include_once 'connect.php';

        if ($get == "followings") {
            $result = mysqli_query($conn, "SELECT
                followings.following    AS 'usernamee',
                users.profile_name      AS 'profile_name',
                users.profile_picture   AS 'profile_picture',
                (
                    SELECT 1 FROM followings
                    WHERE followings.username = '$curr_us'
                    AND followings.following = usernamee
                ) AS 'isFollowing'
            FROM followings
            JOIN users ON followings.following = users.username
            WHERE followings.username = '$for_us'");

        } elseif ($get == "followers") {
            $result = mysqli_query($conn, "SELECT
                followings.username     AS 'usernamee',
                users.profile_name      AS 'profile_name',
                users.profile_picture   AS 'profile_picture',
                (
                    SELECT 1 FROM followings
                    WHERE followings.username = '$curr_us'
                    AND followings.following = usernamee
                ) AS 'isFollowing'
            FROM followings
            JOIN users ON followings.username = users.username
            WHERE followings.following = '$for_us'");

        } elseif ($get == 'search') {
            if (isset($_POST['search_for']))
                $for_us = mysqli_real_escape_string($conn, $_POST['search_for']);
            else
                $for_us = mysqli_real_escape_string($conn, $_GET['for']);

            $result = mysqli_query($conn, "SELECT
                users.username          AS 'usernamee',
                users.profile_name      AS 'profile_name',
                users.profile_picture   AS 'profile_picture',
                (
                    SELECT 1 FROM followings
                    WHERE followings.username = '$curr_us'
                    AND followings.following = usernamee
                ) AS 'isFollowing'
            FROM users
            WHERE users.username LIKE '%$for_us%'
            OR users.profile_name LIKE '%$for_us%'");
        }

        $count = 0;
        if (isset($result)) {
            while ($row = mysqli_fetch_array($result)) {
                $usernamee       = $row['usernamee'];
                $profile_name    = $row['profile_name'];
                $profile_picture = $row['profile_picture'];
                $ifFollowing     = $row['isFollowing'];
                $count++;
    ?>
        <li class="person-card">
            <a href="profile.php?curr_us=<?php echo $curr_us ?>&profile_for=<?php echo $usernamee ?>" class="person-avatar-ring">
                <div class="person-avatar-inner">
                    <img
                        class="person-avatar-img"
                        src="get_image.php?type=avatar&username=<?php echo urlencode($usernamee) ?>"
                        onerror="this.src='images/avatar.svg'"
                        alt="<?php echo htmlspecialchars($usernamee) ?>">
                </div>
            </a>

            <a href="profile.php?curr_us=<?php echo $curr_us ?>&profile_for=<?php echo $usernamee ?>" class="person-info">
                <div class="person-username-row">
                    <span class="person-username"><?php echo htmlspecialchars($usernamee) ?></span>
                    <span class="verified-badge">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </div>
                <span class="person-fullname"><?php echo htmlspecialchars($profile_name) ?></span>
            </a>

            <?php if ($curr_us != $usernamee): ?>
                <?php if ($ifFollowing == 1): ?>
                    <a href="unfollow.php?follower=<?php echo $curr_us ?>&unfollowing=<?php echo $usernamee ?>&for=<?php echo $for_us ?>&get=<?php echo $get ?>&return=explore" class="btn-following">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Following
                    </a>
                <?php else: ?>
                    <a href="follow.php?follower=<?php echo $curr_us ?>&following=<?php echo $usernamee ?>&for=<?php echo $for_us ?>&get=<?php echo $get ?>&return=explore" class="btn-follow">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        Follow
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </li>
    <?php
            }
        }

        if ($count === 0):
    ?>
        <li>
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <div class="empty-title">No users found</div>
                <div class="empty-sub">Try searching for a different name or username.</div>
            </div>
        </li>
    <?php endif; ?>
    </ul>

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

</body>
</html>