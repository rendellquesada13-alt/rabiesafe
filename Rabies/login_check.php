<?php
/**
 * login_check.php  — Drop this logic into your existing login/index.php
 *
 * When a user tries to log in, check their status:
 *   - 'pending'  → show "Your account is awaiting approval" message
 *   - 'active'   → allow login as normal
 */

include_once 'connect.php';

$login_error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $result = mysqli_query($conn, "SELECT username, password, status FROM users WHERE username = '$username' LIMIT 1");
    $user   = mysqli_fetch_array($result);

    if (!$user) {
        $login_error = 'Account not found.';
    } elseif ($user['password'] !== $password) {  // Use password_verify() if you hash passwords
        $login_error = 'Incorrect password.';
    } elseif ($user['status'] === 'pending') {
        $login_error = 'Your account is pending approval. Please wait for an admin to review your registration.';
    } else {
        // Success — redirect to feed
        header('Location: feed.php?username=' . urlencode($user['username']));
        exit;
    }
}

/**
 * register.php  — When inserting a new user, set status = 'pending'
 *
 * Example INSERT for your registration form:
 */
// mysqli_query($conn,
//     "INSERT INTO users (username, password, email, profile_name, status, created_at)
//      VALUES ('$username', '$password', '$email', '$profile_name', 'pending', NOW())"
// );
// After registration, show: "Your account has been submitted for review. An admin will approve it shortly."

/**
 * post.php  — When inserting a new post, set status = 'pending'
 *
 * Example INSERT for your post submission form:
 */
// mysqli_query($conn,
//     "INSERT INTO posts (username, photo, description, location, symptoms_text, status, time_stamp)
//      VALUES ('$username', '$photo_data', '$description', '$location', '$symptoms', 'pending', NOW())"
// );
// After posting, show: "Your report has been submitted and is awaiting admin review."

/**
 * feed.php  — Only show APPROVED posts in the feed
 *
 * Add WHERE clause to your feed query:
 */
// WHERE (p.status = 'approved' OR p.status IS NULL)
?>