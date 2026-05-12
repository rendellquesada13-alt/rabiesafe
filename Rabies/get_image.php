<?php
// Capture and discard any whitespace/BOM from connect.php
ob_start();
include_once 'connect.php';
ob_end_clean();

// CRITICAL: set binary charset so BLOB image data is not corrupted by UTF-8 conversion
mysqli_set_charset($conn, 'binary');

function detect_mime($data) {
    if (substr($data, 0, 8) === "\x89PNG\r\n\x1a\n") return 'image/png';
    if (substr($data, 0, 6) === 'GIF87a' || substr($data, 0, 6) === 'GIF89a') return 'image/gif';
    if (substr($data, 0, 4) === 'RIFF' && substr($data, 8, 4) === 'WEBP') return 'image/webp';
    return 'image/jpeg';
}

function send($data) {
    // mb_strlen with '8bit' = true byte count for binary
    $bytes = mb_strlen($data, '8bit');
    header('Content-Type: ' . detect_mime($data));
    header('Content-Length: ' . $bytes);
    header('Cache-Control: no-store, max-age=0');
    header('Pragma: no-cache');
    // Send raw bytes
    echo $data;
    exit;
}

$type = isset($_GET['type']) ? $_GET['type'] : '';

// ── POST IMAGE ────────────────────────────────────────────────
if ($type === 'post') {
    $id  = isset($_GET['id'])  ? intval($_GET['id'])  : 0;
    $idx = isset($_GET['img']) ? intval($_GET['img']) : 0;
    if ($id <= 0) { http_response_code(404); exit; }

    // Detect the actual primary key column name (could be 'id' or 'image_id')
    $pk_col = 'id';
    $pk_res = mysqli_query($conn, "SHOW COLUMNS FROM `post_images`");
    while ($pk_row = mysqli_fetch_assoc($pk_res)) {
        if ($pk_row['Key'] === 'PRI') { $pk_col = $pk_row['Field']; break; }
    }

    // Get all image IDs for this post in order
    $r = mysqli_query($conn, "SELECT `$pk_col` FROM post_images WHERE post_id=$id ORDER BY `$pk_col` ASC");
    $ids = [];
    if ($r) while ($row = mysqli_fetch_row($r)) $ids[] = (int)$row[0];

    if ($ids) {
        $pick = $ids[max(0, min($idx, count($ids)-1))];
        $r2 = mysqli_query($conn, "SELECT photo FROM post_images WHERE `$pk_col`=$pick");
        if ($r2) {
            $row2 = mysqli_fetch_row($r2);
            if ($row2 && $row2[0] !== null && $row2[0] !== '') send($row2[0]);
        }
    }

    // Fallback: posts.photo for single-image posts
    $r3 = mysqli_query($conn, "SELECT photo FROM posts WHERE post_id=$id");
    if ($r3) {
        $row3 = mysqli_fetch_row($r3);
        if ($row3 && $row3[0] !== null && $row3[0] !== '') send($row3[0]);
    }

    http_response_code(404); exit;
}

// ── AVATAR ────────────────────────────────────────────────────
if ($type === 'avatar') {
    $u = isset($_GET['username']) ? mysqli_real_escape_string($conn, $_GET['username']) : '';
    if (!$u) { http_response_code(404); exit; }

    $r = mysqli_query($conn, "SELECT profile_picture FROM users WHERE username='$u' LIMIT 1");
    if ($r) {
        $row = mysqli_fetch_row($r);
        if ($row && $row[0]) {
            $data = $row[0];
            if (preg_match('/^(photos|images|uploads)\//i', $data)) {
                $path = __DIR__ . '/' . $data;
                if (file_exists($path)) {
                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                    $mime = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png',
                             'gif'=>'image/gif','webp'=>'image/webp'];
                    header('Content-Type: ' . ($mime[$ext] ?? 'image/jpeg'));
                    header('Content-Length: ' . filesize($path));
                    header('Cache-Control: public, max-age=3600');
                    readfile($path);
                    exit;
                }
            } else {
                send($data);
            }
        }
    }

    http_response_code(404); exit;
}

http_response_code(400); exit;