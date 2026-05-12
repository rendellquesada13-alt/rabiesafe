<?php
session_start();
include_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: feed.php");
    exit();
}

$username      = trim($_POST['username'] ?? '');
$description   = trim($_POST['description'] ?? '');
$location      = trim($_POST['location'] ?? '');
$symptoms_text = trim($_POST['symptoms_text'] ?? '');
$action_taken  = $_POST['action_taken'] ?? 'none';

if (!in_array($action_taken, ['none','treated','dead'])) {
    $action_taken = 'none';
}

if (empty($username) || empty($description)) {
    header("Location: post.php?username=$username&error=Missing+required+fields");
    exit();
}

function compress_image_data($raw_bytes, $max_dim = 1280, $jpeg_quality = 82) {
    if (!function_exists('imagecreatefromstring')) return $raw_bytes;

    $src = @imagecreatefromstring($raw_bytes);
    if (!$src) return $raw_bytes;

    $orig_w = imagesx($src);
    $orig_h = imagesy($src);

    if ($orig_w > $max_dim || $orig_h > $max_dim) {
        $ratio = min($max_dim / $orig_w, $max_dim / $orig_h);
        $new_w = (int)($orig_w * $ratio);
        $new_h = (int)($orig_h * $ratio);
    } else {
        $new_w = $orig_w;
        $new_h = $orig_h;
    }

    $dst = imagecreatetruecolor($new_w, $new_h);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_w, $new_h, $orig_w, $orig_h);
    imagedestroy($src);

    ob_start();
    imagejpeg($dst, null, $jpeg_quality);
    $compressed = ob_get_clean();
    imagedestroy($dst);

    return (strlen($compressed) < strlen($raw_bytes)) ? $compressed : $raw_bytes;
}

/* ================= INSERT POST ================= */

$stmt = mysqli_prepare($conn,
    "INSERT INTO posts (username, description, location, symptoms_text, action_taken, status, time_stamp)
     VALUES (?, ?, ?, ?, ?, 'pending', NOW())"
);

mysqli_stmt_bind_param($stmt, "sssss",
    $username,
    $description,
    $location,
    $symptoms_text,
    $action_taken
);

if (!mysqli_stmt_execute($stmt)) {
    die("Insert failed: " . mysqli_error($conn));
}

$post_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

/* ================= SAVE IMAGES ================= */

if (!empty($_FILES['images']['tmp_name'][0])) {

    $file_count = min(count($_FILES['images']['tmp_name']), 5);

    for ($i = 0; $i < $file_count; $i++) {

        if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;

        $img_data = file_get_contents($_FILES['images']['tmp_name'][$i]);
        if (!$img_data) continue;

        $img_data = compress_image_data($img_data);

        $stmt2 = mysqli_prepare($conn,
            "INSERT INTO post_images (post_id, photo, sort_order) VALUES (?, ?, ?)"
        );

        $null = NULL;
        mysqli_stmt_bind_param($stmt2, "ibi", $post_id, $null, $i);
        mysqli_stmt_send_long_data($stmt2, 1, $img_data);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);
    }
}

/* ================= UPDATE USER COUNT ================= */

$stmt3 = mysqli_prepare($conn,
    "UPDATE users SET posts = posts + 1 WHERE username = ?"
);

mysqli_stmt_bind_param($stmt3, "s", $username);
mysqli_stmt_execute($stmt3);
mysqli_stmt_close($stmt3);

mysqli_close($conn);

header("Location: feed.php?username=$username&notice=pending");
exit();
?>