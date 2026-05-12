<?php
    include_once 'connect.php';

    $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, trim($_POST['username'])) : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($conn, trim($_POST['password'])) : '';

    if (empty($username) || empty($password)) {
        header("Location: index.php");
        exit();
    }

    // Check status column exists so login works even before migration
    $has_status = false;
    $sc = mysqli_query($conn, "SHOW COLUMNS FROM `users` LIKE 'status'");
    if ($sc && mysqli_num_rows($sc) > 0) $has_status = true;

    $col = $has_status ? ", status" : "";
    $result = mysqli_query($conn, "SELECT 1 AS verified$col
                                   FROM users
                                   WHERE username = '$username'
                                   AND password = '$password'
                                   LIMIT 1");
    $row = mysqli_fetch_array($result);

    if (!$row || !$row['verified']) {
        header("Location: index.php?error=1");
        exit();
    }

    // ✅ Block pending users from logging in
    if ($has_status && isset($row['status']) && $row['status'] === 'pending') {
        header("Location: index.php?error=pending");
        exit();
    }

    header("Location: feed.php?username=$username");
    exit();
?>