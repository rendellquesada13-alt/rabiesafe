<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile | RabieSafe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        @keyframes fadeIn { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --navy:#1a2e5a;--navy-dark:#111e3d;--green:#6abf3a;
            --white:#ffffff;--off-white:#f4f7fc;--muted:#6b7fa8;
            --border:rgba(26,46,90,0.1);--shadow:0 10px 30px rgba(26,46,90,0.05);
        }
        body{font-family:'DM Sans',sans-serif;background:var(--off-white);color:var(--navy);min-height:100vh}
        .nav{position:sticky;top:0;z-index:100;background:var(--white);border-bottom:1px solid var(--border);height:60px;display:flex;align-items:center;padding:0 24px;gap:16px;box-shadow:0 1px 12px rgba(26,46,90,0.06)}
        .nav__logo{display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0}
        .nav__logo-shield{width:32px;height:32px}
        .nav__logo-text{font-family:'Syne',sans-serif;font-weight:800;font-size:18px;color:var(--navy);letter-spacing:-0.3px}
        .nav__logo-text span{color:var(--green)}
        .btn-back{display:flex;align-items:center;gap:8px;text-decoration:none;color:var(--muted);font-size:14px;font-weight:600;padding:8px 16px;border-radius:8px;margin-left:auto;transition:all 0.2s}
        .btn-back:hover{color:var(--navy);background:var(--off-white)}
        .btn-back svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .edit-container{max-width:650px;margin:48px auto;padding:0 16px 60px;animation:fadeIn 0.5s ease-out}
        .edit-card{background:var(--white);border-radius:24px;border:1px solid var(--border);box-shadow:var(--shadow);padding:48px}
        .avatar-upload-section{display:flex;align-items:center;gap:24px;margin-bottom:36px;padding-bottom:32px;border-bottom:1px solid var(--border)}
        .avatar-ring{width:90px;height:90px;border-radius:50%;padding:3px;flex-shrink:0;background:linear-gradient(135deg,var(--navy),var(--green));position:relative}
        .avatar-inner{width:100%;height:100%;border-radius:50%;border:3px solid var(--white);overflow:hidden;background:var(--off-white)}
        .avatar-img{width:100%;height:100%;object-fit:cover;display:block}
        .avatar-overlay{position:absolute;inset:0;border-radius:50%;background:rgba(17,30,61,0.5);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s;cursor:pointer}
        .avatar-overlay svg{width:22px;height:22px;stroke:white;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .avatar-ring:hover .avatar-overlay{opacity:1}
        .avatar-upload-info h3{font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:var(--navy-dark);margin-bottom:4px}
        .avatar-upload-info p{font-size:13px;color:var(--muted);margin-bottom:12px;font-weight:300}
        .btn-upload-avatar{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;background:var(--off-white);color:var(--navy);border:1.5px solid var(--border);font-family:'Syne',sans-serif;font-size:12px;font-weight:700;cursor:pointer;transition:background 0.2s,border-color 0.2s}
        .btn-upload-avatar:hover{background:#e8edf5;border-color:var(--navy)}
        .btn-upload-avatar svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        #avatar-file-input{display:none}
        .edit-header-text{margin-bottom:28px}
        .edit-header-text h2{font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:var(--navy-dark);margin-bottom:4px}
        .edit-header-text p{font-size:14px;color:var(--muted)}
        .form-group{margin-bottom:22px}
        .form-label{display:block;font-family:'Syne',sans-serif;font-size:12px;font-weight:700;margin-bottom:8px;color:var(--navy);text-transform:uppercase;letter-spacing:0.8px}
        .form-input,.form-textarea{width:100%;padding:13px 16px;border-radius:12px;border:1.5px solid var(--border);font-family:'DM Sans',sans-serif;font-size:14px;background:#fafbfc;color:var(--navy);transition:all 0.2s}
        .form-input:focus,.form-textarea:focus{outline:none;border-color:var(--navy);background:var(--white);box-shadow:0 0 0 4px rgba(26,46,90,0.06)}
        .form-textarea{resize:vertical;min-height:100px;line-height:1.6}
        .form-actions{display:flex;align-items:center;gap:16px;margin-top:36px}
        .btn-submit{flex:1;background:linear-gradient(135deg,var(--navy-dark),#1e3568);color:var(--white);border:none;padding:14px 30px;border-radius:12px;font-family:'Syne',sans-serif;font-size:14px;font-weight:700;cursor:pointer;transition:transform 0.15s,box-shadow 0.15s;display:flex;align-items:center;justify-content:center;gap:8px}
        .btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(26,46,90,0.25)}
        .btn-submit svg{width:16px;height:16px;stroke:white;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .btn-cancel{text-decoration:none;color:var(--muted);font-size:14px;font-weight:600;padding:10px 16px;border-radius:8px;transition:color 0.2s,background 0.2s}
        .btn-cancel:hover{color:#e53e3e;background:#fff0f0}
        .alert{padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:14px;font-weight:500;display:flex;align-items:flex-start;gap:8px}
        .alert-success{background:#f0fdf4;border:1px solid #86efac;color:#166534}
        .alert-error{background:#fff0f0;border:1px solid #fca5a5;color:#991b1b}
        .alert svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;margin-top:2px}
        footer{text-align:center;padding:0 0 40px;color:var(--muted);font-size:12px}
        @media(max-width:640px){.edit-card{padding:28px 20px}.avatar-upload-section{flex-direction:column;align-items:flex-start;gap:16px}}
    </style>
</head>
<body>

<?php
include_once 'connect.php';

$username = isset($_GET['username']) ? trim($_GET['username']) : '';
if (empty($username)) die("Error: No username provided.");

$username_safe = mysqli_real_escape_string($conn, $username);

// Verify user exists
$check = mysqli_query($conn, "SELECT username FROM users WHERE username='$username_safe' LIMIT 1");
if (!$check || mysqli_num_rows($check) === 0) {
    die("Error: User \"" . htmlspecialchars($username) . "\" not found.");
}

$success_msg = '';
$error_msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    $new_name  = trim($_POST['name']     ?? '');
    $new_uname = trim($_POST['username'] ?? '');
    $new_email = trim($_POST['email']    ?? '');
    $new_bio   = trim($_POST['bio']      ?? '');

    if (empty($new_uname)) {
        $error_msg = 'Username cannot be empty.';
    }

    // Username conflict check
    if (empty($error_msg) && $new_uname !== $username) {
        $nu_safe = mysqli_real_escape_string($conn, $new_uname);
        $taken   = mysqli_query($conn, "SELECT username FROM users WHERE username='$nu_safe' LIMIT 1");
        if ($taken && mysqli_num_rows($taken) > 0) {
            $error_msg = 'That username is already taken.';
        }
    }

    // Avatar upload
    $has_new_avatar = false;
    $img_data       = null;

    if (empty($error_msg) && isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['avatar'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit (upload_max_filesize).',
                UPLOAD_ERR_FORM_SIZE  => 'File exceeds form size limit.',
                UPLOAD_ERR_PARTIAL    => 'File only partially uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Server missing temp folder.',
                UPLOAD_ERR_CANT_WRITE => 'Server could not write file.',
                UPLOAD_ERR_EXTENSION  => 'Upload blocked by server extension.',
            ];
            $error_msg = $upload_errors[$file['error']] ?? 'Upload error code: ' . $file['error'];
        } else {
            $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024;

            // Use finfo to detect real MIME type from file contents, not browser header
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowed)) {
                $error_msg = 'Invalid file type (' . htmlspecialchars($mime) . '). Use JPG, PNG, GIF, or WEBP.';
            } elseif ($file['size'] > $max_size) {
                $error_msg = 'Image too large (' . round($file['size']/1024/1024, 1) . ' MB). Max is 5 MB.';
            } else {
                $img_data = file_get_contents($file['tmp_name']);
                if ($img_data === false || strlen($img_data) === 0) {
                    $error_msg = 'Could not read the uploaded file.';
                } else {
                    $has_new_avatar = true;
                }
            }
        }
    }

    // Run UPDATE via prepared statement
    if (empty($error_msg)) {

        if ($has_new_avatar) {
            // Prepared statement sends binary via binary protocol — safe, no charset issues
            $stmt = mysqli_prepare($conn,
                "UPDATE users SET profile_name=?, username=?, email=?, bio=?, profile_picture=? WHERE username=?"
            );
            if (!$stmt) {
                $error_msg = 'DB prepare error: ' . mysqli_error($conn);
            } else {
                mysqli_stmt_bind_param($stmt, 'ssssss',
                    $new_name, $new_uname, $new_email, $new_bio, $img_data, $username
                );
                if (!mysqli_stmt_execute($stmt)) {
                    $error_msg = 'Save failed: ' . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            $stmt = mysqli_prepare($conn,
                "UPDATE users SET profile_name=?, username=?, email=?, bio=? WHERE username=?"
            );
            if (!$stmt) {
                $error_msg = 'DB prepare error: ' . mysqli_error($conn);
            } else {
                mysqli_stmt_bind_param($stmt, 'sssss',
                    $new_name, $new_uname, $new_email, $new_bio, $username
                );
                if (!mysqli_stmt_execute($stmt)) {
                    $error_msg = 'Save failed: ' . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }

        if (empty($error_msg)) {
            $username    = $new_uname; // sync if username changed
            $success_msg = 'Profile updated successfully!';
        }
    }
}

// Re-fetch current data
$username_safe = mysqli_real_escape_string($conn, $username);
$result = mysqli_query($conn, "SELECT profile_name, bio, email FROM users WHERE username='$username_safe' LIMIT 1");
$row    = mysqli_fetch_assoc($result);

$profile_name = $row['profile_name'] ?? '';
$bio          = $row['bio']          ?? '';
$email        = $row['email']        ?? '';
?>

<nav class="nav">
    <a href="feed.php?username=<?php echo urlencode($username) ?>" class="nav__logo">
        <svg class="nav__logo-shield" viewBox="0 0 44 50" fill="none">
            <path d="M22 2L4 10v14c0 10.5 7.7 20.3 18 23 10.3-2.7 18-12.5 18-23V10L22 2z" fill="url(#editsg)" stroke="rgba(26,46,90,0.15)" stroke-width="1"/>
            <path d="M22 13c-4 0-7.5 2.5-8.5 6.5 3 .5 5.5 2 8.5 4 3-2 5.5-3.5 8.5-4C29.5 15.5 26 13 22 13z" fill="#1a2e5a" opacity="0.8"/>
            <path d="M13.5 20c-.3 1.3-.5 2.6-.5 4 0 6 3.5 11.5 9 14.5 5.5-3 9-8.5 9-14.5 0-1.4-.2-2.7-.5-4-3 .5-5.5 2-8.5 4-3-2-5.5-3.5-8.5-4z" fill="#1a2e5a" opacity="0.4"/>
            <defs>
                <linearGradient id="editsg" x1="4" y1="2" x2="40" y2="50" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#4ea0e0"/><stop offset="100%" stop-color="#6abf3a"/>
                </linearGradient>
            </defs>
        </svg>
        <span class="nav__logo-text">Rabie<span>Safe.</span></span>
    </a>
    <a href="profile.php?curr_us=<?php echo urlencode($username) ?>&profile_for=<?php echo urlencode($username) ?>" class="btn-back">
        <svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Back to Profile
    </a>
</nav>

<main class="edit-container">
    <div class="edit-card">

        <div class="edit-header-text">
            <h2>Edit Profile</h2>
            <p>@<?php echo htmlspecialchars($username) ?></p>
        </div>

        <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            <?php echo htmlspecialchars($success_msg) ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?php echo htmlspecialchars($error_msg) ?>
        </div>
        <?php endif; ?>

        <form action="edit-profile.php?username=<?php echo urlencode($username) ?>"
              method="post"
              enctype="multipart/form-data">

            <!-- Avatar -->
            <div class="avatar-upload-section">
                <div class="avatar-ring">
                    <div class="avatar-inner">
                        <img class="avatar-img"
                             id="avatar-preview-img"
                             src="get_image.php?type=avatar&username=<?php echo urlencode($username) ?>&t=<?php echo time() ?>"
                             onerror="this.src='images/avatar.svg'"
                             alt="<?php echo htmlspecialchars($username) ?>">
                    </div>
                    <div class="avatar-overlay" onclick="document.getElementById('avatar-file-input').click()">
                        <svg viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    </div>
                </div>
                <div class="avatar-upload-info">
                    <h3>Profile Photo</h3>
                    <p>JPG, PNG, WEBP or GIF — max 5 MB</p>
                    <label class="btn-upload-avatar" for="avatar-file-input">
                        <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        Choose Photo
                    </label>
                    <input type="file" id="avatar-file-input" name="avatar" accept="image/*">
                </div>
            </div>

            <!-- Fields -->
            <div class="form-group">
                <label class="form-label">Display Name</label>
                <input type="text" name="name" class="form-input"
                       value="<?php echo htmlspecialchars($profile_name) ?>"
                       placeholder="Your full name">
            </div>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input"
                       value="<?php echo htmlspecialchars($username) ?>"
                       placeholder="username">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input"
                       value="<?php echo htmlspecialchars($email) ?>"
                       placeholder="you@email.com">
            </div>
            <div class="form-group">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-textarea"
                          placeholder="Tell the community about yourself..."><?php echo htmlspecialchars($bio) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn-submit">
                    <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Save Changes
                </button>
                <a href="profile.php?curr_us=<?php echo urlencode($username) ?>&profile_for=<?php echo urlencode($username) ?>"
                   class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</main>

<footer>© 2026 RabieSafe • Secure Community Reporting</footer>

<script>
document.getElementById('avatar-file-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    if (file.size > 5 * 1024 * 1024) {
        alert('Image too large. Max 5 MB.');
        this.value = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = e => document.getElementById('avatar-preview-img').src = e.target.result;
    reader.readAsDataURL(file);
});
</script>

</body>
</html>