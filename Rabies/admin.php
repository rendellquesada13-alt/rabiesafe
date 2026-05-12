<?php
// admin.php — RabieSafe Admin Dashboard
// Handles: Login, Pending Post Moderation, DB Table Viewer, Analytics

session_start();

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'rabiesafe2026');

// ── Auth ──────────────────────────────────────────────────────────────────────
if (isset($_POST['admin_login'])) {
    if ($_POST['admin_user'] === ADMIN_USER && $_POST['admin_pass'] === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $login_error = 'Incorrect username or password.';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

/* ══════════════════════════════════════════════════════════════
   LOGIN PAGE
══════════════════════════════════════════════════════════════ */
if (!isset($_SESSION['admin_logged_in'])): ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--navy:#1a2e5a;--navy-dark:#111e3d;--navy-mid:#1e3568;--green:#6abf3a;--green-dk:#4ea028;--green-lt:#8dd660;--white:#ffffff;--off:#f4f7fc;--muted:#6b7fa8;--border:rgba(26,46,90,0.12);--border-green:rgba(106,191,58,0.3);--red:#e53e3e;--red-dk:#c53030}
        body{font-family:'DM Sans',sans-serif;background:var(--off);color:var(--navy);min-height:100vh;display:flex;flex-direction:column;overflow-x:hidden}
        main{flex:1;display:grid;grid-template-columns:1fr 1fr;min-height:calc(100vh - 56px)}
        .panel-left{background:linear-gradient(145deg,var(--navy-dark) 0%,var(--navy) 55%,var(--navy-mid) 100%);display:flex;flex-direction:column;justify-content:center;align-items:flex-start;padding:72px 64px;position:relative;overflow:hidden}
        .panel-left::before{content:'';position:absolute;top:-140px;right:-140px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(106,191,58,0.13) 0%,transparent 70%);pointer-events:none}
        .panel-left::after{content:'';position:absolute;bottom:-100px;left:-80px;width:320px;height:320px;border-radius:50%;background:radial-gradient(circle,rgba(106,191,58,0.07) 0%,transparent 70%);pointer-events:none}
        .brand{display:flex;align-items:center;gap:14px;margin-bottom:60px;position:relative;z-index:1}
        .brand-name{font-family:'Syne',sans-serif;font-weight:800;font-size:22px;color:var(--white)}
        .brand-name span{color:var(--green)}
        .brand-tagline{font-size:11px;color:rgba(255,255,255,0.4);letter-spacing:0.4px}
        .hero-pill{display:inline-flex;align-items:center;gap:8px;background:rgba(106,191,58,0.13);border:1px solid rgba(106,191,58,0.28);border-radius:100px;padding:5px 14px 5px 9px;margin-bottom:24px}
        .hero-pill-dot{width:7px;height:7px;border-radius:50%;background:var(--green);animation:pulse 2s ease-in-out infinite}
        .hero-pill span{font-size:11px;font-weight:600;color:var(--green-lt);letter-spacing:1.2px;text-transform:uppercase}
        .hero-heading{font-family:'Syne',sans-serif;font-size:48px;font-weight:800;line-height:1.06;letter-spacing:-1.5px;color:var(--white);margin-bottom:20px}
        .hero-heading em{font-style:normal;color:var(--green)}
        .hero-sub{font-size:15px;color:rgba(255,255,255,0.5);line-height:1.65;max-width:360px;font-weight:300}
        .dot-grid{position:absolute;bottom:56px;left:64px;display:grid;grid-template-columns:repeat(8,1fr);gap:10px;opacity:0.18;pointer-events:none}
        .dot{width:3px;height:3px;border-radius:50%;background:var(--green)}
        .panel-right{background:var(--white);display:flex;flex-direction:column;justify-content:center;padding:72px 64px;position:relative}
        .panel-right::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--navy) 0%,var(--green) 100%)}
        .form-card{max-width:380px;width:100%;margin:0 auto}
        .admin-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(229,62,62,0.08);border:1px solid rgba(229,62,62,0.2);border-radius:100px;padding:4px 12px;margin-bottom:20px;font-size:11px;font-weight:700;color:var(--red-dk);letter-spacing:0.8px;text-transform:uppercase}
        .admin-badge-dot{width:6px;height:6px;border-radius:50%;background:var(--red);animation:pulse 1.5s ease-in-out infinite}
        .form-eyebrow{font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--green-dk);margin-bottom:10px}
        .form-title{font-family:'Syne',sans-serif;font-size:30px;font-weight:800;letter-spacing:-1px;color:var(--navy-dark);margin-bottom:8px}
        .form-subtitle{font-size:14px;color:var(--muted);margin-bottom:36px}
        .input-group{margin-bottom:16px}
        .input-label{display:block;font-size:11px;font-weight:600;letter-spacing:0.6px;color:var(--navy);margin-bottom:7px;text-transform:uppercase}
        .input-wrapper{position:relative}
        .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:var(--muted);pointer-events:none;transition:stroke 0.2s;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .input-wrapper:focus-within .input-icon{stroke:var(--navy)}
        input[type="text"],input[type="password"]{width:100%;padding:13px 16px 13px 44px;background:var(--off);border:1.5px solid var(--border);border-radius:10px;color:var(--navy-dark);font-family:'DM Sans',sans-serif;font-size:15px;outline:none;transition:border-color 0.2s,box-shadow 0.2s}
        input[type="text"]:focus,input[type="password"]:focus{border-color:var(--navy);background:var(--white);box-shadow:0 0 0 3px rgba(26,46,90,0.07)}
        input::placeholder{color:#aab5cc;font-weight:300}
        .toggle-password{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);display:flex;align-items:center;padding:4px;transition:color 0.2s}
        .toggle-password:hover{color:var(--navy)}
        .toggle-password svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .error{background:rgba(229,62,62,0.07);border:1px solid rgba(229,62,62,0.22);color:var(--red-dk);border-radius:10px;padding:11px 14px;font-size:13px;margin-bottom:18px;display:flex;align-items:center;gap:8px}
        .btn-login{width:100%;padding:14px;background:linear-gradient(135deg,var(--navy-dark) 0%,var(--navy-mid) 100%);color:var(--white);border:none;border-radius:10px;font-family:'Syne',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:transform 0.15s,box-shadow 0.2s;position:relative;overflow:hidden}
        .btn-login::before{content:'';position:absolute;bottom:0;left:0;right:0;height:2.5px;background:var(--green);transform:scaleX(0);transition:transform 0.3s}
        .btn-login:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(26,46,90,0.28)}
        .btn-login:hover::before{transform:scaleX(1)}
        footer{background:var(--white);border-top:1px solid var(--border);padding:14px 64px;display:flex;justify-content:space-between;align-items:center}
        .footer-links{display:flex;gap:20px;list-style:none}
        .footer-links a{font-size:11px;color:var(--muted);text-decoration:none}
        .footer-copy{font-size:11px;color:var(--muted)}
        @keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
        @keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.5;transform:scale(0.8)}}
        @media(max-width:900px){main{grid-template-columns:1fr}.panel-left{display:none}.panel-right{padding:48px 28px}footer{padding:14px 28px}}
    </style>
</head>
<body>
<main>
    <div class="panel-left">
        <div class="brand">
            <svg width="46" height="46" viewBox="0 0 44 50" fill="none">
                <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#sg)" stroke="rgba(255,255,255,0.15)" stroke-width="1"/>
                <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="white" opacity="0.9"/>
                <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="white" opacity="0.45"/>
                <defs><linearGradient id="sg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#1a2e5a"/></linearGradient></defs>
            </svg>
            <div>
                <div class="brand-name">Rabie<span>Safe.</span></div>
                <div class="brand-tagline">Protecting Our Community</div>
            </div>
        </div>
        <div>
            <div class="hero-pill"><div class="hero-pill-dot"></div><span>Admin Portal</span></div>
            <h1 class="hero-heading">Moderation<br>Control<br><em>Panel.</em></h1>
            <p class="hero-sub">Review pending posts, manage users, and monitor rabies sighting reports across your community.</p>
        </div>
        <div class="dot-grid"><?php for($i=0;$i<24;$i++) echo '<div class="dot"></div>'; ?></div>
    </div>
    <div class="panel-right">
        <div class="form-card">
            <div class="admin-badge"><span class="admin-badge-dot"></span>Restricted Access</div>
            <div class="form-eyebrow">Admin only</div>
            <h2 class="form-title">Sign in to Admin</h2>
            <p class="form-subtitle">RabieSafe Moderation Dashboard</p>
            <?php if(!empty($login_error)): ?>
            <div class="error">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <?php echo htmlspecialchars($login_error) ?>
            </div>
            <?php endif; ?>
            <form method="post">
                <div class="input-group">
                    <label class="input-label">Username</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" name="admin_user" placeholder="Enter admin username" required>
                    </div>
                </div>
                <div class="input-group" style="margin-bottom:24px;">
                    <label class="input-label">Password</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="ap" name="admin_pass" placeholder="Enter password" required>
                        <button type="button" class="toggle-password" onclick="togglePw()" aria-label="Toggle">
                            <svg id="pw-icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" name="admin_login" class="btn-login">Access Dashboard →</button>
            </form>
        </div>
    </div>
