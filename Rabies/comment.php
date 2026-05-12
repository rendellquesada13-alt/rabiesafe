<?php
/**
 * comment.php
 * Handles comment submission.
 * - When return_to=feed   → called via fetch/AJAX, just returns 200 OK (no redirect)
 * - When return_to=image_detail → redirects back to image-detail.php (legacy behavior)
 */

include_once 'connect.php';

$post_id   = isset($_GET['post_id'])   ? intval($_GET['post_id'])                                   : 0;
$username  = isset($_GET['username'])  ? mysqli_real_escape_string($conn, $_GET['username'])        : '';
$return_to = isset($_GET['return_to']) ? $_GET['return_to']                                         : 'image_detail';
$curr_us   = isset($_GET['curr_us'])   ? mysqli_real_escape_string($conn, $_GET['curr_us'])         : $username;

$comment_text = isset($_POST['comment']) ? mysqli_real_escape_string($conn, trim($_POST['comment'])) : '';

if ($post_id > 0 && !empty($username) && !empty($comment_text)) {

    // Insert comment
    mysqli_query($conn, "INSERT INTO comments (post_id, commentername, comment_text, time_stamp)
                         VALUES ($post_id, '$username', '$comment_text', NOW())");

    // Increment comment count on the post
    mysqli_query($conn, "UPDATE posts SET comments = comments + 1 WHERE post_id = $post_id");
}

// Return based on where the request came from
if ($return_to === 'feed') {
    // AJAX call from feed.php — just respond with 200 OK
    http_response_code(200);
    echo 'ok';
    exit;
} else {
    // Redirect back to image-detail
    $curr = !empty($curr_us) ? $curr_us : $username;
    header("Location: image-detail.php?post_id=$post_id&curr_us=$curr");
    exit;
}
?>