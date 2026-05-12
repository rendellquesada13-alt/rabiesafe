<?php
    include_once 'connect.php';
    
    $follower    = isset($_GET['follower'])    ? mysqli_real_escape_string($conn, $_GET['follower'])   : '';
    $unfollowing = isset($_GET['unfollowing']) ? mysqli_real_escape_string($conn, $_GET['unfollowing']): '';
    $return      = isset($_GET['return'])      ? $_GET['return'] : 'profile';

    $for_us = '';
    $get    = '';
    if ($return == 'explore') {
        $for_us = isset($_GET['for']) ? $_GET['for'] : '';
        $get    = isset($_GET['get']) ? $_GET['get'] : '';
    }

    if (!empty($follower) && !empty($unfollowing)) {
        $remove_relation = mysqli_query($conn, "DELETE FROM followings
                                                WHERE username = '$follower'
                                                AND following = '$unfollowing'");
        
        if ($remove_relation) {
            mysqli_query($conn, "UPDATE users
                                 SET followers = CASE
                                     WHEN followers > 0 THEN followers - 1
                                     ELSE 0
                                 END
                                 WHERE username = '$unfollowing'");
        
            mysqli_query($conn, "UPDATE users
                                 SET followings = CASE
                                     WHEN followings > 0 THEN followings - 1
                                     ELSE 0
                                 END
                                 WHERE username = '$follower'");
        }
    }

    if ($return == 'profile')
        header("Location: profile.php?curr_us=$follower&profile_for=$unfollowing");
    else if ($return == 'explore')
        header("Location: explore.php?curr=$follower&for=$for_us&get=$get");
    else
        header("Location: feed.php?username=$follower");
    exit();
?>