</main>
<footer>
    <ul class="footer-links"><li><a href="#">About</a></li><li><a href="#">Privacy</a></li><li><a href="#">Terms</a></li></ul>
    <span class="footer-copy">© 2026 RabieSafe</span>
</footer>
<script>
function togglePw(){const i=document.getElementById('ap'),c=document.getElementById('pw-icon'),h=i.type==='password';i.type=h?'text':'password';c.innerHTML=h?'<line x1="1" y1="1" x2="23" y2="23"/><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>':'<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';}
</script>
</body>
</html>
<?php exit; endif;

/* ══════════════════════════════════════════════════════════════
   ADMIN DASHBOARD — main interface (logged in)
══════════════════════════════════════════════════════════════ */
include_once 'connect.php';

// ── Safe query helper — returns 0 instead of crashing ────────────────────────
function db_count($conn, $sql) {
    $res = mysqli_query($conn, $sql);
    if (!$res) return 0;
    $row = mysqli_fetch_assoc($res);
    return $row ? (int)$row['c'] : 0;
}
function col_exists($conn, $table, $col) {
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$col'");
    return $res && mysqli_num_rows($res) > 0;
}
// Check which columns exist BEFORE any queries run
$has_status      = col_exists($conn, 'posts', 'status');
$has_deleted     = col_exists($conn, 'posts', 'is_deleted');
$has_user_status = col_exists($conn, 'users', 'status');

// ── Handle moderation actions ────────────────────────────────────────────────
$msg = ''; $msg_type = 'success';

// Helper: fully delete a post and all related data
function delete_post_cascade($conn, $pid) {
    mysqli_query($conn, "DELETE FROM post_images WHERE post_id=$pid");
    mysqli_query($conn, "DELETE FROM likes WHERE post_id=$pid");
    mysqli_query($conn, "DELETE FROM comments WHERE post_id=$pid");
    // Decrement user post count
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT username FROM posts WHERE post_id=$pid LIMIT 1"));
    if ($row) {
        $u = mysqli_real_escape_string($conn, $row['username']);
        mysqli_query($conn, "UPDATE users SET posts = GREATEST(0, posts-1) WHERE username='$u'");
    }
    mysqli_query($conn, "DELETE FROM posts WHERE post_id=$pid");
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $pid    = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;
    $ret    = isset($_GET['view']) ? $_GET['view'] : 'dashboard';

    // ── set_action must be first in the chain ─────────────────
    if ($action === 'set_action' && $pid > 0 && isset($_GET['val'])) {
        $av = $_GET['val'];
        if (in_array($av, ['none','treated','dead'])) {
            $av_safe = mysqli_real_escape_string($conn, $av);
            $ac_col = mysqli_query($conn, "SHOW COLUMNS FROM `posts` LIKE 'action_taken'");
            if ($ac_col && mysqli_num_rows($ac_col) > 0) {
                mysqli_query($conn, "UPDATE posts SET action_taken='$av_safe' WHERE post_id=$pid");
                $labels = ['none'=>'No action','treated'=>'Being Treated','dead'=>'Deceased'];
                $msg = "Post #$pid action updated to: <strong>" . htmlspecialchars($labels[$av]) . "</strong>.";
                $msg_type = 'success';
            }
        }
    }
    // ── Post actions ──────────────────────────────────────────
    elseif ($action === 'approve' && $pid > 0) {
        if ($has_status)
            mysqli_query($conn, "UPDATE posts SET status='approved'" . ($has_deleted ? ", is_deleted=0" : "") . " WHERE post_id=$pid");
        $msg = "Post #$pid has been <strong>approved</strong> and is now live on the feed.";
        $msg_type = 'success';
    }
    elseif ($action === 'reject' && $pid > 0) {
        if ($has_deleted && $has_status)
            mysqli_query($conn, "UPDATE posts SET is_deleted=1, status='rejected' WHERE post_id=$pid");
        elseif ($has_status)
            mysqli_query($conn, "UPDATE posts SET status='rejected' WHERE post_id=$pid");
        else
            delete_post_cascade($conn, $pid);
        $msg = "Post #$pid has been <strong>rejected</strong> and hidden from the feed.";
        $msg_type = 'danger';
    }
    elseif ($action === 'delete_post' && $pid > 0) {
        delete_post_cascade($conn, $pid);
        $msg = "Post #$pid and all its images, likes, and comments have been <strong>permanently deleted</strong>.";
        $msg_type = 'danger';
    }
    // ── Post images ───────────────────────────────────────────
    elseif ($action === 'delete_image' && isset($_GET['img_id'])) {
        $iid = intval($_GET['img_id']);
        mysqli_query($conn, "DELETE FROM post_images WHERE id=$iid");
        $msg = "Image #$iid has been deleted.";
        $msg_type = 'danger';
    }
    // ── Likes ─────────────────────────────────────────────────
    elseif ($action === 'delete_like' && isset($_GET['liker'], $_GET['lpid'])) {
        $liker = mysqli_real_escape_string($conn, $_GET['liker']);
        $lpid  = intval($_GET['lpid']);
        mysqli_query($conn, "DELETE FROM likes WHERE likername='$liker' AND post_id=$lpid");
        mysqli_query($conn, "UPDATE posts SET likes=GREATEST(0,likes-1) WHERE post_id=$lpid");
        $msg = "Like removed.";
        $msg_type = 'danger';
    }
    // ── Comments ──────────────────────────────────────────────
    elseif ($action === 'delete_comment' && isset($_GET['cid'])) {
        $cid = intval($_GET['cid']);
        $crow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT post_id FROM comments WHERE comment_id=$cid LIMIT 1"));
        if ($crow) mysqli_query($conn, "UPDATE posts SET comments=GREATEST(0,comments-1) WHERE post_id=" . intval($crow['post_id']));
        mysqli_query($conn, "DELETE FROM comments WHERE comment_id=$cid");
        $msg = "Comment #$cid deleted.";
        $msg_type = 'danger';
    }
    // ── Users ─────────────────────────────────────────────────
    elseif ($action === 'approve_user' && !empty($_GET['username'])) {
        $uname = mysqli_real_escape_string($conn, $_GET['username']);
        mysqli_query($conn, "UPDATE users SET status='active' WHERE username='$uname'");
        $msg = "User <strong>" . htmlspecialchars($uname) . "</strong> has been approved and can now log in.";
        $msg_type = 'success';
    }
    elseif ($action === 'reject_user' && !empty($_GET['username'])) {
        $uname = mysqli_real_escape_string($conn, $_GET['username']);
        $res = mysqli_query($conn, "SELECT post_id FROM posts WHERE username='$uname'");
        while ($pr = mysqli_fetch_assoc($res)) delete_post_cascade($conn, $pr['post_id']);
        mysqli_query($conn, "DELETE FROM followings WHERE username='$uname' OR following='$uname'");
        mysqli_query($conn, "DELETE FROM likes WHERE likername='$uname'");
        mysqli_query($conn, "DELETE FROM comments WHERE commentername='$uname'");
        mysqli_query($conn, "DELETE FROM users WHERE username='$uname'");
        $msg = "User <strong>" . htmlspecialchars($uname) . "</strong> and all their data have been permanently removed.";
        $msg_type = 'danger';
    }
    elseif ($action === 'delete_user' && !empty($_GET['username'])) {
        $uname = mysqli_real_escape_string($conn, $_GET['username']);
        $res = mysqli_query($conn, "SELECT post_id FROM posts WHERE username='$uname'");
        while ($pr = mysqli_fetch_assoc($res)) delete_post_cascade($conn, $pr['post_id']);
        mysqli_query($conn, "DELETE FROM followings WHERE username='$uname' OR following='$uname'");
        mysqli_query($conn, "DELETE FROM likes WHERE likername='$uname'");
        mysqli_query($conn, "DELETE FROM comments WHERE commentername='$uname'");
        mysqli_query($conn, "DELETE FROM users WHERE username='$uname'");
        $msg = "User <strong>" . htmlspecialchars($uname) . "</strong> permanently deleted.";
        $msg_type = 'danger';
    }
}

// ── DB Table viewer actions ──────────────────────────────────────────────────
$valid_tables = ['users','posts','post_images','followings','comments'];
$table   = (isset($_GET['table']) && in_array($_GET['table'], $valid_tables)) ? $_GET['table'] : 'users';
$search  = isset($_GET['search']) ? trim($_GET['search']) : '';
$page    = isset($_GET['page'])   ? max(1, intval($_GET['page'])) : 1;
$per_page = 25;

