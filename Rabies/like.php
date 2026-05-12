<?php
    include_once 'connect.php';
    
    $is_liked = isset($_GET['is_liked']) ? intval($_GET['is_liked']) : 0;
    $post_id  = isset($_GET['post_id'])  ? intval($_GET['post_id'])  : 0;
    $username = isset($_GET['username']) ? mysqli_real_escape_string($conn, $_GET['username']) : '';

    if ($post_id > 0 && !empty($username)) {
        if ($is_liked == 1) {
            mysqli_query($conn, "DELETE FROM likes
                                 WHERE likername = '$username' AND post_id = $post_id");

            // ✅ GREATEST prevents going negative
            mysqli_query($conn, "UPDATE posts
                                 SET likes = GREATEST(0, likes - 1)
                                 WHERE post_id = $post_id");
        } else {
            mysqli_query($conn, "INSERT INTO likes (post_id, likername)
                                 VALUES ($post_id, '$username')");

            mysqli_query($conn, "UPDATE posts
                                 SET likes = likes + 1
                                 WHERE post_id = $post_id");
        }
    }

    header("Location: feed.php?username=$username");
    exit();
?>