if (isset($_GET['delete_row'], $_GET['pk_col'], $_GET['pk_val'])) {
    $t_safe  = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $pk_safe = preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['pk_col']);
    $pv_safe = mysqli_real_escape_string($conn, $_GET['pk_val']);
    if ($t_safe && $pk_safe && $pv_safe !== '') {
        if ($t_safe === 'posts') {
            delete_post_cascade($conn, intval($pv_safe));
        } elseif ($t_safe === 'users') {
            $res2 = mysqli_query($conn, "SELECT post_id FROM posts WHERE username='$pv_safe'");
            while ($pr2 = mysqli_fetch_assoc($res2)) delete_post_cascade($conn, $pr2['post_id']);
            mysqli_query($conn, "DELETE FROM followings WHERE username='$pv_safe' OR following='$pv_safe'");
            mysqli_query($conn, "DELETE FROM likes WHERE likername='$pv_safe'");
            mysqli_query($conn, "DELETE FROM comments WHERE commentername='$pv_safe'");
            mysqli_query($conn, "DELETE FROM users WHERE username='$pv_safe'");
        } elseif ($t_safe === 'post_images') {
            mysqli_query($conn, "DELETE FROM `post_images` WHERE `$pk_safe`='$pv_safe'");
        } elseif ($t_safe === 'comments') {
            $cid2 = intval($pv_safe);
            $crow2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT post_id FROM comments WHERE comment_id=$cid2 LIMIT 1"));
            if ($crow2) mysqli_query($conn, "UPDATE posts SET comments=GREATEST(0,comments-1) WHERE post_id=" . intval($crow2['post_id']));
            mysqli_query($conn, "DELETE FROM comments WHERE comment_id=$cid2");
        } else {
            mysqli_query($conn, "DELETE FROM `$t_safe` WHERE `$pk_safe`='$pv_safe'");
        }
        $msg = "Row deleted from <strong>$t_safe</strong>.";
        $msg_type = 'danger';
    }
}

// ── Fetch analytics stats ────────────────────────────────────────────────────
if ($has_status && $has_deleted) {
    $stat_total_posts  = db_count($conn, "SELECT COUNT(*) AS c FROM posts WHERE is_deleted=0");
    $stat_approved     = db_count($conn, "SELECT COUNT(*) AS c FROM posts WHERE status='approved' AND is_deleted=0");
    $stat_pending      = db_count($conn, "SELECT COUNT(*) AS c FROM posts WHERE status='pending' AND is_deleted=0");
    $stat_deleted      = db_count($conn, "SELECT COUNT(*) AS c FROM posts WHERE is_deleted=1");
} elseif ($has_status) {
    $stat_total_posts  = db_count($conn, "SELECT COUNT(*) AS c FROM posts");
    $stat_approved     = db_count($conn, "SELECT COUNT(*) AS c FROM posts WHERE status='approved'");
    $stat_pending      = db_count($conn, "SELECT COUNT(*) AS c FROM posts WHERE status='pending'");
    $stat_deleted      = 0;
} else {
    $stat_total_posts  = db_count($conn, "SELECT COUNT(*) AS c FROM posts");
    $stat_approved     = $stat_total_posts;
    $stat_pending      = 0;
    $stat_deleted      = 0;
}
$stat_total_users   = db_count($conn, "SELECT COUNT(*) AS c FROM users");
$stat_pending_users = $has_user_status ? db_count($conn, "SELECT COUNT(*) AS c FROM users WHERE status='pending'") : 0;
$stat_comments      = db_count($conn, "SELECT COUNT(*) AS c FROM comments");
$stat_likes         = db_count($conn, "SELECT COUNT(*) AS c FROM likes");

// Monthly trend (last 6 months)
$monthly_data = [];
for ($m = 5; $m >= 0; $m--) {
    $label = date('M', strtotime("-$m months"));
    $yr    = date('Y', strtotime("-$m months"));
    $mo    = date('m', strtotime("-$m months"));
    $mq  = $has_deleted
        ? "SELECT COUNT(*) AS c FROM posts WHERE YEAR(time_stamp)=$yr AND MONTH(time_stamp)=$mo AND is_deleted=0"
        : "SELECT COUNT(*) AS c FROM posts WHERE YEAR(time_stamp)=$yr AND MONTH(time_stamp)=$mo";
    $cnt = db_count($conn, $mq);
    $monthly_data[] = ['label' => $label, 'count' => (int)$cnt];
}

// ── Current view mode ────────────────────────────────────────────────────────
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard'; // dashboard | pending | pending_users | manage_users | db

// ── Pending posts ─────────────────────────────────────────────────────────────
$pending_posts = [];
if ($view === 'pending' && $has_status) {
    $pending_where = $has_deleted ? "WHERE p.status='pending' AND p.is_deleted=0" : "WHERE p.status='pending'";
    $pp = mysqli_query($conn,
        "SELECT p.post_id, p.username, p.description, p.location, p.symptoms_text,
                p.time_stamp
         FROM posts p
         $pending_where
         GROUP BY p.post_id
         ORDER BY p.time_stamp ASC"
    );
    if ($pp) while ($r = mysqli_fetch_assoc($pp)) $pending_posts[] = $r;
}

// ── Pending users ─────────────────────────────────────────────────────────────
$pending_users = [];
if ($view === 'pending_users') {
    $pu = $has_user_status ? mysqli_query($conn, "SELECT username, profile_name, email, bio FROM users WHERE status='pending' ORDER BY username") : false;
    if ($pu) while ($r = mysqli_fetch_assoc($pu)) $pending_users[] = $r;
}

// ── DB table view ─────────────────────────────────────────────────────────────
// Detect the actual PK column name for post_images (could be 'id' or 'image_id')
$pi_pk = 'id';
$pi_cols = mysqli_query($conn, "SHOW COLUMNS FROM `post_images`");
while ($pi_col = mysqli_fetch_assoc($pi_cols)) {
    if ($pi_col['Key'] === 'PRI') { $pi_pk = $pi_col['Field']; break; }
}
$pk_map = ['users'=>'username','posts'=>'post_id','post_images'=>$pi_pk,'followings'=>'username','comments'=>'comment_id'];
$pk = $pk_map[$table] ?? 'id';

$cols_res  = mysqli_query($conn, "SHOW COLUMNS FROM `$table`");
$columns   = []; $col_types = [];
while ($c = mysqli_fetch_assoc($cols_res)) {
    $columns[] = $c['Field'];
    $col_types[$c['Field']] = strtolower($c['Type']);
}

$where = '';
if (!empty($search)) {
    $ss = mysqli_real_escape_string($conn, $search);
    $cl = [];
    foreach ($columns as $col) {
        if (strpos($col_types[$col], 'blob') === false)
            $cl[] = "`$col` LIKE '%$ss%'";
    }
    if ($cl) $where = 'WHERE ' . implode(' OR ', $cl);
}

// For posts table, always hide hard-deleted rows in DB view
if ($table === 'posts' && $has_deleted) {
    $where = empty($where) ? 'WHERE is_deleted=0' : $where . ' AND is_deleted=0';
}

$total_rows  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$table` $where"))['c'];
$total_pages = max(1, ceil($total_rows / $per_page));
$page        = min($page, $total_pages);
$offset      = ($page - 1) * $per_page;
$rows_res    = mysqli_query($conn, "SELECT * FROM `$table` $where LIMIT $per_page OFFSET $offset");

$counts = [];
foreach ($valid_tables as $t) {
    $cr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$t`"));
    $counts[$t] = $cr['c'];
}

$table_icons = [
    'users'       => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
    'posts'       => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>',
    'post_images' => '<rect x="2" y="2" width="9" height="9" rx="1"/><rect x="13" y="2" width="9" height="9" rx="1"/><rect x="2" y="13" width="9" height="9" rx="1"/><rect x="13" y="13" width="9" height="9" rx="1"/>',
    'followings'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    'comments'    => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --navy:#1a2e5a;--navy-dark:#111e3d;--navy-mid:#1e3568;
            --green:#6abf3a;--green-dk:#4ea028;--green-lt:#dcfce7;
            --white:#ffffff;--off:#f4f7fc;--muted:#6b7fa8;
            --border:rgba(26,46,90,0.11);--shadow:0 2px 16px rgba(26,46,90,0.07);
            --red:#e53e3e;--red-dk:#c53030;--red-lt:#fff0f0;
            --orange:#dd6b20;--orange-lt:#fff7ed;
            --mono:'JetBrains Mono',monospace;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--off);color:var(--navy);min-height:100vh;display:flex;flex-direction:column}

        /* ── TOPBAR ── */
        .topbar{background:var(--white);border-bottom:1px solid var(--border);box-shadow:0 1px 12px rgba(26,46,90,0.06);height:60px;display:flex;align-items:center;padding:0 24px;gap:12px;position:sticky;top:0;z-index:200}
        .topbar__logo{display:flex;align-items:center;gap:10px;text-decoration:none}
        .topbar__logo svg{width:28px;height:28px}
        .topbar__logo-name{font-family:'Syne',sans-serif;font-weight:800;font-size:17px;color:var(--navy);letter-spacing:-0.3px}
        .topbar__logo-name span{color:var(--green)}
        .topbar__sep{width:1px;height:20px;background:var(--border)}
        .topbar__title{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;color:var(--navy)}
        .topbar__badge{background:rgba(229,62,62,0.09);color:var(--red-dk);border:1px solid rgba(229,62,62,0.22);border-radius:6px;padding:3px 9px;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase}
        .topbar__right{margin-left:auto;display:flex;align-items:center;gap:8px}
        .nav-btn{display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;border:1.5px solid var(--border);background:var(--off);color:var(--muted);font-size:12px;font-weight:600;text-decoration:none;cursor:pointer;transition:all 0.2s;font-family:'DM Sans',sans-serif}
        .nav-btn svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .nav-btn:hover{border-color:var(--navy);color:var(--navy);background:var(--white)}
        .nav-btn--logout:hover{border-color:var(--red);color:var(--red)}
        .nav-btn--export{border-color:rgba(106,191,58,0.4);color:var(--green-dk);background:rgba(106,191,58,0.07)}
        .nav-btn--export:hover{border-color:var(--green-dk);background:rgba(106,191,58,0.15);color:var(--green-dk)}

        /* ── SHELL ── */
        .shell{display:flex;flex:1;overflow:hidden}

        /* ── SIDEBAR ── */
        .sidebar{width:220px;flex-shrink:0;background:var(--white);border-right:1px solid var(--border);padding:18px 10px 32px;display:flex;flex-direction:column;gap:2px;position:sticky;top:60px;height:calc(100vh - 60px);overflow-y:auto}
        .sidebar__section{font-family:'Syne',sans-serif;font-size:10px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:var(--muted);padding:10px 12px 6px}
        .sidebar__item{display:flex;align-items:center;justify-content:space-between;padding:9px 12px;border-radius:10px;text-decoration:none;color:var(--muted);font-size:13px;font-weight:500;gap:8px;transition:all 0.18s}
        .sidebar__item:hover{background:var(--off);color:var(--navy)}
        .sidebar__item.active{background:linear-gradient(135deg,var(--navy-dark),var(--navy-mid));color:#fff;box-shadow:0 4px 14px rgba(26,46,90,0.22)}
        .sidebar__left{display:flex;align-items:center;gap:9px}
        .sidebar__left svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
        .sidebar__cnt{font-family:'Syne',sans-serif;font-size:10px;font-weight:700;background:rgba(26,46,90,0.07);color:var(--muted);border-radius:100px;padding:1px 8px;min-width:26px;text-align:center;transition:all 0.18s}
        .sidebar__item.active .sidebar__cnt{background:rgba(255,255,255,0.18);color:#fff}
        .sidebar__cnt.alert{background:rgba(229,62,62,0.12);color:var(--red-dk)}
        .sidebar__divider{height:1px;background:var(--border);margin:8px 12px}

        /* ── MAIN ── */
        .main{flex:1;padding:28px 28px 60px;overflow-x:auto;min-width:0}

        /* ── PAGE HEADER ── */
        .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
        .page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:800;letter-spacing:-0.5px;color:var(--navy-dark);display:flex;align-items:center;gap:10px}
        .page-title svg{width:20px;height:20px;stroke:var(--navy-mid);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

        /* ── MESSAGE ── */
        .msg{padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;animation:fadeUp 0.3s ease both}
        .msg svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
        .msg--success{background:#f0fdf4;border:1px solid #86efac;color:#166534}
        .msg--danger{background:var(--red-lt);border:1px solid #fca5a5;color:#991b1b}
        .msg--warning{background:var(--orange-lt);border:1px solid #fed7aa;color:#9a3412}

        /* ── STAT CARDS ── */
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:24px}
        .stat-card{background:var(--white);border-radius:14px;border:1px solid var(--border);box-shadow:var(--shadow);padding:18px 20px;display:flex;flex-direction:column;gap:6px;transition:transform 0.15s,box-shadow 0.2s}
        .stat-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(26,46,90,0.1)}
        .stat-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:6px}
        .stat-icon svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .stat-icon--navy{background:rgba(26,46,90,0.07);color:var(--navy-mid)}
        .stat-icon--green{background:rgba(106,191,58,0.1);color:var(--green-dk)}
        .stat-icon--orange{background:rgba(221,107,32,0.1);color:var(--orange)}
        .stat-icon--red{background:rgba(229,62,62,0.08);color:var(--red-dk)}
        .stat-value{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;letter-spacing:-1px;color:var(--navy-dark);line-height:1}
        .stat-label{font-size:12px;color:var(--muted);font-weight:500}
        .stat-sub{font-size:11px;color:var(--muted);margin-top:2px}

        /* ── CHARTS ROW ── */
        .charts-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px}
        .chart-card{background:var(--white);border-radius:14px;border:1px solid var(--border);box-shadow:var(--shadow);padding:20px}
        .chart-title{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;color:var(--navy-dark);margin-bottom:16px;display:flex;align-items:center;gap:8px}
        .chart-title svg{width:15px;height:15px;stroke:var(--muted);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .chart-wrap{position:relative;height:220px}
        @media(max-width:800px){.charts-row{grid-template-columns:1fr}}

        /* ── PENDING PANEL ── */
        .pending-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px}
        .pending-card{background:var(--white);border-radius:14px;border:1px solid var(--border);box-shadow:var(--shadow);overflow:hidden;animation:fadeUp 0.3s ease both;transition:box-shadow 0.2s,transform 0.2s}
        .pending-card:hover{box-shadow:0 8px 28px rgba(26,46,90,0.12);transform:translateY(-2px)}
        .pending-img{width:100%;height:200px;object-fit:cover;background:#e8edf5;display:block}
        .pending-img-placeholder{width:100%;height:200px;background:linear-gradient(135deg,#e8edf5,#d0d8e8);display:flex;align-items:center;justify-content:center}
        .pending-img-placeholder svg{width:40px;height:40px;stroke:#a0aec0;fill:none;stroke-width:1.5}
        .pending-body{padding:16px}
        .pending-meta{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
        .pending-user{display:flex;align-items:center;gap:8px}
        .pending-avatar{width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid var(--border)}
        .pending-username{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;color:var(--navy-dark)}
        .pending-time{font-size:11px;color:var(--muted)}
        .pending-badge{display:inline-flex;align-items:center;gap:5px;background:var(--orange-lt);border:1px solid #fed7aa;border-radius:100px;padding:3px 10px;font-size:10px;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:0.5px}
        .pending-badge-dot{width:5px;height:5px;border-radius:50%;background:var(--orange);animation:pulse 1.5s ease-in-out infinite}
        .pending-desc{font-size:13px;color:var(--navy);line-height:1.55;margin-bottom:8px}
        .pending-location{display:flex;align-items:center;gap:5px;font-size:12px;color:var(--muted);margin-bottom:10px}
        .pending-location svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
        .pending-symptoms{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px}
        .pending-sym{display:inline-flex;align-items:center;background:rgba(229,62,62,0.07);border:1px solid rgba(229,62,62,0.18);border-radius:100px;padding:2px 9px;font-size:11px;color:#c53030;font-weight:500}

        /* Action taken update row */
        .action-row { display: flex; gap: 6px; margin-bottom: 10px; flex-wrap: wrap; }
        .action-row-label { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.8px; width: 100%; margin-bottom: 2px; }
        .btn-action {
            flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px;
            padding: 7px 10px; border-radius: 8px; border: 1.5px solid var(--border);
            font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 700;
            cursor: pointer; text-decoration: none; color: var(--muted);
            background: var(--off); transition: all 0.18s;
        }
        .btn-action svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .btn-action:hover { border-color: var(--navy); color: var(--navy); }
        .btn-action--treated { border-color: rgba(106,191,58,0.35); color: #2d7a0a; background: rgba(106,191,58,0.06); }
        .btn-action--treated:hover { background: rgba(106,191,58,0.14); }
        .btn-action--dead { border-color: rgba(107,127,168,0.35); color: var(--muted); background: rgba(107,127,168,0.06); }
        .btn-action--dead:hover { background: rgba(107,127,168,0.14); }
        .ai-section{background:linear-gradient(135deg,rgba(26,46,90,0.03),rgba(106,191,58,0.03));border:1px solid var(--border);border-radius:10px;padding:12px 14px;margin-bottom:12px}
        .ai-header{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px}
        .ai-label{display:flex;align-items:center;gap:6px;font-family:'Syne',sans-serif;font-size:11px;font-weight:700;color:var(--navy-mid);text-transform:uppercase;letter-spacing:0.8px}
        .ai-label svg{width:13px;height:13px;stroke:var(--green-dk);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .ai-analyze-btn{display:flex;align-items:center;gap:5px;padding:5px 11px;background:var(--navy);color:white;border:none;border-radius:7px;font-family:'Syne',sans-serif;font-size:11px;font-weight:700;cursor:pointer;transition:background 0.2s}
        .ai-analyze-btn:hover{background:var(--navy-mid)}
        .ai-analyze-btn svg{width:12px;height:12px;stroke:white;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .ai-result{font-size:12px;color:var(--navy);line-height:1.55;display:none}
        .ai-result.visible{display:block}
        .ai-verdict{display:inline-flex;align-items:center;gap:5px;border-radius:100px;padding:3px 10px;font-family:'Syne',sans-serif;font-size:11px;font-weight:700;margin-bottom:6px}
        .ai-verdict--yes{background:rgba(229,62,62,0.1);color:var(--red-dk);border:1px solid rgba(229,62,62,0.25)}
        .ai-verdict--no{background:rgba(106,191,58,0.1);color:var(--green-dk);border:1px solid rgba(106,191,58,0.25)}
        .ai-verdict--unclear{background:var(--orange-lt);color:var(--orange);border:1px solid #fed7aa}
        .ai-loading{display:none;align-items:center;gap:6px;font-size:12px;color:var(--muted)}
        .ai-loading.visible{display:flex}
        .ai-spinner{width:14px;height:14px;border:2px solid var(--border);border-top-color:var(--navy);border-radius:50%;animation:spin 0.7s linear infinite}
        @keyframes spin{to{transform:rotate(360deg)}}

        .pending-actions{display:flex;gap:8px}
        .btn-approve{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 12px;background:linear-gradient(135deg,#166534,#15803d);color:#fff;border:none;border-radius:9px;font-family:'Syne',sans-serif;font-size:12px;font-weight:700;cursor:pointer;text-decoration:none;transition:opacity 0.2s,transform 0.15s}
        .btn-approve:hover{opacity:0.9;transform:translateY(-1px)}
        .btn-approve svg{width:13px;height:13px;stroke:white;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
        .btn-reject{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 12px;background:rgba(229,62,62,0.08);color:var(--red-dk);border:1.5px solid rgba(229,62,62,0.2);border-radius:9px;font-family:'Syne',sans-serif;font-size:12px;font-weight:700;cursor:pointer;text-decoration:none;transition:background 0.2s,transform 0.15s}
        .btn-reject:hover{background:rgba(229,62,62,0.15);transform:translateY(-1px)}
        .btn-reject svg{width:13px;height:13px;stroke:var(--red-dk);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

        /* ── DB TABLE ── */
        .toolbar{display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap}
        .toolbar__title{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;color:var(--navy-dark);display:flex;align-items:center;gap:8px}
        .toolbar__title code{font-family:var(--mono);font-size:14px;background:var(--off);border:1.5px solid var(--border);border-radius:7px;padding:2px 10px;color:var(--green-dk)}
        .row-badge{background:var(--off);border:1.5px solid var(--border);border-radius:100px;padding:4px 13px;font-size:12px;color:var(--muted)}
        .row-badge strong{font-family:'Syne',sans-serif;font-weight:700;color:var(--navy)}
        .search-form{display:flex;align-items:center;gap:8px;margin-left:auto}
        .search-input{padding:9px 14px;border:1.5px solid var(--border);border-radius:10px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--navy);background:var(--white);outline:none;width:210px;transition:border-color 0.2s,box-shadow 0.2s}
        .search-input:focus{border-color:var(--navy);box-shadow:0 0 0 3px rgba(26,46,90,0.07)}
        .search-input::placeholder{color:var(--muted);font-weight:300}
        .btn-search{padding:9px 18px;border-radius:10px;border:none;background:linear-gradient(135deg,var(--navy-dark),var(--navy-mid));color:#fff;font-family:'Syne',sans-serif;font-size:12px;font-weight:700;cursor:pointer;transition:transform 0.15s}
        .btn-search:hover{transform:translateY(-1px)}
        .btn-clear{padding:9px 13px;border-radius:10px;border:1.5px solid var(--border);background:var(--white);color:var(--muted);font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;transition:all 0.2s}
        .btn-clear:hover{border-color:var(--red);color:var(--red)}
        .table-card{background:var(--white);border-radius:16px;border:1px solid var(--border);box-shadow:var(--shadow);overflow:hidden}
        .db-table{width:100%;border-collapse:collapse;font-size:13px}
        .db-table thead{background:var(--off)}
        .db-table th{font-family:'Syne',sans-serif;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.9px;color:var(--muted);padding:12px 16px;text-align:left;border-bottom:2px solid var(--border);white-space:nowrap}
        .db-table td{padding:11px 16px;border-bottom:1px solid var(--border);vertical-align:middle}
        .db-table tr:last-child td{border-bottom:none}
        .db-table tr:hover td{background:rgba(26,46,90,0.013)}
        .cv{font-family:var(--mono);font-size:12px;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;max-width:200px}
        .cv-pk{font-family:var(--mono);font-size:12px;font-weight:600;color:var(--navy-dark)}
        .cv-null{color:#bbc5d8;font-style:italic;font-size:12px}
        .cv-blob{display:inline-flex;align-items:center;gap:4px;background:rgba(106,191,58,0.09);border:1px solid rgba(106,191,58,0.22);color:var(--green-dk);border-radius:6px;padding:2px 8px;font-family:'Syne',sans-serif;font-size:10px;font-weight:700}
        .cv-blob svg{width:10px;height:10px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .cv-status{display:inline-block;border-radius:100px;padding:2px 10px;font-family:'Syne',sans-serif;font-size:11px;font-weight:700}
        .cv-status.active,.cv-status.approved{background:rgba(106,191,58,0.11);color:var(--green-dk)}
        .cv-status.pending{background:rgba(221,107,32,0.11);color:#c05621}
        .btn-del{padding:5px 11px;border-radius:7px;border:none;cursor:pointer;background:rgba(229,62,62,0.07);color:var(--red-dk);font-family:'Syne',sans-serif;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;transition:background 0.18s;text-decoration:none;white-space:nowrap}
        .btn-del:hover{background:rgba(229,62,62,0.16)}
        .btn-del svg{width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
        .pager{display:flex;align-items:center;gap:6px;padding:14px 18px;border-top:1px solid var(--border);flex-wrap:wrap}
        .pager-info{font-size:12px;color:var(--muted);margin-right:auto}
        .pager-btn{min-width:32px;height:32px;padding:0 9px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);color:var(--muted);font-family:'Syne',sans-serif;font-size:12px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;transition:all 0.18s}
        .pager-btn:hover{border-color:var(--navy);color:var(--navy)}
        .pager-btn.on{background:var(--navy);color:#fff;border-color:var(--navy)}
        .pager-btn.off{opacity:0.3;pointer-events:none}
        .empty{text-align:center;padding:60px 24px;color:var(--muted)}
        .empty-emoji{font-size:38px;margin-bottom:12px}
        .empty strong{display:block;font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:var(--navy-dark);margin-bottom:5px}
        footer{background:var(--white);border-top:1px solid var(--border);padding:14px 28px;display:flex;justify-content:space-between;align-items:center}
        .footer-links{display:flex;gap:18px;list-style:none}
        .footer-links a{font-size:11px;color:var(--muted);text-decoration:none}
        .footer-links a:hover{color:var(--navy)}
        .footer-copy{font-size:11px;color:var(--muted)}
        @keyframes fadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
        @keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.5;transform:scale(0.8)}}
        @media(max-width:768px){.sidebar{display:none}.main{padding:18px 14px 40px}}
    </style>
</head>
<body>

<!-- TOPBAR -->
<header class="topbar">
    <a href="admin.php" class="topbar__logo">
        <svg viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#tbg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs><linearGradient id="tbg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/></linearGradient></defs>
        </svg>
        <span class="topbar__logo-name">Rabie<span>Safe.</span></span>
    </a>
    <div class="topbar__sep"></div>
    <span class="topbar__title">Admin Dashboard</span>
    <span class="topbar__badge">Admin</span>
    <div class="topbar__right">
        <a href="feed.php?username=admin" class="nav-btn">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            View Feed
        </a>
        <a href="export.php" class="nav-btn nav-btn--export" title="Export all tables to Excel">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Export Excel
        </a>
        <a href="admin.php?logout=1" class="nav-btn nav-btn--logout">
            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Log out
        </a>
    </div>
</header>

<div class="shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar__section">Moderation</div>

        <a href="admin.php?view=dashboard" class="sidebar__item <?php echo $view==='dashboard'?'active':'' ?>">
            <div class="sidebar__left">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </div>
        </a>

        <a href="admin.php?view=pending" class="sidebar__item <?php echo $view==='pending'?'active':'' ?>">
            <div class="sidebar__left">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Pending Posts
            </div>
            <?php if ($stat_pending > 0): ?>
            <span class="sidebar__cnt alert"><?php echo $stat_pending ?></span>
            <?php endif; ?>
        </a>

        <a href="admin.php?view=manage_users" class="sidebar__item <?php echo $view==='manage_users'?'active':'' ?>">
            <div class="sidebar__left">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                All Users
            </div>
            <span class="sidebar__cnt"><?php echo number_format($stat_total_users) ?></span>
        </a>

        <div class="sidebar__divider"></div>
        <div class="sidebar__section">Database</div>

        <?php foreach ($valid_tables as $t): ?>
        <a href="admin.php?view=db&table=<?php echo $t ?>" class="sidebar__item <?php echo ($view==='db' && $table===$t)?'active':'' ?>">
            <div class="sidebar__left">
                <svg viewBox="0 0 24 24"><?php echo $table_icons[$t] ?? '' ?></svg>
                <?php echo $t ?>
            </div>
            <span class="sidebar__cnt"><?php echo number_format($counts[$t]) ?></span>
        </a>
        <?php endforeach; ?>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main">

        <?php if (!empty($msg)): ?>
        <div class="msg msg--<?php echo $msg_type ?>">
            <?php if ($msg_type==='success'): ?>
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            <?php else: ?>
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <?php endif; ?>
            <?php echo $msg ?>
        </div>
        <?php endif; ?>

        <!-- ════════════════════ DASHBOARD ════════════════════ -->
        <?php if ($view === 'dashboard'): ?>

        <div class="page-header">
            <div class="page-title">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Overview
            </div>
            <?php if ($stat_pending > 0): ?>
            <a href="admin.php?view=pending" style="display:inline-flex;align-items:center;gap:7px;background:rgba(221,107,32,0.1);border:1px solid rgba(221,107,32,0.25);border-radius:10px;padding:8px 14px;font-family:'Syne',sans-serif;font-size:12px;font-weight:700;color:var(--orange);text-decoration:none;">
                <span style="width:7px;height:7px;border-radius:50%;background:var(--orange);animation:pulse 1.5s ease-in-out infinite;display:inline-block;"></span>
                <?php echo $stat_pending ?> post<?php echo $stat_pending>1?'s':'' ?> need review
            </a>
            <?php endif; ?>
        </div>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon--green">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div class="stat-value"><?php echo number_format($stat_approved) ?></div>
                <div class="stat-label">Approved Posts</div>
                <div class="stat-sub">Live on public feed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon--orange">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="stat-value"><?php echo number_format($stat_pending) ?></div>
                <div class="stat-label">Pending Review</div>
                <div class="stat-sub">Awaiting moderation</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon--red">
                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                </div>
                <div class="stat-value"><?php echo number_format($stat_deleted) ?></div>
                <div class="stat-label">Rejected Posts</div>
                <div class="stat-sub">Soft deleted (tracked)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon--navy">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <div class="stat-value"><?php echo number_format($stat_total_users) ?></div>
                <div class="stat-label">Total Users</div>
                <div class="stat-sub"><?php echo $stat_pending_users ?> pending approval</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon--navy">
                    <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <div class="stat-value"><?php echo number_format($stat_comments) ?></div>
                <div class="stat-label">Total Comments</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon--green">
                    <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <div class="stat-value"><?php echo number_format($stat_likes) ?></div>
                <div class="stat-label">Total Likes</div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-row">
            <div class="chart-card">
                <div class="chart-title">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 1 10 10H12z"/></svg>
                    Post Status Breakdown
                </div>
                <div class="chart-wrap">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <div class="chart-title">
                    <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    Posts Submitted (Last 6 Months)
                </div>
                <div class="chart-wrap">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

        <?php
        $rp_sql = $has_status
            ? ($has_deleted
                ? "SELECT post_id, username, description, time_stamp FROM posts WHERE status='pending' AND is_deleted=0 ORDER BY time_stamp ASC LIMIT 5"
                : "SELECT post_id, username, description, time_stamp FROM posts WHERE status='pending' ORDER BY time_stamp ASC LIMIT 5")
            : "SELECT post_id, username, description, time_stamp FROM posts ORDER BY time_stamp DESC LIMIT 5";
        $recent_pending = mysqli_query($conn, $rp_sql);
        $rp_rows = [];
        while ($r = mysqli_fetch_assoc($recent_pending)) $rp_rows[] = $r;
        if (!empty($rp_rows)):
        ?>
        <div style="margin-bottom:16px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <div style="font-family:'Syne',sans-serif;font-size:14px;font-weight:700;color:var(--navy-dark);">Oldest Pending Posts</div>
                <a href="admin.php?view=pending" style="font-size:12px;color:var(--navy);font-weight:600;text-decoration:none;">View all →</a>
            </div>
            <div class="table-card">
                <table class="db-table">
                    <thead><tr><th>Post ID</th><th>User</th><th>Description</th><th>Submitted</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($rp_rows as $rpr): ?>
                    <tr>
                        <td><span class="cv-pk">#<?php echo $rpr['post_id'] ?></span></td>
                        <td><span class="cv"><?php echo htmlspecialchars($rpr['username']) ?></span></td>
                        <td><span class="cv"><?php echo htmlspecialchars(mb_substr($rpr['description'],0,60)) . (strlen($rpr['description'])>60?'…':'') ?></span></td>
                        <td><span class="cv"><?php echo date('M d, g:i A', strtotime($rpr['time_stamp'])) ?></span></td>
                        <td style="display:flex;gap:6px;">
                            <a href="admin.php?action=approve&post_id=<?php echo $rpr['post_id'] ?>&view=dashboard"
                               class="btn-approve" style="font-size:11px;padding:5px 10px;border-radius:7px;">
                                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Approve
                            </a>
                            <a href="admin.php?action=reject&post_id=<?php echo $rpr['post_id'] ?>&view=dashboard"
                               class="btn-reject" style="font-size:11px;padding:5px 10px;border-radius:7px;"
                               onclick="return confirm('Reject post #<?php echo $rpr['post_id'] ?>?')">
                                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Reject
                            </a>
                            <a href="admin.php?action=delete_post&post_id=<?php echo $rpr['post_id'] ?>&view=dashboard"
                               class="btn-del" style="border-radius:7px;"
                               onclick="return confirm('Permanently delete post #<?php echo $rpr['post_id'] ?> and all related data?')">
                                <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Charts JS -->
        <script>
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected'],
                datasets:[{
                    data: [<?php echo $stat_approved ?>, <?php echo $stat_pending ?>, <?php echo $stat_deleted ?>],
                    backgroundColor: ['#6abf3a','#dd6b20','#e53e3e'],
                    borderColor: '#f4f7fc',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options:{
                responsive: true, maintainAspectRatio: false,
                cutout: '68%',
                plugins:{
                    legend:{
                        position: 'bottom',
                        labels:{ font:{ family:"'Syne', sans-serif", weight:'700', size:11 }, padding:16, color:'#1a2e5a' }
                    },
                    tooltip:{callbacks:{label: ctx => ' ' + ctx.label + ': ' + ctx.parsed}}
                }
            }
        });

        const monthlyLabels = <?php echo json_encode(array_column($monthly_data,'label')) ?>;
        const monthlyCounts = <?php echo json_encode(array_column($monthly_data,'count')) ?>;
        new Chart(document.getElementById('trendChart'), {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets:[{
                    label: 'Posts Submitted',
                    data: monthlyCounts,
                    backgroundColor: 'rgba(26,46,90,0.12)',
                    borderColor: '#1a2e5a',
                    borderWidth: 2,
                    borderRadius: 7,
                    borderSkipped: false
                }]
            },
            options:{
                responsive: true, maintainAspectRatio: false,
                plugins:{legend:{display:false},tooltip:{callbacks:{label: ctx => ' ' + ctx.parsed.y + ' posts'}}},
                scales:{
                    x:{ grid:{display:false}, ticks:{font:{family:"'Syne',sans-serif",weight:'700',size:11},color:'#6b7fa8'} },
                    y:{ beginAtZero:true, grid:{color:'rgba(26,46,90,0.06)'}, ticks:{stepSize:1,font:{size:11},color:'#6b7fa8'} }
                }
            }
        });
        </script>

        <!-- ════════════════════ PENDING POSTS ════════════════════ -->
        <?php elseif ($view === 'pending'): ?>

        <div class="page-header">
            <div class="page-title">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Pending Posts
                <?php if ($stat_pending > 0): ?>
                <span style="background:rgba(221,107,32,0.1);border:1px solid rgba(221,107,32,0.25);border-radius:100px;padding:3px 11px;font-size:13px;color:var(--orange);"><?php echo $stat_pending ?></span>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($pending_posts)): ?>
        <div class="empty">
            <div class="empty-emoji">✅</div>
            <strong>All caught up!</strong>
            No posts are waiting for review. Great work!
        </div>
        <?php else: ?>

        <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">
            Review each post below. Use the <strong>AI Analysis</strong> button to check if the post is genuinely about a rabid dog sighting before approving.
        </p>

        <div class="pending-grid">
        <?php foreach ($pending_posts as $pp): ?>
        <div class="pending-card" id="pcard-<?php echo $pp['post_id'] ?>">

            <?php
            $img_check = mysqli_query($conn, "SELECT COUNT(*) AS c FROM post_images WHERE post_id = " . $pp['post_id']);
            $img_count_row = $img_check ? mysqli_fetch_assoc($img_check) : ['c'=>0];
            $photo_check = mysqli_query($conn, "SELECT photo FROM posts WHERE post_id = " . $pp['post_id'] . " LIMIT 1");
            $photo_row = $photo_check ? mysqli_fetch_assoc($photo_check) : null;
            $has_image = ($img_count_row['c'] > 0) || (!empty($photo_row['photo']));
            ?>
            <?php if ($has_image): ?>
            <img class="pending-img"
                 src="get_image.php?type=post&id=<?php echo $pp['post_id'] ?>"
                 alt="Post image"
                 onerror="this.style.display='none';document.getElementById('noimg-<?php echo $pp['post_id'] ?>').style.display='flex'">
            <div class="pending-img-placeholder" id="noimg-<?php echo $pp['post_id'] ?>" style="display:none">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
            <?php else: ?>
            <div class="pending-img-placeholder">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
            <?php endif; ?>

            <div class="pending-body">
                <div class="pending-meta">
                    <div class="pending-user">
                        <img class="pending-avatar"
                             src="get_image.php?type=avatar&username=<?php echo urlencode($pp['username']) ?>"
                             onerror="this.src='images/avatar.svg'"
                             alt="<?php echo htmlspecialchars($pp['username']) ?>">
                        <div>
                            <div class="pending-username"><?php echo htmlspecialchars($pp['username']) ?></div>
                            <div class="pending-time"><?php echo date('M d, g:i A', strtotime($pp['time_stamp'])) ?></div>
                        </div>
                    </div>
                    <div class="pending-badge"><span class="pending-badge-dot"></span>Pending</div>
                </div>

                <?php if (!empty($pp['description'])): ?>
                <p class="pending-desc"><?php echo htmlspecialchars($pp['description']) ?></p>
                <?php endif; ?>

                <?php if (!empty($pp['location'])): ?>
                <div class="pending-location">
                    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?php echo htmlspecialchars($pp['location']) ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($pp['symptoms_text'])): ?>
                <div class="pending-symptoms">
                    <?php foreach (explode(', ', $pp['symptoms_text']) as $sym): if(empty(trim($sym))) continue; ?>
                    <span class="pending-sym"><?php echo htmlspecialchars(trim($sym)) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php
                $has_ac = col_exists($conn, 'posts', 'action_taken');
                $cur_action = 'none';
                if ($has_ac) {
                    $ar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT action_taken FROM posts WHERE post_id={$pp['post_id']} LIMIT 1"));
                    $cur_action = $ar['action_taken'] ?? 'none';
                }
                ?>
                <div class="action-row">
                    <div class="action-row-label">Update Action Taken</div>
                    <a href="admin.php?action=set_action&post_id=<?php echo $pp['post_id'] ?>&val=none&view=pending"
                       class="btn-action"
                       style="<?php echo $cur_action==='none'?'border-color:var(--navy);color:var(--navy);':'' ?>">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        No Action
                    </a>
                    <a href="admin.php?action=set_action&post_id=<?php echo $pp['post_id'] ?>&val=treated&view=pending"
                       class="btn-action btn-action--treated"
                       style="<?php echo $cur_action==='treated'?'box-shadow:0 0 0 2px rgba(106,191,58,0.4);':'' ?>">
                        <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                        Treated
                    </a>
                    <a href="admin.php?action=set_action&post_id=<?php echo $pp['post_id'] ?>&val=dead&view=pending"
                       class="btn-action btn-action--dead"
                       style="<?php echo $cur_action==='dead'?'box-shadow:0 0 0 2px rgba(107,127,168,0.4);':'' ?>">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        Deceased
                    </a>
                </div>

                <!-- AI Analysis block -->
                <div class="ai-section">
                    <div class="ai-header">
                        <div class="ai-label">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>
                            AI Content Check
                        </div>
                        <button class="ai-analyze-btn" onclick="analyzePost(<?php echo $pp['post_id'] ?>, <?php echo json_encode($pp['description'] ?? '') ?>, <?php echo json_encode($pp['symptoms_text'] ?? '') ?>, <?php echo json_encode($pp['location'] ?? '') ?>)">
                            <svg viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            Analyze
                        </button>
                    </div>
                    <div class="ai-loading" id="ai-loading-<?php echo $pp['post_id'] ?>">
                        <div class="ai-spinner"></div>
                        Analyzing post content…
                    </div>
                    <div class="ai-result" id="ai-result-<?php echo $pp['post_id'] ?>"></div>
                </div>

                <div class="pending-actions">
                    <a href="admin.php?action=approve&post_id=<?php echo $pp['post_id'] ?>&view=pending"
                       class="btn-approve"
                       onclick="return confirm('Approve post #<?php echo $pp['post_id'] ?> by <?php echo addslashes($pp['username']) ?>?')">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Approve
                    </a>
                    <a href="admin.php?action=reject&post_id=<?php echo $pp['post_id'] ?>&view=pending"
                       class="btn-reject"
                       onclick="return confirm('Reject and hide post #<?php echo $pp['post_id'] ?>?')">
                        <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Reject
                    </a>
                    <a href="admin.php?action=delete_post&post_id=<?php echo $pp['post_id'] ?>&view=pending"
                       class="btn-reject"
                       style="flex:0 0 auto;padding:9px 10px;background:rgba(229,62,62,0.15);border-color:rgba(229,62,62,0.35);"
                       title="Delete permanently"
                       onclick="return confirm('PERMANENTLY delete post #<?php echo $pp['post_id'] ?> and all its images/comments/likes? This cannot be undone.')">
                        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- ════════════════════ PENDING USERS ════════════════════ -->
        <?php elseif ($view === 'pending_users'): ?>

        <div class="page-header">
            <div class="page-title">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="23" y1="11" x2="17" y2="11"/><line x1="20" y1="8" x2="20" y2="14"/></svg>
                Pending User Registrations
                <?php if ($stat_pending_users > 0): ?>
                <span style="background:rgba(221,107,32,0.1);border:1px solid rgba(221,107,32,0.25);border-radius:100px;padding:3px 11px;font-size:13px;color:var(--orange);"><?php echo $stat_pending_users ?></span>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($pending_users)): ?>
        <div class="empty">
            <div class="empty-emoji">👥</div>
            <strong>No pending registrations</strong>
            All users have been reviewed.
        </div>
        <?php else: ?>
        <div class="table-card">
            <table class="db-table">
                <thead>
                    <tr><th>Username</th><th>Profile Name</th><th>Email</th><th>Bio</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($pending_users as $pu): ?>
                <tr>
                    <td><span class="cv-pk"><?php echo htmlspecialchars($pu['username']) ?></span></td>
                    <td><span class="cv"><?php echo htmlspecialchars($pu['profile_name'] ?? '') ?></span></td>
                    <td><span class="cv"><?php echo htmlspecialchars($pu['email'] ?? '') ?></span></td>
                    <td><span class="cv"><?php echo htmlspecialchars(mb_substr($pu['bio'] ?? '', 0, 60)) ?></span></td>
                    <td style="display:flex;gap:6px;">
                        <a href="admin.php?action=approve_user&username=<?php echo urlencode($pu['username']) ?>&view=pending_users"
                           class="btn-approve" style="font-size:11px;padding:5px 10px;border-radius:7px;">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Approve
                        </a>
                        <a href="admin.php?action=reject_user&username=<?php echo urlencode($pu['username']) ?>&view=pending_users"
                           class="btn-reject" style="font-size:11px;padding:5px 10px;border-radius:7px;"
                           onclick="return confirm('Reject and permanently delete user <?php echo addslashes($pu['username']) ?> and all their data?')">
                            <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Reject & Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- ════════════════════ ALL USERS ════════════════════ -->
        <?php elseif ($view === 'manage_users'):
        $all_users_res = mysqli_query($conn,
            "SELECT username, profile_name, email, " .
            ($has_user_status ? "status, " : "'active' AS status, ") .
            "posts, followers, followings FROM users ORDER BY username ASC");
        $all_users = [];
        while ($r = mysqli_fetch_assoc($all_users_res)) $all_users[] = $r;
        ?>
        <div class="page-header">
            <div class="page-title">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                All Users
                <span style="background:var(--off);border:1px solid var(--border);border-radius:100px;padding:3px 11px;font-size:13px;color:var(--muted);"><?php echo count($all_users) ?></span>
            </div>
        </div>
        <?php if (empty($all_users)): ?>
        <div class="empty"><div class="empty-emoji">👤</div><strong>No users yet</strong></div>
        <?php else: ?>
        <div class="table-card">
            <table class="db-table">
                <thead><tr><th>Avatar</th><th>Username</th><th>Name</th><th>Email</th><th>Status</th><th>Posts</th><th>Followers</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($all_users as $au): ?>
                <tr>
                    <td><img src="get_image.php?type=avatar&username=<?php echo urlencode($au['username']) ?>" onerror="this.src='images/avatar.svg'" style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid var(--border);"></td>
                    <td><span class="cv-pk"><?php echo htmlspecialchars($au['username']) ?></span></td>
                    <td><span class="cv"><?php echo htmlspecialchars($au['profile_name'] ?? '') ?></span></td>
                    <td><span class="cv"><?php echo htmlspecialchars($au['email'] ?? '') ?></span></td>
                    <td><span class="cv-status <?php echo htmlspecialchars($au['status'] ?? 'active') ?>"><?php echo htmlspecialchars($au['status'] ?? 'active') ?></span></td>
                    <td><span class="cv"><?php echo intval($au['posts']) ?></span></td>
                    <td><span class="cv"><?php echo intval($au['followers']) ?></span></td>
                    <td style="display:flex;gap:6px;">
                        <?php if (($au['status'] ?? 'active') === 'pending'): ?>
                        <a href="admin.php?action=approve_user&username=<?php echo urlencode($au['username']) ?>&view=manage_users"
                           class="btn-approve" style="font-size:11px;padding:5px 10px;border-radius:7px;">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Approve
                        </a>
                        <?php endif; ?>
                        <a href="admin.php?action=delete_user&username=<?php echo urlencode($au['username']) ?>&view=manage_users"
                           class="btn-del"
                           onclick="return confirm('Permanently delete user <?php echo addslashes($au['username']) ?> and ALL their posts, comments, likes? This cannot be undone.')">
                            <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- ════════════════════ DB TABLE VIEWER ════════════════════ -->
        <?php elseif ($view === 'db'): ?>

        <div class="toolbar">
            <div class="toolbar__title">Table: <code><?php echo $table ?></code></div>
            <div class="row-badge"><strong><?php echo number_format($total_rows) ?></strong> rows</div>
            <form class="search-form" method="get" action="admin.php">
                <input type="hidden" name="view" value="db">
                <input type="hidden" name="table" value="<?php echo $table ?>">
                <input type="text" name="search" class="search-input" placeholder="Search <?php echo $table ?>…" value="<?php echo htmlspecialchars($search) ?>">
                <button type="submit" class="btn-search">Search</button>
                <?php if (!empty($search)): ?>
                <a href="admin.php?view=db&table=<?php echo $table ?>" class="btn-clear">✕ Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-card">
            <?php if (!$rows_res || mysqli_num_rows($rows_res) === 0): ?>
            <div class="empty">
                <div class="empty-emoji">🗃️</div>
                <strong><?php echo !empty($search) ? 'No results found' : 'Table is empty' ?></strong>
                <?php echo !empty($search) ? 'Nothing matched "' . htmlspecialchars($search) . '"' : 'No rows in this table yet.' ?>
            </div>
            <?php else: ?>
            <div style="overflow-x:auto;">
            <table class="db-table">
                <thead>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                        <th><?php echo htmlspecialchars($col) ?></th>
                        <?php endforeach; ?>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($rows_res)):
                    $pk_val = $row[$pk] ?? ''; ?>
                <tr>
                    <?php foreach ($columns as $col):
                        $val  = $row[$col];
                        $type = $col_types[$col] ?? '';
                        $is_blob = strpos($type, 'blob') !== false;
                    ?>
                    <td>
                        <?php if ($is_blob): ?>
                            <span class="cv-blob">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                IMAGE
                            </span>
                        <?php elseif ($val === null): ?>
                            <span class="cv-null">NULL</span>
                        <?php elseif ($col === 'status'): ?>
                            <span class="cv-status <?php echo htmlspecialchars($val) ?>"><?php echo htmlspecialchars($val) ?></span>
                        <?php elseif ($col === 'is_deleted'): ?>
                            <span class="cv-status <?php echo $val ? 'pending' : 'approved' ?>"><?php echo $val ? 'Deleted' : 'Live' ?></span>
                        <?php elseif ($col === $pk): ?>
                            <span class="cv-pk"><?php echo htmlspecialchars($val) ?></span>
                        <?php else: ?>
                            <span class="cv" title="<?php echo htmlspecialchars($val) ?>"><?php echo htmlspecialchars($val) ?></span>
                        <?php endif; ?>
                    </td>
                    <?php endforeach; ?>
                    <td>
                        <a href="admin.php?view=db&table=<?php echo urlencode($table) ?>&pk_col=<?php echo urlencode($pk) ?>&pk_val=<?php echo urlencode($pk_val) ?>&delete_row=1&page=<?php echo $page ?>&search=<?php echo urlencode($search) ?>"
                           class="btn-del"
                           onclick="return confirm('Delete this row from <?php echo $table ?> where <?php echo htmlspecialchars($pk) ?> = \'<?php echo htmlspecialchars(addslashes($pk_val)) ?>\'?\n\nThis cannot be undone.')">
                            <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="pager">
                <span class="pager-info">Showing <?php echo ($offset+1) ?>–<?php echo min($offset+$per_page,$total_rows) ?> of <?php echo number_format($total_rows) ?> rows</span>
                <a href="admin.php?view=db&table=<?php echo $table ?>&page=<?php echo max(1,$page-1) ?>&search=<?php echo urlencode($search) ?>" class="pager-btn <?php echo $page<=1?'off':'' ?>">‹</a>
                <?php for ($p=max(1,$page-2);$p<=min($total_pages,$page+2);$p++): ?>
                <a href="admin.php?view=db&table=<?php echo $table ?>&page=<?php echo $p ?>&search=<?php echo urlencode($search) ?>" class="pager-btn <?php echo $p===$page?'on':'' ?>"><?php echo $p ?></a>
                <?php endfor; ?>
                <a href="admin.php?view=db&table=<?php echo $table ?>&page=<?php echo min($total_pages,$page+1) ?>&search=<?php echo urlencode($search) ?>" class="pager-btn <?php echo $page>=$total_pages?'off':'' ?>">›</a>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php endif; ?>

    </div><!-- /main -->
</div><!-- /shell -->

<footer>
    <ul class="footer-links"><li><a href="#">About</a></li><li><a href="#">Support</a></li><li><a href="#">Privacy</a></li><li><a href="#">Terms</a></li></ul>
    <span class="footer-copy">© 2026 RabieSafe Admin</span>
</footer>

<script>
async function analyzePost(postId, description, symptoms, location) {
    const loadingEl = document.getElementById('ai-loading-' + postId);
    const resultEl  = document.getElementById('ai-result-' + postId);
    const btn       = event.target.closest('.ai-analyze-btn');

    loadingEl.classList.add('visible');
    resultEl.classList.remove('visible');
    resultEl.innerHTML = '';
    btn.disabled = true;

    const prompt = `You are a content moderator for RabieSafe, a community platform for reporting rabid dog sightings in the Philippines.

Review this user-submitted post and determine if it is a GENUINE report about a rabid dog or animal sighting.

Post details:
- Description: "${description}"
- Location: "${location}"
- Observed symptoms: "${symptoms}"

Respond in this exact JSON format only:
{
  "verdict": "YES" | "NO" | "UNCLEAR",
  "confidence": "high" | "medium" | "low",
  "summary": "1-2 sentence summary of your assessment",
  "recommendation": "APPROVE" | "REJECT" | "REVIEW"
}

- YES = Post appears to be a genuine rabid animal sighting report
- NO = Post does not appear to be a genuine rabies-related report
- UNCLEAR = Cannot determine without more info`;

    try {
        const response = await fetch('https://api.anthropic.com/v1/messages', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                model: 'claude-sonnet-4-20250514',
                max_tokens: 300,
                messages: [{ role: 'user', content: prompt }]
            })
        });

        const data = await response.json();
        const text = data.content.map(b => b.text || '').join('');

        let result;
        try {
            const clean = text.replace(/```json|```/g, '').trim();
            result = JSON.parse(clean);
        } catch {
            result = { verdict: 'UNCLEAR', confidence: 'low', summary: text, recommendation: 'REVIEW' };
        }

        const verdictClass = result.verdict === 'YES' ? 'ai-verdict--yes'
                           : result.verdict === 'NO'  ? 'ai-verdict--no'
                           : 'ai-verdict--unclear';
        const verdictIcon  = result.verdict === 'YES' ? '⚠️ Likely Rabies Related'
                           : result.verdict === 'NO'  ? '✅ Not Rabies Related'
                           : '❓ Unclear';
        const recColor     = result.recommendation === 'APPROVE' ? 'color:#166534;font-weight:700'
                           : result.recommendation === 'REJECT'  ? 'color:#c53030;font-weight:700'
                           : 'color:#9a3412;font-weight:700';

        resultEl.innerHTML = `
            <div class="ai-verdict ${verdictClass}">${verdictIcon}</div>
            <p style="margin-bottom:5px;">${result.summary}</p>
            <p style="font-size:11px;${recColor}">Recommendation: ${result.recommendation} · Confidence: ${result.confidence}</p>
        `;
        resultEl.classList.add('visible');
    } catch (err) {
        resultEl.innerHTML = '<p style="color:var(--muted);font-size:12px;">AI analysis unavailable. Please review manually.</p>';
        resultEl.classList.add('visible');
    } finally {
        loadingEl.classList.remove('visible');
        btn.disabled = false;
    }
}
</script>
</body>
</html>